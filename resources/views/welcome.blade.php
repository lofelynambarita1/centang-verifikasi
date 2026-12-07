@extends('layouts.app')

@section('title', 'Dashboard | Verifikasi Audit ISPO')
@section('eyebrow', 'VERIFIKASI AUDIT ISPO')
@section('heading', 'Dashboard')

@section('actions')
@endsection

@section('content')
    {{-- Kartu statistik --}}
    <section class="stat-grid" aria-label="Ringkasan audit">
        <a class="stat-card stat-card--green" href="{{ route('companies.index') }}">
            <div class="stat-card__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="4" y="2" width="16" height="20" rx="1.5"/>
                    <path d="M9 22v-4h6v4"/>
                    <path d="M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/>
                </svg>
            </div>
            <p class="stat-card__label">Total perusahaan</p>
            <strong class="stat-card__value">{{ $stats['companies'] }}</strong>
        </a>

        <a class="stat-card stat-card--teal" href="{{ route('audits.assignments.index') }}">
            <div class="stat-card__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 7l-8.5 8.5-5-5L2 17"/>
                    <path d="M16 7h6v6"/>
                </svg>
            </div>
            <p class="stat-card__label">Audit berjalan</p>
            <strong class="stat-card__value">{{ $stats['in_progress'] }}</strong>
        </a>

        <a class="stat-card stat-card--amber" href="{{ route('audits.completed') }}">
            <div class="stat-card__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M8 12l3 3 6-6"/>
                </svg>
            </div>
            <p class="stat-card__label">Audit selesai</p>
            <strong class="stat-card__value">{{ $stats['completed'] }}</strong>
        </a>

        <a class="stat-card stat-card--coral" href="{{ route('audits.findings') }}">
            <div class="stat-card__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.3 3.9L1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/>
                    <path d="M12 9v4"/>
                    <path d="M12 17h.01"/>
                </svg>
            </div>
            <p class="stat-card__label">Temuan / ketidaksesuaian</p>
            <strong class="stat-card__value">{{ $stats['not_met_items'] }}</strong>
        </a>
    </section>

    @if ($canViewAllProgress && ($filters['search'] ?? '') === '')
        @php
            $indicatorTotal = $stats['total_items'];
            $metEnd = $indicatorTotal > 0 ? $stats['met_items'] / $indicatorTotal * 100 : 0;
            $notMetEnd = $metEnd + ($indicatorTotal > 0 ? $stats['not_met_items'] / $indicatorTotal * 100 : 0);
            $notApplicableEnd = $notMetEnd + ($indicatorTotal > 0 ? $stats['not_applicable_items'] / $indicatorTotal * 100 : 0);
        @endphp

        <section class="panel panel--pad dashboard-overall" aria-labelledby="dashboard-overall-title">
            <div class="panel__head">
                <div class="dashboard-section-heading">
                    <span class="dashboard-section-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v9h9"/>
                            <path d="M20.5 15A9 9 0 1 1 9 3.5"/>
                        </svg>
                    </span>
                    <div>
                        <h2 id="dashboard-overall-title">Status Seluruh Indikator</h2>
                        <p>Total keseluruhan penilaian</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-overall__body">
                <div
                    class="dashboard-overall__chart"
                    role="img"
                    aria-label="Diagram lingkaran status indikator: Memenuhi {{ $stats['met_items'] }}, Belum memenuhi {{ $stats['not_met_items'] }}, Tidak berlaku {{ $stats['not_applicable_items'] }}, Menunggu penilaian {{ $stats['pending_items'] }}"
                    @if ($indicatorTotal > 0)
                        style="--dashboard-met-end: {{ $metEnd }}%; --dashboard-not-met-end: {{ $notMetEnd }}%; --dashboard-not-applicable-end: {{ $notApplicableEnd }}%;"
                    @endif
                >
                    <div class="dashboard-overall__chart-center">
                        <strong>{{ $stats['completion_percentage'] }}%</strong>
                        <span>terverifikasi</span>
                    </div>
                </div>

                <div class="dashboard-overall__details">
                    <ul class="dashboard-overall__legend">
                        @foreach ([
                            ['key' => 'met', 'label' => 'Memenuhi', 'count' => $stats['met_items'], 'percentage' => $stats['met_percentage'], 'companies' => $statusCompanies['met']],
                            ['key' => 'not-met', 'label' => 'Belum memenuhi', 'count' => $stats['not_met_items'], 'percentage' => $stats['not_met_percentage'], 'companies' => $statusCompanies['not_met']],
                            ['key' => 'not-applicable', 'label' => 'Tidak berlaku', 'count' => $stats['not_applicable_items'], 'percentage' => $stats['not_applicable_percentage'], 'companies' => $statusCompanies['not_applicable']],
                            ['key' => 'pending', 'label' => 'Menunggu penilaian', 'count' => $stats['pending_items'], 'percentage' => $stats['pending_percentage'], 'companies' => $statusCompanies['pending']],
                        ] as $status)
                            <li data-status="{{ $status['key'] }}">
                                <span class="dashboard-overall__swatch dashboard-overall__swatch--{{ $status['key'] }}" aria-hidden="true"></span>
                                <span>{{ $status['label'] }}</span>
                                <strong>{{ $status['count'] }}</strong>
                                <span class="dashboard-overall__percentage">{{ number_format($status['percentage'], 1) }}%</span>
                                <details class="dashboard-overall__companies">
                                    <summary>Perusahaan ({{ $status['companies']->count() }})</summary>
                                    @if ($status['companies']->isNotEmpty())
                                        <ul>
                                            @foreach ($status['companies'] as $companyName)
                                                <li>{{ $companyName }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>Belum ada perusahaan pada status ini.</p>
                                    @endif
                                </details>
                            </li>
                        @endforeach
                    </ul>
                    <p class="dashboard-overall__summary">{{ $stats['completed_items'] }} dari {{ $stats['total_items'] }} indikator telah dinilai</p>
                </div>
            </div>
        </section>
    @endif

    <section class="panel panel--pad dashboard-projects" id="active-projects">
        <div class="panel__head">
            <div class="dashboard-section-heading">
                <span class="dashboard-section-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/>
                    </svg>
                </span>
                <div>
                    <h2>Proyek audit aktif</h2>
                </div>
            </div>
            @if ($canViewAllProgress)
                <a class="panel__link" href="{{ route('audits.assignments.index') }}">Lihat penugasan</a>
            @endif
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="dashboard-live-search" data-live-search-form>
            <label class="sr-only" for="dashboard-search">Cari proyek audit aktif</label>
            <span class="dashboard-live-search__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
                </svg>
            </span>
            <input id="dashboard-search" name="search" type="search" value="{{ old('search', $filters['search'] ?? '') }}" placeholder="Cari proyek audit aktif..." autocomplete="off" data-live-search-input>
            <button class="dashboard-live-search__clear" type="button" aria-label="Hapus pencarian" data-live-search-clear @if (($filters['search'] ?? '') === '') hidden @endif>×</button>
        </form>

        <div data-live-search-results>
        <div class="table-wrap">
            <table class="table dashboard-projects__table">
                <thead>
                    <tr>
                        <th>Perusahaan dan judul audit</th>
                        <th>Lead Auditor dan tim</th>
                        <th>Rentang tanggal</th>
                        <th>Progres indikator</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activeAudits as $audit)
                        @php
                            $progressSummary = $dashboardProgress[$audit->id]['summary'];
                            $principleProgress = $dashboardProgress[$audit->id]['principles'];
                            $teamAuditorNames = $audit->teamAuditors()
                                ->reject(fn ($user) => $user->id === $audit->leadMember?->user_id)
                                ->pluck('name')
                                ->implode(', ');
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $audit->company->name }}</strong>
                                <div class="cell-meta">{{ $audit->title ?: 'Audit Verifikasi ISPO' }}</div>
                            </td>
                            <td>
                                <strong class="dashboard-projects__team-lead">{{ $audit->leadMember?->user?->name ?: 'Lead belum ditentukan' }}</strong>
                                <div class="cell-meta dashboard-projects__team">Tim: {{ $teamAuditorNames ?: 'Belum ditentukan' }}</div>
                            </td>
                            <td class="dashboard-projects__dates">
                                <div>{{ $audit->start_date?->translatedFormat('d M Y') ?: 'Belum ditentukan' }}</div>
                                <div class="dashboard-projects__date-end">
                                    {{ $audit->end_date ? 's/d '.$audit->end_date->translatedFormat('d M Y') : 'Tanggal akhir belum ditentukan' }}
                                </div>
                            </td>
                            <td>
                                <div class="progress dashboard-projects__progress">
                                    <div class="progress__track">
                                        <div class="progress__bar" style="width:{{ $progressSummary['percentage'] }}%"></div>
                                    </div>
                                    <span class="progress__pct">{{ $progressSummary['percentage'] }}%</span>
                                </div>
                                <div class="cell-meta"><strong>{{ $progressSummary['verified'] }}</strong> / {{ $progressSummary['total'] }} indikator selesai</div>
                                @if ($principleProgress !== [])
                                    <details class="dashboard-projects__principles">
                                        <summary>Progres per prinsip</summary>
                                        <ul>
                                            @foreach ($principleProgress as $principle)
                                                <li data-principle="{{ $principle['principle'] }}">
                                                    <div class="dashboard-projects__principle-label">
                                                        <span>Prinsip {{ $principle['principle'] }}</span>
                                                        <strong>{{ $principle['percentage'] }}%</strong>
                                                    </div>
                                                    <div
                                                        class="dashboard-projects__principle-track"
                                                        role="progressbar"
                                                        aria-label="Progres Prinsip {{ $principle['principle'] }}"
                                                        aria-valuenow="{{ $principle['percentage'] }}"
                                                        aria-valuemin="0"
                                                        aria-valuemax="100"
                                                        aria-valuetext="{{ $principle['verified'] }} dari {{ $principle['total'] }} indikator selesai"
                                                    >
                                                        <span style="width: {{ $principle['percentage'] }}%"></span>
                                                    </div>
                                                    <span class="dashboard-projects__principle-count">{{ $principle['verified'] }} / {{ $principle['total'] }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </details>
                                @endif
                            </td>
                            <td class="dashboard-projects__action">
                                <a class="btn btn--ghost btn--sm" href="{{ route('audits.show', $audit) }}">Buka</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M22 12h-6l-2 3h-4l-2-3H2"/>
                                        <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>
                                    </svg>
                                    <strong>Tidak ada proyek audit aktif</strong>
                                    <span>{{ ($filters['search'] ?? '') !== '' ? 'Tidak ditemukan proyek aktif yang sesuai dengan pencarian.' : 'Proyek yang belum mulai atau sedang diverifikasi akan muncul di sini.' }}</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($activeAudits->total() > 0)
            <div class="pagination-row" aria-label="Navigasi proyek audit aktif">
                <span>Menampilkan {{ $activeAudits->firstItem() }}–{{ $activeAudits->lastItem() }} dari {{ $activeAudits->total() }} proyek</span>
                <div class="filter-actions">
                    @if ($activeAudits->onFirstPage())
                        <span class="btn btn--ghost" aria-disabled="true">Sebelumnya</span>
                    @else
                        <a class="btn btn--ghost" href="{{ $activeAudits->previousPageUrl() }}">Sebelumnya</a>
                    @endif
                    <span class="btn btn--primary">{{ $activeAudits->currentPage() }} / {{ $activeAudits->lastPage() }}</span>
                    @if ($activeAudits->hasMorePages())
                        <a class="btn btn--ghost" href="{{ $activeAudits->nextPageUrl() }}">Selanjutnya</a>
                    @else
                        <span class="btn btn--ghost" aria-disabled="true">Selanjutnya</span>
                    @endif
                </div>
            </div>
        @endif
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('[data-live-search-form]');
        const input = document.querySelector('[data-live-search-input]');
        const clear = document.querySelector('[data-live-search-clear]');
        const results = document.querySelector('[data-live-search-results]');
        if (!form || !input || !clear || !results) return;

        let debounceTimer;
        let requestController;

        const loadResults = function (url) {
            if (requestController) requestController.abort();
            requestController = new AbortController();
            results.setAttribute('aria-busy', 'true');
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }, signal: requestController.signal })
                .then((response) => response.text())
                .then((html) => {
                    const documentParser = new DOMParser();
                    const nextResults = documentParser.parseFromString(html, 'text/html').querySelector('[data-live-search-results]');
                    if (nextResults) results.innerHTML = nextResults.innerHTML;
                    window.history.replaceState({}, '', url);
                })
                .catch((error) => { if (error.name !== 'AbortError') console.error(error); })
                .finally(() => results.removeAttribute('aria-busy'));
        };

        form.addEventListener('submit', (event) => event.preventDefault());
        input.addEventListener('input', function () {
            clear.hidden = input.value.trim() === '';
            window.clearTimeout(debounceTimer);
            debounceTimer = window.setTimeout(() => {
                const url = new URL(form.action, window.location.origin);
                if (input.value.trim()) url.searchParams.set('search', input.value.trim());
                loadResults(url.toString());
            }, 350);
        });
        clear.addEventListener('click', function () {
            input.value = '';
            clear.hidden = true;
            window.clearTimeout(debounceTimer);
            loadResults(form.action);
            input.focus();
        });
        results.addEventListener('click', function (event) {
            const link = event.target.closest('.pagination-row a');
            if (!link) return;
            event.preventDefault();
            loadResults(link.href);
        });
    });
</script>
@endpush
