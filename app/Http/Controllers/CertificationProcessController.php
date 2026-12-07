<?php

namespace App\Http\Controllers;

use App\Enums\CertificationCategory;
use App\Http\Requests\UpdateCertificationProcessRequest;
use App\Models\Audit;
use App\Models\CertificationProcess;
use App\Models\Company;
use App\Models\User;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificationProcessController extends Controller
{
    public function index(string $category): View
    {
        $category = $this->category($category);
        $user = request()->user();
        $canManageProcess = $user instanceof User && $user->isAdmin();

        abort_unless($user instanceof User && ($canManageProcess || $user->isAuditor()), 403);

        $auditScopes = $this->auditScopes($category);
        $companies = Company::query()
            ->whereHas('audits', fn (Builder $audits): Builder => $audits
                ->whereIn('ruang_lingkup', $auditScopes)
                ->visibleTo($user))
            ->withCount(['audits as category_audits_count' => fn (Builder $audits): Builder => $audits
                ->whereIn('ruang_lingkup', $auditScopes)
                ->visibleTo($user)])
            ->withCount(['audits as assigned_audits_count' => fn (Builder $audits): Builder => $audits
                ->whereIn('ruang_lingkup', $auditScopes)
                ->visibleTo($user)])
            ->orderBy('name')
            ->get();

        return view('certification-process.index', [
            'category' => $category,
            'companies' => $companies,
            'canManageProcess' => $canManageProcess,
        ]);
    }

    public function projects(string $category, Company $company): View
    {
        $category = $this->category($category);
        $user = request()->user();
        $audits = $this->authorizedAudits($category, $company, $user)->with('certificationProcess')->latest('start_date')->latest()->get();
        abort_unless($audits->isNotEmpty(), 403);

        return view('certification-process.projects', compact('category', 'company', 'audits'));
    }

    public function show(string $category, Audit $audit): View
    {
        $category = $this->category($category);
        $user = request()->user();
        $company = $audit->company;
        abort_unless($user instanceof User && $this->authorizedAudits($category, $company, $user)->whereKey($audit->getKey())->exists(), 403);

        $canManageProcess = $user->isAdmin()
            || ($audit->userIsLead($user) && $audit->status !== 'completed');

        $process = $audit->certificationProcess()->firstOrNew(['category' => $category->value]);

        $qrCodeDataUri = null;

        if ($process->exists && $process->certificate_document_path && $process->certificate_token) {
            $certificateUrl = route('certificates.show', $process->certificate_token);
            $qrCode = new QrCode(
                data: $certificateUrl,
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 280,
                margin: 12,
            );
            $svg = (new SvgWriter)->write($qrCode)->getString();
            $qrCodeDataUri = 'data:image/svg+xml;base64,'.base64_encode($svg);
        }

        return view('certification-process.show', [
            'category' => $category,
            'company' => $company,
            'audit' => $audit,
            'canManageProcess' => true,
            'canEditProcess' => $canManageProcess,
            'process' => $process,
            'qrCodeDataUri' => $qrCodeDataUri,
        ]);
    }

    public function update(UpdateCertificationProcessRequest $request, string $category, Audit $audit): RedirectResponse
    {
        $category = $this->category($category);
        $company = $audit->company;
        abort_unless($this->authorizedAudits($category, $company, request()->user())->whereKey($audit->getKey())->exists(), 403);
        abort_unless($request->user()->isAdmin() || ($audit->userIsLead($request->user()) && $audit->status !== 'completed'), 403);
        $process = $audit->certificationProcess()->firstOrNew(['category' => $category->value]);
        $validated = $request->validated();
        $oldPaths = [];

        foreach ([
            'summary_document' => 'summary_document_path',
            'audit_correction_document' => 'audit_correction_document_path',
            'certificate_document' => 'certificate_document_path',
        ] as $input => $column) {
            if (! $request->hasFile($input)) {
                continue;
            }

            $path = $request->file($input)->store(
                'certification-processes/'.$audit->id.'/'.$category->value,
                'local'
            );

            if (! is_string($path)) {
                throw new RuntimeException('Dokumen proses sertifikasi gagal disimpan.');
            }

            if ($process->{$column}) {
                $oldPaths[] = $process->{$column};
            }

            $process->{$column} = $path;

            if ($column === 'certificate_document_path' && ! $process->certificate_token) {
                $process->certificate_token = (string) Str::uuid();
            }
        }

        $process->category = $category;
        if (array_key_exists('audit_report', $validated)) {
            $process->audit_report = $validated['audit_report'];
        }
        if (array_key_exists('review_panel', $validated)) {
            $process->review_panel = $validated['review_panel'];
        }
        $audit->terbit_sertifikat = (bool) ($validated['terbit_sertifikat'] ?? false);
        $audit->nomor_sertifikat = $audit->terbit_sertifikat ? ($validated['nomor_sertifikat'] ?? null) : null;
        $audit->tanggal_terbit_sertifikat = $audit->terbit_sertifikat ? ($validated['tanggal_terbit_sertifikat'] ?? null) : null;
        if ($request->hasFile('file_sertifikat')) {
            $audit->file_sertifikat = $request->file('file_sertifikat')->store('certificates/'.$audit->id, 'local');
        } elseif (! $audit->terbit_sertifikat) {
            $audit->file_sertifikat = null;
        }
        $audit->save();
        $process->save();

        foreach ($oldPaths as $oldPath) {
            if (! Storage::disk('local')->delete($oldPath)) {
                Log::warning('Dokumen sertifikasi lama gagal dihapus setelah penggantian.', [
                    'certification_process_id' => $process->id,
                    'path' => $oldPath,
                ]);
            }
        }

        return redirect()
            ->route('certification-process.show', [$category->value, $audit])
            ->with('success', 'Proses sertifikasi berhasil diperbarui.');
    }

    public function download(string $category, Audit $audit, string $document): StreamedResponse
    {
        $category = $this->category($category);
        $company = $audit->company;
        abort_unless($this->authorizedAudits($category, $company, request()->user())->whereKey($audit->getKey())->exists(), 404);

        $column = match ($document) {
            'summary' => 'summary_document_path',
            'correction' => 'audit_correction_document_path',
            'certificate' => 'certificate_document_path',
            default => abort(404),
        };
        $process = $audit->certificationProcess()->where('category', $category->value)->firstOrFail();
        $path = $process->{$column};

        abort_unless(is_string($path) && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download(
            $path,
            $document.'.'.pathinfo($path, PATHINFO_EXTENSION)
        );
    }

    public function certificate(string $token): BinaryFileResponse
    {
        $process = CertificationProcess::query()
            ->where('certificate_token', $token)
            ->firstOrFail();
        $path = $process->certificate_document_path;

        abort_unless(is_string($path) && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="certificate.pdf"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function category(string $category): CertificationCategory
    {
        return CertificationCategory::tryFrom($category) ?? abort(404);
    }

    /**
     * @return array<int, string>
     */
    private function auditScopes(CertificationCategory $category): array
    {
        return match ($category) {
            CertificationCategory::Hulu => ['hulu', 'hulu_pekebun'],
            CertificationCategory::Hilir => ['hilir'],
            CertificationCategory::Bio => ['bioenergi'],
        };
    }

    private function authorizedAudits(CertificationCategory $category, Company $company, ?User $user): HasMany
    {
        return $company->audits()
            ->whereIn('ruang_lingkup', $this->auditScopes($category))
            ->when($user !== null, fn (Builder $query): Builder => $query->visibleTo($user));
    }
}
