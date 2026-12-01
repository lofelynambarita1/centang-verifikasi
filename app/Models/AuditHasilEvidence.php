<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditHasilEvidence extends Model
{
    protected $table = 'audit_hasil_evidences';

    protected $fillable = ['audit_hasil_id', 'path'];

    public function hasil(): BelongsTo
    {
        return $this->belongsTo(AuditHasil::class, 'audit_hasil_id');
    }
}
