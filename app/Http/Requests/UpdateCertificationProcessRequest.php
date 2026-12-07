<?php

namespace App\Http\Requests;

use App\Models\Audit;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCertificationProcessRequest extends FormRequest
{
    public function authorize(): bool
    {
        $audit = $this->route('audit');
        $user = $this->user();

        return $audit instanceof Audit
            && $user instanceof User
            && $audit->company->canManageCertificationProcess($user);
    }

    public function rules(): array
    {
        $documentTypes = ['file', 'mimes:pdf,doc,docx', 'extensions:pdf,doc,docx', 'max:20480'];

        return [
            'summary_document' => ['nullable', ...$documentTypes],
            'audit_correction_document' => ['nullable', ...$documentTypes],
            'audit_report' => ['nullable', 'string', 'max:30000'],
            'review_panel' => ['nullable', 'string', 'max:30000'],
            'certificate_document' => ['nullable', 'file', 'mimes:pdf', 'extensions:pdf', 'max:20480'],
            'terbit_sertifikat' => ['nullable', 'boolean'],
            'nomor_sertifikat' => ['nullable', 'string', 'max:255'],
            'tanggal_terbit_sertifikat' => ['nullable', 'date'],
            'file_sertifikat' => ['nullable', 'file', 'mimes:pdf', 'extensions:pdf', 'max:20480'],
        ];
    }
}
