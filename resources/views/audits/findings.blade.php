@extends('layouts.app')

@section('title', 'Temuan / Ketidaksesuaian | Verifikasi Audit ISPO')
@section('eyebrow', 'TINDAK LANJUT AUDIT')
@section('heading', 'Temuan / Ketidaksesuaian')

@section('actions')
    <div class="app-topbar__actions"><a class="back-button" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Kembali</span></a></div>
@endsection

@section('content')
    <section class="panel panel--pad">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Nama Perusahaan</th><th>Ruang Lingkup</th><th>Auditor</th><th>Status Audit</th><th>Temuan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($audits as $audit)
                        <tr>
                            <td><strong>{{ $audit->company->name }}</strong><div class="cell-meta">{{ $audit->title }}</div></td>
                            <td>{{ $audit->ruang_lingkup ?: $audit->scope ?: '-' }}</td>
                            <td>{{ $audit->auditorNamesText() ?: $audit->leadMember?->user?->name ?: 'Belum ditentukan' }}</td>
                            <td>{{ $audit->status === 'completed' ? 'Selesai' : ($audit->status === 'in_progress' ? 'Sedang berjalan' : 'Belum mulai') }}</td>
                            <td><span class="late-badge">{{ $audit->findings_count }} Temuan</span></td>
                            <td><a class="btn btn--primary" href="{{ route('audits.show', $audit) }}">Tindak lanjuti</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Tidak ada proyek dengan temuan aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
