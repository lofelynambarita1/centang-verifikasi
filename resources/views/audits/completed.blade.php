@extends('layouts.app')

@section('title', 'Daftar Audit Selesai | Verifikasi Audit ISPO')
@section('eyebrow', 'PENGELOLAAN AUDIT')
@section('heading', 'Daftar Audit Selesai')

@section('actions')
    <div class="app-topbar__actions"><a class="back-button" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg><span>Kembali</span></a></div>
@endsection

@section('content')
    <section class="panel panel--pad">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Nama Perusahaan</th><th>Ruang Lingkup</th><th>Auditor</th><th>Tanggal Selesai</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($audits as $audit)
                        <tr>
                            <td><strong>{{ $audit->company->name }}</strong><div class="cell-meta">{{ $audit->title }}</div></td>
                            <td>{{ $audit->ruang_lingkup ?: $audit->scope ?: '-' }}</td>
                            <td>{{ $audit->auditorNamesText() ?: $audit->leadMember?->user?->name ?: 'Belum ditentukan' }}</td>
                            <td>{{ $audit->completed_at?->translatedFormat('d M Y') ?: $audit->end_date?->translatedFormat('d M Y') ?: '-' }}</td>
                            <td><a class="btn btn--ghost" href="{{ route('audits.show', $audit) }}">Lihat detail</a> <a class="btn btn--primary" href="{{ route('audits.pdf', $audit) }}">Cetak PDF</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada audit selesai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
