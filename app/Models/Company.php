<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Company extends Model
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 'industry', 'address', 'client_year', 'land_area', 'contact_name', 'contact_email',
    ];

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }

    public function latestAudit(): HasOne
    {
        return $this->hasOne(Audit::class)->latestOfMany();
    }

    public function certificationProcesses(): HasManyThrough
    {
        return $this->hasManyThrough(
            CertificationProcess::class,
            Audit::class,
            'company_id',
            'audit_id',
            'id',
            'id',
        );
    }

    public function canManageCertificationProcess(User $user): bool
    {
        return $user->isAdmin()
            || $user->canManageAssignments();
    }

    public function canViewAssignedCertificationProgress(User $user): bool
    {
        return $this->canManageCertificationProcess($user)
            || ($user->isAuditor() && $this->audits()
                ->whereHas('assignees', fn (Builder $query) => $query->whereKey($user->getKey()))
                ->exists());
    }
}
