@extends('layouts.app')

@section('title', 'Proses Sertifikasi '.$category->label().' | Verifikasi Audit ISPO')
@section('eyebrow', 'PROSES SERTIFIKASI')
@section('heading', $category->label())

@section('content')
    <section class="certification-company-grid" aria-label="Perusahaan dalam proses sertifikasi {{ $category->label() }}">
        @forelse ($companies as $company)
            @php
                if ($canManageProcess) {
                }
            @endphp
            <article class="certification-company-card">
                <div class="certification-company-card__top">
                    <span class="certification-company-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h1m4 0h1M9 11h1m4 0h1M9 15h1m4 0h1"/>
                        </svg>
                    </span>
                    <span class="certification-company-card__category">{{ $category->label() }}</span>
                </div>
                <h2>{{ $company->name }}</h2>
                <p>{{ $company->industry ?: 'Informasi bidang usaha belum tersedia' }}</p>
                <div class="certification-company-card__footer">
                    @if ($canManageProcess)
                        <span>{{ $company->category_audits_count }} Proyek Audit</span>
                        <a class="btn btn--outline btn--sm" href="{{ route('certification-process.projects', [$category->value, $company]) }}">Lihat proyek</a>
                    @else
                        <span>{{ $company->assigned_audits_count }} audit ditugaskan</span>
                        <a class="btn btn--outline btn--sm" href="{{ route('certification-process.projects', [$category->value, $company]) }}">Lihat proyek</a>
                    @endif
                </div>
            </article>
        @empty
            <div class="certification-empty">
                <strong>Belum ada perusahaan untuk ditampilkan</strong>
            </div>
        @endforelse
    </section>
@endsection
