@extends('layouts.app')

@section('title', 'Proyek '.$category->label().' | '.$company->name)
@section('eyebrow', 'PROSES SERTIFIKASI · '.$category->label())
@section('heading', $company->name)

@section('content')
    <div class="certification-page">
        <a class="back-button" href="{{ route('certification-process.index', $category->value) }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Kembali</span></a>
        <section class="certification-company-grid" aria-label="Daftar proyek audit {{ $company->name }}">
            @foreach ($audits as $audit)
                @php
                    $process = $audit->certificationProcess;
                    $completedStages = collect([
                        filled($process?->summary_document_path),
                        filled($process?->audit_correction_document_path),
                        filled($process?->audit_report),
                        filled($process?->review_panel),
                        filled($process?->certificate_document_path),
                    ])->filter()->count();
                    $projectYear = $audit->start_date?->format('Y') ?: $audit->created_at?->format('Y');
                @endphp
                <article class="certification-company-card">
                    <div class="certification-company-card__top">
                        <span class="certification-company-card__category">{{ $category->label() }}</span>
                        @if ($projectYear)<span class="role-badge role-badge--admin">{{ $projectYear }}</span>@endif
                    </div>
                    <h2>{{ $audit->title ?: 'Audit Verifikasi ISPO' }} @if ($audit->terbit_sertifikat || $audit->nomor_sertifikat)<span class="role-badge role-badge--auditor">Tersertifikasi</span>@endif</h2>
                    <p>{{ $audit->start_date?->translatedFormat('d M Y') ?: 'Tanggal belum ditentukan' }} · {{ $audit->status === 'completed' ? 'Selesai' : 'Berjalan' }}</p>
                    <div class="certification-company-card__footer">
                        <span>{{ $completedStages }} dari 5 bagian terisi</span>
                        <div>
                            <a class="btn btn--outline btn--sm" href="{{ route('certification-process.show', [$category->value, $audit]) }}">Kelola proses</a>
                            @if (auth()->user()->isAdmin())
                                <details class="project-delete">
                                    <summary class="btn btn--danger btn--sm">Hapus proyek</summary>
                                    <form method="POST" action="{{ route('audits.destroy', $audit) }}" class="project-delete__form">
                                        @csrf
                                        @method('DELETE')
                                        <p>Ketik ulang judul proyek untuk mengonfirmasi penghapusan:</p>
                                        <strong>{{ $audit->title }}</strong>
                                        <input name="title_confirmation" type="text" required autocomplete="off" placeholder="Ketik judul proyek persis seperti di atas">
                                        <button class="btn btn--danger btn--sm" type="submit">Konfirmasi hapus</button>
                                    </form>
                                </details>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    </div>
@endsection
