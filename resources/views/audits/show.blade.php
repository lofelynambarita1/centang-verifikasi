@extends('layouts.app')

@php
    $totalItems = $allItems->count();
    $verifiedItems = $allItems->whereIn('status', ['compliant', 'non_compliant', 'not_applicable'])->count();
    $progress = $totalItems ? round(($verifiedItems / $totalItems) * 100) : 0;
    $nonCompliant = $allItems->where('status', 'non_compliant')->count();
    $compliant = $allItems->where('status', 'compliant')->count();
    $na = $allItems->where('status', 'not_applicable')->count();
    $statusTabs = [
        ['label' => 'Semua', 'count' => $totalItems],
        ['label' => 'Memenuhi', 'count' => $compliant],
        ['label' => 'Tidak memenuhi', 'count' => $nonCompliant],
        ['label' => 'NA', 'count' => $na],
    ];
@endphp

@section('title', 'Verifikasi Audit | '.$audit->company->name)
@section('eyebrow', 'VERIFIKASI')
@section('heading', $audit->verificationHeading())

@section('actions')
    <div class="page-actions">
        <a class="btn btn--outline" href="{{ route('companies.edit', $audit->company) }}">Edit data</a>

        @if ($canDownloadReport)
            <div class="menu-split" data-menu>
                <button class="btn btn--outline menu-split__trigger menu-split__trigger--plain" type="button" aria-expanded="false" aria-controls="audit-export-menu">
                    Cetak laporan
                </button>
                <div class="menu-split__panel" id="audit-export-menu" role="menu" aria-label="Export laporan">
                    <a class="menu-split__item" href="{{ route('audits.pdf', $audit) }}" target="_blank" rel="noopener noreferrer" role="menuitem">Cetak laporan</a>
                    <a class="menu-split__item" href="{{ route('audits.pdf', $audit) }}" target="_blank" rel="noopener noreferrer" role="menuitem">Preview PDF</a>
                    <a class="menu-split__item menu-split__item--primary" href="{{ route('audits.pdf', ['audit' => $audit, 'download' => 1]) }}" role="menuitem">Unduh Laporan PDF</a>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wrappers = document.querySelectorAll('[data-menu]');

            wrappers.forEach((wrapper) => {
                const trigger = wrapper.querySelector('.menu-split__trigger');
                const panel = wrapper.querySelector('.menu-split__panel');

                if (!trigger || !panel) {
                    return;
                }

                const closeMenu = () => {
                    wrapper.classList.remove('is-open');
                    trigger.setAttribute('aria-expanded', 'false');
                    panel.setAttribute('hidden', 'hidden');
                };

                const openMenu = () => {
                    wrapper.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                    panel.removeAttribute('hidden');
                };

                trigger.addEventListener('click', function (event) {
                    event.stopPropagation();
                    const isOpen = wrapper.classList.contains('is-open');
                    wrappers.forEach((menu) => {
                        const menuTrigger = menu.querySelector('.menu-split__trigger');
                        const menuPanel = menu.querySelector('.menu-split__panel');
                        if (menu !== wrapper && menuTrigger && menuPanel) {
                            menu.classList.remove('is-open');
                            menuTrigger.setAttribute('aria-expanded', 'false');
                            menuPanel.setAttribute('hidden', 'hidden');
                        }
                    });

                    if (isOpen) {
                        closeMenu();
                    } else {
                        openMenu();
                    }
                });

                document.addEventListener('click', function (event) {
                    if (!wrapper.contains(event.target)) {
                        closeMenu();
                    }
                });

                closeMenu();
            });
        });
    </script>
@endpush

@section('content')
    @if ($isReadOnly)
        <div class="alert alert--info">Mode baca saja. Proyek ini merupakan riwayat audit atau tidak sedang ditugaskan kepada Anda.</div>
    @endif

    @if ($previousAudits->isNotEmpty())
        <section class="panel panel--pad" aria-labelledby="previous-audits-title">
            <div class="panel__head">
                <div>
                    <span class="field-label">Referensi</span>
                    <h2 id="previous-audits-title">Referensi Audit Sebelumnya</h2>
                </div>
                <span class="company-history__count">{{ $previousAudits->count() }} audit selesai</span>
            </div>
            <div class="stack-list">
                @foreach ($previousAudits as $previousAudit)
                    <div class="stack-list__item">
                        <div>
                            <strong>{{ $previousAudit->title ?: 'Audit sebelumnya' }}</strong>
                            <span>{{ $previousAudit->start_date?->format('Y') ?: $previousAudit->created_at?->format('Y') }} · {{ $previousAudit->items->whereNotNull('status')->count() }} indikator dinilai</span>
                        </div>
                        <div class="stack-list__actions">
                            <a class="btn btn--ghost btn--sm" href="{{ route('audits.show', $previousAudit) }}">Lihat hasil</a>
                            <a class="btn btn--ghost btn--sm" href="{{ route('audits.pdf', $previousAudit) }}" target="_blank" rel="noopener noreferrer">Download PDF</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
    <section class="hero">
        <div class="hero__head">
            <div>
                <div class="hero__title">{{ $audit->company->name }}</div>
                <div class="hero__sub">{{ $audit->title ?: 'Audit Verifikasi ISPO' }}</div>
            </div>
        </div>
        <div class="hero__body audit-identity">
            <div class="meta-row"><span>Nama Perusahaan</span><b>:</b><strong>{{ $audit->company->name ?: '-' }}</strong></div>
            <div class="meta-row"><span>Alamat Perusahaan</span><b>:</b><strong>{{ $audit->company->address ?: '-' }}</strong></div>
            @unless ($audit->isHilir())
                <div class="meta-row"><span>Luasan Lahan</span><b>:</b><strong>{{ $audit->company->land_area !== null ? number_format((float) $audit->company->land_area, 2, ',', '.') . ' Ha' : '-' }}</strong></div>
            @endunless
            <div class="meta-row"><span>Auditor</span><b>:</b>
                <div>
                    <div><strong>Lead Auditor:</strong> {{ $audit->leadMember?->user?->name ?? $audit->auditor_name ?? '-' }}</div>
                    @if ($teamAuditorNames->isNotEmpty())
                        <div><strong>Tim Auditor:</strong> {{ $teamAuditorNames->join(', ') }}</div>
                    @endif
                </div>
            </div>
            <div class="meta-row"><span>Tanggal Audit</span><b>:</b><strong>{{ $audit->start_date && $audit->end_date
                ? ($audit->start_date->locale('id')->translatedFormat('d F Y').' – '.$audit->end_date->locale('id')->translatedFormat('d F Y'))
                : ($audit->due_date?->locale('id')->translatedFormat('d F Y') ?: '-') }}</strong></div>
            <div class="meta-row"><span>Deadline Proyek</span><b>:</b><strong>{{ $audit->due_date?->locale('id')->translatedFormat('d F Y') ?: '-' }}</strong></div>
        </div>
    </section>

    <section class="audit-summary audit-summary--combined" aria-label="{{ $canViewAllProgress ? 'Progres verifikasi keseluruhan' : 'Progres prinsip yang ditugaskan' }}">
        <div class="summary-head">
            <strong>{{ $canViewAllProgress ? 'Progres verifikasi keseluruhan' : 'Progres prinsip yang ditugaskan' }}</strong>
            <div class="summary-metric">
                <span>{{ $progressSummary['verified'] }} / {{ $progressSummary['total'] }} indikator terisi</span>
                <strong>{{ $progressSummary['percentage'] }}%</strong>
            </div>
        </div>
        <div class="progress progress--lg">
            <div class="progress__track">
                <div class="progress__bar" style="width: {{ $progressSummary['percentage'] }}%"></div>
            </div>
        </div>
        <div class="summary-foot">
            <span>Memenuhi: {{ $progressSummary['compliant'] }}</span>
            <span> · </span>
            <span>Tidak memenuhi: {{ $progressSummary['non_compliant'] }}</span>
            <span> · </span>
            <span>NA: {{ $progressSummary['not_applicable'] }}</span>
            <span> · </span>
            <span>Menunggu penilaian: {{ $progressSummary['pending'] }}</span>
        </div>
    </section>

    @can('update-audit-summary', $audit)
        <section class="hero" aria-labelledby="audit-summary-notes-heading">
            <div class="hero__head">
                <div>
                    <div class="hero__title" id="audit-summary-notes-heading">Ringkasan Penilaian Lead Auditor</div>
                    <div class="hero__sub">Catatan ini akan ditampilkan pada laporan audit dan PDF.</div>
                </div>
            </div>
            <div class="hero__body">
                <form class="field--wide" method="POST" action="{{ route('audits.summary.update', $audit) }}">
                    @csrf
                    @method('PUT')
                    <div class="field">
                        <label for="summary_notes">Ringkasan Penilaian</label>
                        <textarea class="note-box" id="summary_notes" name="summary_notes" rows="6" maxlength="10000" placeholder="{{ implode("\n\n", $audit->defaultSummaryParagraphs()) }}">{{ old('summary_notes', $audit->summary_notes) }}</textarea>
                        @error('summary_notes')
                            <span class="form-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="hasil-actions">
                        <button class="btn btn--primary" type="submit">Simpan Ringkasan</button>
                    </div>
                </form>
            </div>
        </section>
    @endcan

    @if ($isIspoChecklist && $principleProgress !== [])
        <section class="audit-principle-progress audit-summary__principle-details" aria-label="Progres verifikasi per prinsip">
            <div class="audit-principle-progress__heading">
                <h2>{{ $filterMyPrinciples ? 'Prinsip yang menjadi tugas Anda' : 'Semua prinsip audit' }}</h2>
                <p>{{ $filterMyPrinciples ? 'Pilih kartu prinsip yang menjadi tanggung jawab Anda.' : 'Pilih kartu prinsip sebagai referensi.' }}</p>
            </div>
            <div class="principle-filter" role="group" aria-label="Filter prinsip">
                @if ($assignedPrinciples !== [])
                    <a class="principle-filter__option {{ $filterMyPrinciples ? 'is-active' : '' }}" href="{{ route('audits.show', ['audit' => $audit, 'principle' => 'mine']) }}">Tugas Saya <span>{{ count($assignedPrinciples) }}</span></a>
                @endif
                <a class="principle-filter__option {{ ! $filterMyPrinciples ? 'is-active' : '' }}" href="{{ route('audits.show', ['audit' => $audit, 'principle' => 'all']) }}">Semua Prinsip <span>{{ $audit->principleCount() }}</span></a>
            </div>
            <div class="audit-principle-progress__grid">
                @foreach ($principleProgress as $principle)
                    @php
                        $principleNumber = (int) $principle['principle'];
                        $isSelectedPrinciple = $currentPrinciple === $principleNumber;
                        $isMyPrinciple = in_array($principleNumber, $assignedPrinciples, true);
                    @endphp
                    <a class="audit-principle-progress__item {{ $isSelectedPrinciple ? 'is-selected' : '' }}" data-principle="{{ $principleNumber }}" href="{{ route('audits.show', ['audit' => $audit, 'page' => $loop->iteration, 'principle' => $filterMyPrinciples ? 'mine' : 'all']) }}">
                        <div class="audit-principle-progress__label">
                            <strong>Prinsip {{ $principleNumber }}</strong>
                            <span>@if ($isMyPrinciple)<small class="principle-badge">Tugas Anda</small>@endif {{ $principle['percentage'] }}%</span>
                        </div>
                        <div
                            class="audit-principle-progress__track"
                            role="progressbar"
                            aria-label="Progres Prinsip {{ $principle['principle'] }}"
                            aria-valuenow="{{ $principle['percentage'] }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-valuetext="{{ $principle['verified'] }} dari {{ $principle['total'] }} indikator selesai"
                        >
                            <span style="width: {{ $principle['percentage'] }}%"></span>
                        </div>
                        <span class="audit-principle-progress__count">{{ $principle['verified'] }} / {{ $principle['total'] }} indikator selesai</span>
                        <span class="audit-principle-progress__pic">PIC: {{ $assigneesByPrinciple->get($principleNumber, 'Belum ditugaskan') }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="tabs" role="navigation" aria-label="Pilih prinsip">
        @if ($isIspoChecklist)
            <div class="tabs__filters" role="group" aria-label="Filter prinsip">
                @if ($assignedPrinciples !== [])
                    <a class="tab {{ $filterMyPrinciples ? 'active' : '' }}" href="{{ route('audits.show', ['audit' => $audit, 'principle' => 'mine']) }}">Tugas Saya</a>
                @endif
                <a class="tab {{ ! $filterMyPrinciples ? 'active' : '' }}" href="{{ route('audits.show', ['audit' => $audit, 'principle' => 'all']) }}">Semua Prinsip</a>
            </div>
            @foreach ($principles as $principleNumber => $principleItems)
                @php
                    $hasNonCompliantItems = $principleItems->contains(fn ($item): bool => $item->status === 'non_compliant');
                    $principlePic = $assigneesByPrinciple->get($principleNumber, 'Belum ditugaskan');
                @endphp
                <a
                    class="tab {{ $currentPrinciple === $principleNumber ? 'active' : '' }} {{ $hasNonCompliantItems ? 'tab--non-compliant' : '' }}"
                    href="{{ route('audits.show', ['audit' => $audit, 'page' => $principleNumber, 'principle' => $filterMyPrinciples ? 'mine' : 'all']) }}"
                    aria-label="Prinsip {{ $principleNumber }} · {{ $principleItems->count() }} indikator{{ $hasNonCompliantItems ? ', terdapat indikator tidak memenuhi' : '' }}"
                >
                    Prinsip {{ $principleNumber }} · {{ $principleItems->count() }}
                    @if ($hasNonCompliantItems)
                        <span class="tab__warning" aria-hidden="true">!</span>
                    @endif
                    <span class="tab__mine">PIC: {{ $principlePic }}</span>
                    @if (in_array((int) $principleNumber, $assignedPrinciples, true))
                        <span class="tab__mine">Tugas Anda</span>
                    @endif
                </a>
            @endforeach
        @else
            @foreach ($statusTabs as $index => $tab)
                <button type="button" class="tab {{ $index === 0 ? 'active' : '' }}">{{ $tab['label'] }} · {{ $tab['count'] }}</button>
            @endforeach
        @endif
    </div>

    <section class="checklist-block" aria-label="Prinsip verifikasi">
        @php
            $principleTitles = $audit->principleTitles();
            $activePrinciple = $isIspoChecklist ? $currentPrinciple : 1;
        @endphp
        <div class="principle-head">
            <span class="num">Prinsip {{ $activePrinciple }}</span>
            <h2>{{ $principleTitles[$activePrinciple] ?? '' }}</h2>
            <span class="chip chip--todo">PIC: {{ $assigneesByPrinciple->get($activePrinciple, 'Belum ditugaskan') }}</span>
            @if (in_array((int) $activePrinciple, $assignedPrinciples, true))
                <span class="chip chip--done">Tugas Anda</span>
            @endif
        </div>

        @php
            $criteriaMap = $audit->criteriaMap();
            $previousCriteria = null;
        @endphp

        @forelse ($items as $item)
            @php
                $parsedIndicator = \App\Models\Audit::parseIndicatorTitle($item->title);
                $indicatorCode = $parsedIndicator['code'] ?? $loop->iteration;
                $indicatorTitle = $parsedIndicator['title'];
                $criteriaCode = $isIspoChecklist ? $audit->criteriaCodeFor($item->title) : null;
                $criteriaInfo = $criteriaCode ? ($criteriaMap[$criteriaCode] ?? null) : null;
                $verificationMethod = $audit->verificationMethodFor($item->title);
                $statusLabel = $item->status === 'compliant' ? 'Memenuhi' : ($item->status === 'non_compliant' ? 'Tidak memenuhi' : ($item->status === 'not_applicable' ? 'NA' : 'Belum diperiksa'));
                $statusClass = $item->status === 'compliant' ? 'chip--done' : ($item->status === 'non_compliant' ? 'chip--red' : ($item->status === 'not_applicable' ? 'chip--todo' : 'chip--todo'));
                $canEditItem = $canEditAllItems || $editablePrinciples->contains($item->principleNumber());
                $assignedAuditorNames = $assigneesByPrinciple->get($item->principleNumber());
                $canUpdateChecklist = auth()->user()?->canUpdateChecklist($item) ?? false;
            @endphp

            @if ($criteriaInfo && $criteriaCode !== $previousCriteria)
                <div class="criteria-head">
                    <span class="criteria-code">{{ $criteriaCode }}</span>
                    <span class="criteria-title">{{ $criteriaInfo['title'] }}</span>
                </div>
                @if (! empty($criteriaInfo['description']))
                    <p class="criteria-desc">{{ $criteriaInfo['description'] }}</p>
                @endif
                @php $previousCriteria = $criteriaCode; @endphp
            @endif

            <article class="checklist-item">
                @unless ($canEditItem)
                    <span class="chip chip--todo" role="status">
                        Mode Pratinjau
                        @if ($assignedAuditorNames)
                            (Ditugaskan kepada {{ $assignedAuditorNames }})
                        @else
                            (Belum ditugaskan)
                        @endif
                    </span>
                @endunless
                <div class="checklist-top">
                    <div class="checklist-num">{{ $indicatorCode }}</div>
                    <div class="checklist-body">
                        <p class="checklist-gist">{{ $indicatorTitle }}</p>
                        <div class="parameter-box">
                            <div class="parameter-label">Parameter</div>
                            <div class="parameter-body">{!! nl2br(e($item->description ?: 'Tersedia dokumen dan bukti pendukung sesuai persyaratan.')) !!}</div>
                        </div>
                        @if ($verificationMethod !== null)
                            <div class="parameter-box parameter-box--method">
                                <div class="parameter-label">Metode Verifikasi</div>
                                <div class="parameter-body">{{ $verificationMethod }}</div>
                            </div>
                        @endif

                        <div class="hasil-block">
                            @php $previousReference = $previousAuditItems->get($item->title); @endphp
                            @if ($previousReference)
                                <details class="panel panel--subtle" style="margin-bottom: 1rem">
                                    <summary>Referensi indikator dari {{ $previousReference['audit']->title ?: 'audit sebelumnya' }}</summary>
                                    <p><strong>Status:</strong> {{ $previousReference['item']->status === 'compliant' ? 'Memenuhi' : ($previousReference['item']->status === 'non_compliant' ? 'Tidak memenuhi' : ($previousReference['item']->status === 'not_applicable' ? 'NA' : 'Belum diperiksa')) }}</p>
                                    @foreach ($previousReference['item']->hasils as $previousResult)
                                        <p>{{ $previousResult->content ?: 'Tidak ada catatan hasil audit.' }}</p>
                                    @endforeach
                                </details>
                            @endif
                            <div class="hasil-head">
                                <span class="field-label">Hasil Audit</span>
                                <span class="hasil-count" data-hasil-count>{{ $item->hasils->count() }} hasil</span>
                            </div>

                            <div class="hasil-list">
                                @forelse ($item->hasils as $hasil)
                                    <div class="hasil-card" id="hasil-{{ $hasil->id }}" data-hasil-card>
                                        @if ($canEditItem)
                                            <div class="hasil-card__toolbar">
                                                <button class="hasil-card__action" type="button" data-focus-hasil aria-label="Edit hasil audit"><span aria-hidden="true">✎</span> Edit</button>
                                                <button class="hasil-card__action hasil-card__action--danger" type="button" data-delete-hasil aria-label="Hapus hasil audit"><span aria-hidden="true">⌫</span> Hapus</button>
                                            </div>
                                            <form method="POST" action="{{ route('audit-hasils.update', $hasil) }}" enctype="multipart/form-data" class="hasil-form" data-async-evidence-form>
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="page" value="{{ $currentPage }}">
                                                <textarea class="note-box" name="content" rows="2" placeholder="Tulis hasil audit...">{{ old('content', $hasil->content) }}</textarea>
                                                <div class="hasil-actions">
                                                    <label class="hasil-file upload-control">Tambah bukti
                                                        <input type="file" name="evidence[]" accept=".pdf,.jpg,.jpeg,.png" multiple>
                                                        <span>Pilih file</span>
                                                    </label>
                                                    @if ($hasil->evidence_path)
                                                        @php
                                                            $evidenceUrl = $evidenceUrls['hasil-'.$hasil->id] ?? null;
                                                            $evidenceExt = strtolower(pathinfo($hasil->evidence_path, PATHINFO_EXTENSION));
                                                            $isImageEvidence = in_array($evidenceExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                                                        @endphp

                                                        @if ($evidenceUrl)
                                                            @if ($isImageEvidence)
                                                                <div class="evidence-preview-wrap">
                                                                    <a class="evidence-preview-link" href="{{ $evidenceUrl }}" target="_blank" rel="noreferrer">
                                                                        <img class="evidence-thumbnail" src="{{ $evidenceUrl }}" alt="Bukti audit">
                                                                    </a>
                                                                    <button class="evidence-remove" type="button" data-remove-evidence aria-label="Hapus bukti">×</button>
                                                                </div>
                                                            @endif
                                                            <a class="hasil-evidence-link" href="{{ $evidenceUrl }}" target="_blank" rel="noreferrer">Lihat bukti</a>
                                                        @else
                                                            <span class="hasil-evidence-link">Bukti tidak tersedia</span>
                                                        @endif
                                                        <div class="evidence-gallery hasil-evidence-gallery" data-evidence-gallery data-edit-gallery>
                                                            @foreach ($hasil->evidences as $extraEvidence)
                                                                @php $extraEvidenceUrl = route('audit-hasils.evidence', $hasil).'?file='.$extraEvidence->id; @endphp
                                                                <div class="evidence-preview-wrap">
                                                                    <a class="evidence-preview-link" href="{{ $extraEvidenceUrl }}" target="_blank" rel="noreferrer"><img class="evidence-thumbnail" src="{{ $extraEvidenceUrl }}" alt="Bukti audit"></a>
                                                                    <button class="evidence-remove" type="button" data-delete-evidence="{{ route('audit-hasil-evidence.destroy', $extraEvidence) }}" aria-label="Hapus bukti">×</button>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                    @endif
                                                    <button class="save-btn" type="submit">Simpan</button>
                                                </div>
                                            </form>
                                            <form method="POST" action="{{ route('audit-hasils.destroy', $hasil) }}" class="hasil-delete" data-delete-hasil-form>
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="page" value="{{ $currentPage }}">
                                                <button type="submit" class="hasil-delete">Hapus</button>
                                            </form>
                                        @else
                                            <p>{{ $hasil->content ?: 'Tidak ada catatan hasil audit.' }}</p>
                                            @if ($hasil->evidence_path)
                                                @php
                                                    $evidenceUrl = $evidenceUrls['hasil-'.$hasil->id] ?? null;
                                                    $evidenceExt = strtolower(pathinfo($hasil->evidence_path, PATHINFO_EXTENSION));
                                                    $isImageEvidence = in_array($evidenceExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                                                @endphp
                                                @if ($evidenceUrl)
                                                    @if ($isImageEvidence)
                                                        <a class="evidence-preview-link" href="{{ $evidenceUrl }}" target="_blank" rel="noreferrer">
                                                            <img class="evidence-thumbnail" src="{{ $evidenceUrl }}" alt="Bukti audit">
                                                        </a>
                                                    @endif
                                                    <a class="hasil-evidence-link" href="{{ $evidenceUrl }}" target="_blank" rel="noreferrer">Lihat bukti</a>
                                                @else
                                                    <span class="hasil-evidence-link">Bukti tidak tersedia</span>
                                                @endif
                                            @endif
                                        @endif
                                    </div>
                                @empty
                                    <p class="hasil-empty">Belum ada hasil audit. Tekan "Tambah hasil audit" untuk menambahkan.</p>
                                @endforelse
                                @if ($item->evidence_path && ! $item->hasils->contains('evidence_path', $item->evidence_path))
                                    @php
                                        $itemEvidenceUrl = $evidenceUrls['item-'.$item->id] ?? null;
                                        $itemEvidenceExt = strtolower(pathinfo($item->evidence_path, PATHINFO_EXTENSION));
                                        $itemEvidenceIsImage = in_array($itemEvidenceExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                                    @endphp
                                    @if ($itemEvidenceUrl)
                                        @if ($itemEvidenceIsImage)
                                            <a class="evidence-preview-link" href="{{ $itemEvidenceUrl }}" target="_blank" rel="noreferrer">
                                                <img class="evidence-thumbnail" src="{{ $itemEvidenceUrl }}" alt="Bukti audit">
                                            </a>
                                        @endif
                                        <a class="hasil-evidence-link" href="{{ $itemEvidenceUrl }}" target="_blank" rel="noreferrer">Lihat bukti</a>
                                    @else
                                        <span class="hasil-evidence-link">Bukti tidak tersedia</span>
                                    @endif
                                @endif
                            </div>

                            @if ($canEditItem)
                                <div class="hasil-add" data-hasil-add>
                                    <button class="hasil-add__trigger" type="button" data-open-hasil-add>+ Tambah Poin Hasil Audit</button>
                                    <div class="add-form">
                                        <form method="POST" action="{{ route('audit-items.hasil.store', $item) }}" enctype="multipart/form-data" class="hasil-form" data-async-evidence-form data-hasil-list>
                                            @csrf
                                            <input type="hidden" name="page" value="{{ $currentPage }}">
                                            <textarea class="note-box" name="content" rows="2" placeholder="Tulis hasil audit atau temuan baru..."></textarea>
                                            <div class="hasil-actions">
                                                <label class="hasil-file upload-control">Tambah bukti (opsional)
                                                    <input type="file" name="evidence[]" accept=".pdf,.jpg,.jpeg,.png" multiple>
                                                    <span>Pilih file</span>
                                                </label>
                                                <div class="hasil-add__actions">
                                                    <button class="save-btn" type="submit">Tambah</button>
                                                    <button class="hasil-add__cancel" type="button" data-cancel-hasil-add>Batal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($canEditItem && $canUpdateChecklist)
                    <form method="POST" action="{{ route('audit-items.update', $item) }}" class="item-status-form" data-async-submit>
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="page" value="{{ $currentPage }}">
                        <div class="status-form">
                            <label for="status-{{ $item->id }}">Status indikator:</label>
                            <span class="chip {{ $statusClass }}">{{ $statusLabel }}</span>
                            <select id="status-{{ $item->id }}" name="status">
                                <option value="compliant" @selected($item->status === 'compliant')>Memenuhi</option>
                                <option value="non_compliant" @selected($item->status === 'non_compliant')>Tidak memenuhi</option>
                                <option value="not_applicable" @selected($item->status === 'not_applicable')>NA</option>
                            </select>
                            <label for="note-{{ $item->id }}">Catatan temuan:</label>
                            <textarea class="note-box" id="note-{{ $item->id }}" name="note" rows="2" placeholder="Catatan temuan (opsional)">{{ old('note', $item->note) }}</textarea>
                            <button class="save-btn" type="submit">Simpan</button>
                        </div>
                    </form>
                @else
                    <div class="item-status-form">
                        <div class="status-form status-form--readonly">
                            <label>Status indikator:</label>
                            <span class="chip {{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>
                        @if ($item->note)
                            <p class="item-note"><strong>Catatan temuan:</strong> {{ $item->note }}</p>
                        @endif
                    </div>
                @endif
            </article>
        @empty
            <div class="empty">Belum ada prinsip verifikasi untuk audit ini.</div>
        @endforelse

        @if ($isIspoChecklist || $items->hasPages())
            <div class="pagination-row">
                @if ($currentPage <= 1)
                    <button type="button" class="btn btn--ghost btn--sm" disabled>Prinsip sebelumnya</button>
                @else
                    <a class="btn btn--ghost btn--sm" href="{{ route('audits.show', ['audit' => $audit, 'page' => $currentPage - 1, 'principle' => $filterMyPrinciples ? 'mine' : 'all']) }}">Prinsip sebelumnya</a>
                @endif

                @if ($isIspoChecklist)
                    <span>Prinsip {{ $currentPage }} dari {{ $principles->count() }}</span>
                @else
                    <span>Halaman {{ $currentPage }} dari {{ $items->lastPage() }} prinsip</span>
                @endif

                @if ($currentPage < ($isIspoChecklist ? $principles->count() : $items->lastPage()))
                    <a class="btn btn--ghost btn--sm" href="{{ route('audits.show', ['audit' => $audit, 'page' => $currentPage + 1, 'principle' => $filterMyPrinciples ? 'mine' : 'all']) }}">Prinsip berikutnya</a>
                @else
                    <button type="button" class="btn btn--ghost btn--sm" disabled>Prinsip berikutnya</button>
                @endif
            </div>
        @endif

        <div class="audit-completion">
            <div>
                <strong>{{ $verifiedItems === $totalItems && $totalItems > 0 ? 'Semua indikator sudah diisi' : 'Audit belum selesai' }}</strong>
                <span>{{ $verifiedItems }} dari {{ $totalItems }} indikator sudah memiliki status.</span>
                <span class="draft-note">Status audit: <b>{{ $audit->status === 'completed' ? 'Selesai' : 'Draft' }}</b> · data tersimpan otomatis setiap kali Anda menekan Simpan.</span>
            </div>
            <div class="completion-actions">
                @if ($canDownloadReport)
                    @if ($verifiedItems === $totalItems && $totalItems > 0)
                        <a class="btn btn--outline" href="{{ route('audits.pdf', $audit) }}" target="_blank" rel="noopener noreferrer">Preview PDF</a>
                        <a class="btn btn--primary" href="{{ route('audits.pdf', ['audit' => $audit, 'download' => 1]) }}">Unduh Laporan PDF</a>
                    @else
                        <span class="draft-note">Lengkapi semua indikator untuk mengunduh seluruh prinsip dalam 1 file.</span>
                    @endif
                @endif
                <form method="POST" action="{{ route('audits.complete', $audit) }}">
                    @csrf
                    <button class="btn btn--ghost" type="submit" @disabled($verifiedItems !== $totalItems || $totalItems === 0)>
                        {{ $audit->status === 'completed' ? 'Audit telah selesai' : 'Tandai audit selesai' }}
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
