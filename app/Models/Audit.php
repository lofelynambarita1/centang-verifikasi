<?php

namespace App\Models;

use App\Enums\ProjectRole;
use App\Support\BioenergiChecklist;
use App\Support\HilirChecklist;
use App\Support\HuluPekebunChecklist;
use App\Support\IspoChecklist;
use Database\Factories\AuditFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Audit extends Model
{
    /** @use HasFactory<AuditFactory> */
    use HasFactory;

    public const INDICATOR_CODE_PATTERN = '/^(\d+\.\d+(?:\.[a-z])?\.\d+(?:\.\d+)?)\s*(.*)$/s';

    protected $fillable = [
        'company_id', 'title', 'status', 'auditor_name', 'due_date', 'start_date', 'end_date', 'scope', 'ruang_lingkup', 'summary_notes', 'completed_at', 'terbit_sertifikat', 'nomor_sertifikat', 'tanggal_terbit_sertifikat', 'file_sertifikat',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
            'completed_at' => 'datetime',
            'terbit_sertifikat' => 'boolean',
            'tanggal_terbit_sertifikat' => 'date',
        ];
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if (strtolower((string) $user->role) === 'admin') {
            return $query;
        }

        return $query->where(function (Builder $visibilityQuery) use ($user): void {
            $visibilityQuery
                ->whereHas('members', fn (Builder $memberQuery): Builder => $memberQuery->where('user_id', $user->getKey()))
                ->orWhereHas('assignees', fn (Builder $assigneeQuery): Builder => $assigneeQuery->whereKey($user->getKey()))
                ->orWhereIn('company_id', $user->auditProjects()->select('company_id')->distinct())
                ->orWhereIn('company_id', $user->audits()->select('company_id')->distinct());
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(AuditItem::class)->orderBy('sort_order');
    }

    public function findings(): HasMany
    {
        return $this->hasMany(AuditFinding::class);
    }

    public function certificationProcess(): HasOne
    {
        return $this->hasOne(CertificationProcess::class);
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'audit_principle_user')
            ->withPivot('principle_number')
            ->withTimestamps();
    }

    public function assigneesForPrinciple(int $principleNumber): BelongsToMany
    {
        return $this->assignees()->wherePivot('principle_number', $principleNumber);
    }

    /**
     * @return array<int, string>
     */
    public function auditorNames(): array
    {
        if (blank($this->auditor_name)) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n|,/', $this->auditor_name))
            ->map(fn (string $name): string => trim($name))
            ->filter()
            ->values()
            ->all();
    }

    public function auditorNamesText(): string
    {
        return implode(', ', $this->auditorNames());
    }

    public function members(): HasMany
    {
        return $this->hasMany(AuditProjectMember::class, 'audit_id');
    }

    public function projectMembers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'audit_project_members', 'audit_id', 'user_id')
            ->withPivot(['project_role', 'added_by'])
            ->withTimestamps();
    }

    /**
     * Get the team auditors (Lead Auditor and Auditor members) assigned to this project.
     * Excludes admins and users with pending approval.
     *
     * @return Collection<int, User>
     */
    public function teamAuditors()
    {
        if ($this->relationLoaded('projectMembers')) {
            return $this->projectMembers
                ->filter(fn (User $user): bool => ! $user->isAdmin() && $user->requested_role === null)
                ->sortBy('name')
                ->values();
        }

        if ($this->relationLoaded('members')) {
            return $this->members
                ->map(fn (AuditProjectMember $member): ?User => $member->user)
                ->filter(fn (?User $user): bool => $user !== null && ! $user->isAdmin() && $user->requested_role === null)
                ->unique('id')
                ->sortBy('name')
                ->values();
        }

        return $this->projectMembers()
            ->whereNull('users.requested_role')
            ->where('users.role', '!=', 'admin')
            ->orderBy('users.name')
            ->get();
    }

    public function leadMember(): HasOne
    {
        return $this->hasOne(AuditProjectMember::class, 'audit_id')
            ->whereIn('project_role', [ProjectRole::LeadAudit->value, ProjectRole::LeadAuditor->value]);
    }

    public function userIsLead(User $user): bool
    {
        return $this->members()
            ->where('user_id', $user->id)
            ->whereIn('project_role', [ProjectRole::LeadAudit->value, ProjectRole::LeadAuditor->value])
            ->exists();
    }

    public function userIsMember(User $user): bool
    {
        return $this->members()
            ->where('user_id', $user->id)
            ->exists();
    }

    public function userCanAccessReport(User $user): bool
    {
        return $user->isAdmin()
            || $this->userIsMember($user)
            || $this->assignees()->whereKey($user->getKey())->exists()
            || $user->auditProjects()->where('company_id', $this->company_id)->exists()
            || $user->audits()->where('company_id', $this->company_id)->exists();
    }

    public function userHasCompanyHistoryAccess(User $user): bool
    {
        return $user->isAdmin()
            || $user->auditProjects()->where('company_id', $this->company_id)->exists()
            || $user->audits()->where('company_id', $this->company_id)->exists();
    }

    public function isHilir(): bool
    {
        return $this->ruang_lingkup === 'hilir' || ($this->ruang_lingkup === null && $this->scope === 'hilir');
    }

    public function isBioenergi(): bool
    {
        return $this->ruang_lingkup === 'bioenergi' || ($this->ruang_lingkup === null && $this->scope === 'bioenergi');
    }

    public function isHuluPekebun(): bool
    {
        return $this->ruang_lingkup === 'hulu_pekebun';
    }

    public function usesThreePrinciples(): bool
    {
        return $this->isHilir() || $this->isBioenergi();
    }

    public function principleCount(): int
    {
        if ($this->isHuluPekebun()) {
            return 5;
        }

        return $this->usesThreePrinciples() ? 3 : 7;
    }

    /**
     * @return array<int, int>
     */
    public function principleNumbers(): array
    {
        return range(1, $this->principleCount());
    }

    /**
     * @return array<int, string>
     */
    public function principleTitles(): array
    {
        if ($this->isHilir()) {
            return HilirChecklist::principles();
        }

        if ($this->isBioenergi()) {
            return BioenergiChecklist::principles();
        }

        if ($this->isHuluPekebun()) {
            return HuluPekebunChecklist::principles();
        }

        return IspoChecklist::principles();
    }

    /**
     * @return array<string, array{title: string, description?: string}>
     */
    public function criteriaMap(): array
    {
        if ($this->isHilir()) {
            return HilirChecklist::criteria();
        }

        if ($this->isBioenergi()) {
            return BioenergiChecklist::criteria();
        }

        if ($this->isHuluPekebun()) {
            return HuluPekebunChecklist::criteria();
        }

        return IspoChecklist::criteria();
    }

    public function criteriaCodeFor(?string $title): ?string
    {
        if ($this->isHilir()) {
            return HilirChecklist::criteriaCode($title);
        }

        if ($this->isBioenergi()) {
            return BioenergiChecklist::criteriaCode($title);
        }

        if ($this->isHuluPekebun()) {
            return HuluPekebunChecklist::criteriaCode($title);
        }

        return IspoChecklist::criteriaCode($title);
    }

    public function verificationMethodFor(?string $title): ?string
    {
        if ($this->isHilir()) {
            return HilirChecklist::verificationMethod($title);
        }

        if ($this->isBioenergi()) {
            return BioenergiChecklist::verificationMethod($title);
        }

        if ($this->isHuluPekebun()) {
            return HuluPekebunChecklist::verificationMethod($title);
        }

        return null;
    }

    public function reportTitle(): string
    {
        if ($this->isHilir()) {
            return 'LAPORAN VERIFIKASI HASIL USAHA INDUSTRI HILIR KELAPA SAWIT';
        }

        if ($this->isBioenergi()) {
            return 'LAPORAN VERIFIKASI HASIL USAHA BIOENERGI KELAPA SAWIT';
        }

        if ($this->isHuluPekebun()) {
            return 'LAPORAN VERIFIKASI HASIL ISPO TERHADAP USAHA PERKEBUNAN KELAPA SAWIT UNTUK PEKEBUN';
        }

        return 'LAPORAN VERIFIKASI HASIL ISPO';
    }

    public function verificationHeading(): string
    {
        if ($this->isHilir()) {
            return 'Verifikasi audit Industri Hilir Kelapa Sawit';
        }

        if ($this->isBioenergi()) {
            return 'Verifikasi audit Bioenergi Kelapa Sawit';
        }

        if ($this->isHuluPekebun()) {
            return 'Verifikasi audit ISPO untuk Pekebun';
        }

        return 'Verifikasi audit ISPO';
    }

    /**
     * @return array<int, string>
     */
    public function defaultSummaryParagraphs(): array
    {
        $companyName = $this->company?->name ?: 'perusahaan';

        if ($this->isHilir()) {
            return [
                "Dalam kegiatan penilaian/ audit Hasil Usaha Industri Hilir Tahap 2 ini ditemukan beberapa ketidaksesuaian yang terkait dengan persyaratan yang ditetapkan oleh aturan Industri Hilir dalam Peraturan Menteri Perindustrian Republik Indonesia Nomor 38 Tahun 2025 Tentang Sertifikasi Kelapa Sawit Berkelanjutan Indonesia Terhadap Industri Hilir Kelapa Sawit. Ketidaksesuaian tersebut dicatat dalam daftar untuk perbaikan, dan kemudian saat ini pihak {$companyName} telah melakukan Tindakan perbaikan untuk pemenuhan ketidaksesuaian tersebut seluruhnya.",
                'Berikut ini merupakan ringkasan dari hasil penilaian yang dibuat Prinsip, Kriteria dan indikator Industri Hilir seperti yang ditetapkan Peraturan Menteri Perindustrian Republik Indonesia Nomor 38 Tahun 2025 Tentang Sertifikasi Kelapa Sawit Berkelanjutan Indonesia Terhadap Industri Hilir Kelapa Sawit.',
            ];
        }

        if ($this->isBioenergi()) {
            return [
                "Dalam kegiatan penilaian/ audit ISPO Tahap 2 ini ditemukan beberapa ketidaksesuaian yang terkait dengan persyaratan yang ditetapkan oleh Peraturan Menteri Energi Dan Sumber Daya Mineral Republik Indonesia Nomor 3 Tahun 2026 Tentang Sertifikasi Kelapa Sawit Berkelanjutan Indonesia Terhadap Usaha Bioenergi Kelapa Sawit. Ketidaksesuaian tersebut dicatat dalam daftar untuk perbaikan, dan kemudian saat ini pihak {$companyName} telah melakukan tindakan perbaikan untuk pemenuhan ketidaksesuaian tersebut seluruhnya.",
            ];
        }

        if ($this->isHuluPekebun()) {
            return [
                "Dalam kegiatan penilaian/audit ISPO terhadap Usaha Perkebunan Kelapa Sawit untuk Pekebun ditemukan beberapa ketidaksesuaian yang terkait dengan persyaratan dalam Peraturan Menteri Pertanian Nomor 33 Tahun 2025 Tentang Sertifikasi Kelapa Sawit Berkelanjutan Indonesia Terhadap Usaha Perkebunan Kelapa Sawit. Ketidaksesuaian tersebut dicatat untuk perbaikan oleh {$companyName}.",
            ];
        }

        return [
            "Dalam kegiatan penilaian/ audit ISPO Tahap 2 ini ditemukan beberapa ketidaksesuaian yang terkait dengan persyaratan yang ditetapkan oleh aturan ISPO dalam Peraturan Menteri Pertanian Nomor 33 Tahun 2025 tentang Sertifikasi Kelapa Sawit Berkelanjutan Indonesia terhadap Usaha Perkebunan Kelapa Sawit. Ketidaksesuaian tersebut dicatat dalam daftar untuk perbaikan, dan kemudian saat ini pihak {$companyName} telah melakukan tindakan perbaikan untuk pemenuhan ketidaksesuaian tersebut seluruhnya.",
        ];
    }

    /**
     * @return array{code: ?string, title: string}
     */
    public static function parseIndicatorTitle(string $title): array
    {
        if (preg_match(self::INDICATOR_CODE_PATTERN, $title, $matches) === 1) {
            return [
                'code' => $matches[1],
                'title' => $matches[2],
            ];
        }

        return [
            'code' => null,
            'title' => $title,
        ];
    }

    public static function matchesIndicatorCode(?string $title): bool
    {
        return $title !== null && preg_match(self::INDICATOR_CODE_PATTERN, $title) === 1;
    }
}
