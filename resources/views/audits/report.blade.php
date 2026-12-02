<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $audit->reportTitle() }} | {{ $audit->company->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ispo-report-body">
    @php
        $items = $audit->items->sortBy('sort_order')->values();
        $principleTitles = $audit->principleTitles();
        $criteriaMap = $audit->criteriaMap();
        $logoPath = public_path('images/logo-gis-kop.jpg');
        $logoContents = is_file($logoPath) ? file_get_contents($logoPath) : false;
        $logoDataUri = $logoContents !== false
            ? 'data:image/jpeg;base64,'.base64_encode($logoContents)
            : null;
        $statusLabels = [
            'compliant' => 'Memenuhi',
            'non_compliant' => 'Tidak Memenuhi',
            'not_applicable' => 'NA',
            'pending' => 'Belum diperiksa',
        ];
        $groups = $items->groupBy(fn ($item) => (int) $item->title)->filter(fn ($group) => $group->isNotEmpty());
        $leadAuditor = $audit->leadMember?->user;
        $auditDate = $audit->start_date && $audit->end_date
            ? $audit->start_date->locale('id')->translatedFormat('d F Y').' – '.$audit->end_date->locale('id')->translatedFormat('d F Y')
            : ($audit->due_date?->locale('id')->translatedFormat('d F Y') ?: '-');
        $principleAuditors = collect($audit->principleNumbers())->mapWithKeys(fn (int $number) => [
            $number => $audit->assignees
                ->filter(fn ($user) => (int) $user->pivot->principle_number === $number)
                ->pluck('name')
                ->unique()
                ->values(),
        ]);
    @endphp

    <main class="ispo-report">
        <div class="page-actions" style="margin-bottom: 1rem;">
            <a class="btn btn--outline" href="{{ route('audits.pdf', $audit) }}" target="_blank" rel="noopener noreferrer">Preview PDF</a>
            <a class="btn btn--primary" href="{{ route('audits.pdf', ['audit' => $audit, 'download' => 1]) }}">Unduh Laporan PDF</a>
        </div>
        @if ($logoDataUri)
            <header class="ispo-report-header ispo-report-header--letterhead">
                <div class="report-form-code">FrO. 8603/GIS-1.1</div>
                <img class="report-letterhead-image" src="{{ $logoDataUri }}" alt="Kop PT. Global Inspeksi Sertifikasi">
            </header>
        @else
            <header class="ispo-report-header ispo-report-header--fallback">
                <div class="gis-logo" aria-label="GIS">
                    <span>GIS</span>
                </div>
                <div class="gis-heading">
                    <h1>PT. GLOBAL INSPEKSI SERTIFIKASI</h1>
                    <p>Inspection &amp; Certification Body</p>
                </div>
                <div class="report-form-code">FrO. 8603/GIS-1.1</div>
            </header>
        @endif

        <section class="ispo-report-cover">
            <h2>{{ $audit->reportTitle() }}</h2>
            <h3>({{ strtoupper($audit->company->name ?: 'AUDITEE/NAMA KLIEN') }})</h3>

            <div class="report-facts">
                <div><span>Nama Perusahaan</span><b>:</b><strong>{{ $audit->company->name ?: '-' }}</strong></div>
                <div><span>Alamat Perusahaan</span><b>:</b><strong>{{ $audit->company->address ?: '-' }}</strong></div>
                @unless ($audit->isHilir())
                    <div><span>Luasan Lahan</span><b>:</b><strong>{{ $audit->company->land_area !== null ? number_format((float) $audit->company->land_area, 2, ',', '.') . ' Ha' : '-' }}</strong></div>
                @endunless
                <div><span>Auditor</span><b>:</b><div>
                        <div>Lead Auditor: {{ $leadAuditor?->name ?? $audit->auditor_name ?? '-' }}</div>
                        @if ($teamAuditorNames->isNotEmpty())
                            <div>Tim Auditor: {{ $teamAuditorNames->join(', ') }}</div>
                        @endif
                    </div>
                </div>
                <div><span>Tanggal Audit</span><b>:</b><strong>{{ $auditDate }}</strong></div>
            </div>

            <div class="report-introduction">
                <h4>I. HASIL PENILAIAN</h4>
                <h5>RINGKASAN PENILAIAN</h5>
                @if (filled($audit->summary_notes))
                    <p>{!! nl2br(e($audit->summary_notes)) !!}</p>
                @else
                    @foreach ($audit->defaultSummaryParagraphs() as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                @endif
            </div>
        </section>

        <section class="ispo-results">
            <h2>HASIL VERIFIKASI PENILAIAN</h2>

            <h3 class="report-principle">Auditor yang Ditugaskan per Prinsip</h3>
            <table class="summary-table">
                <thead>
                    <tr><th>Prinsip</th><th>Auditor</th></tr>
                </thead>
                <tbody>
                    @foreach ($audit->principleNumbers() as $principleNumber)
                        <tr>
                            <td>{{ $principleNumber }}. {{ $principleTitles[$principleNumber] ?? '' }}</td>
                            <td>{{ $principleAuditors[$principleNumber]->join(', ') ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @forelse ($groups as $number => $group)
                <h3 class="report-principle">{{ $number }}. {{ $principleTitles[$number] ?? '' }}</h3>

                @php $previousCriteria = null; @endphp

                @foreach ($group as $item)
                    @php
                        $parsedIndicator = \App\Models\Audit::parseIndicatorTitle($item->title);
                        $indicatorCode = $parsedIndicator['code'] ?? $loop->iteration;
                        $indicatorTitle = $parsedIndicator['title'];
                        $criteriaCode = $audit->criteriaCodeFor($item->title);
                        $criteriaInfo = $criteriaCode ? ($criteriaMap[$criteriaCode] ?? null) : null;
                        $verificationMethod = $audit->verificationMethodFor($item->title);
                    @endphp

                    @if ($criteriaInfo && $criteriaCode !== $previousCriteria)
                        <div class="report-criteria">{{ $criteriaCode }} {{ $criteriaInfo['title'] }}</div>
                        @if (! empty($criteriaInfo['description']))
                            <p class="report-criteria-desc">{{ $criteriaInfo['description'] }}</p>
                        @endif
                        @php $previousCriteria = $criteriaCode; @endphp
                    @endif

                    <article class="verification-record">
                        <div class="record-index">{{ $audit->isHilir() ? $indicatorCode.' Indikator' : $indicatorCode }}</div>
                        <div class="record-content">
                            <h3>{{ $indicatorTitle }}</h3>
                            <div class="record-row">
                                <div class="record-label">Parameter</div>
                                <div class="record-value">{!! nl2br(e($item->description ?: 'Tersedia dokumen dan bukti pendukung sesuai persyaratan.')) !!}</div>
                            </div>
                            @if ($verificationMethod !== null)
                                <div class="record-row">
                                    <div class="record-label">Metode Verifikasi</div>
                                    <div class="record-value">{{ $verificationMethod }}</div>
                                </div>
                            @endif
                            <div class="record-row">
                                <div class="record-label"><strong><u>Hasil Audit:</u></strong></div>
                                <div class="record-value">
                                    @forelse ($item->hasils as $hasil)
                                        <p>{{ $hasil->content ?: '(tanpa keterangan)' }}</p>
                                        @if ($hasil->evidence_path)
                                            @php
                                                $evidenceExt = strtolower(pathinfo($hasil->evidence_path, PATHINFO_EXTENSION));
                                                $imageEvidence = in_array($evidenceExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                                                $evidenceUrl = $evidenceUrls['hasil-'.$hasil->id] ?? null;
                                            @endphp
                                            @if ($evidenceUrl)
                                                @if ($imageEvidence)
                                                    <img class="hasil-evidence-image" src="{{ $evidenceUrl }}" alt="Bukti audit" style="display:block; max-width:220px; max-height:160px; margin-top:8px; border:1px solid #dfe5ee; border-radius:8px;" />
                                                @endif
                                                <a class="hasil-bukti" href="{{ $evidenceUrl }}" target="_blank" rel="noreferrer">Bukti: {{ basename($hasil->evidence_path) }}</a>
                                            @else
                                                <p>Bukti tidak tersedia: {{ basename($hasil->evidence_path) }}</p>
                                            @endif
                                        @endif
                                    @empty
                                        <p>-</p>
                                    @endforelse
                                    @if ($item->evidence_path && ! $item->hasils->contains('evidence_path', $item->evidence_path))
                                        @php
                                            $itemEvidenceExt = strtolower(pathinfo($item->evidence_path, PATHINFO_EXTENSION));
                                            $itemEvidenceIsImage = in_array($itemEvidenceExt, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                                            $itemEvidenceUrl = $evidenceUrls['item-'.$item->id] ?? null;
                                        @endphp
                                        @if ($itemEvidenceUrl)
                                            @if ($itemEvidenceIsImage)
                                                <img class="hasil-evidence-image" src="{{ $itemEvidenceUrl }}" alt="Bukti audit" style="display:block; max-width:220px; max-height:160px; margin-top:8px; border:1px solid #dfe5ee; border-radius:8px;" />
                                            @endif
                                            <a class="hasil-bukti" href="{{ $itemEvidenceUrl }}" target="_blank" rel="noreferrer">Bukti: {{ basename($item->evidence_path) }}</a>
                                        @else
                                            <p>Bukti tidak tersedia: {{ basename($item->evidence_path) }}</p>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="record-row">
                                <div class="record-label">Catatan Evaluasi</div>
                                <div class="record-value">{{ $item->note ?: '-' }}</div>
                            </div>
                            <div class="record-row audit-result status-{{ $item->status }}">
                                <div class="record-label"><strong><u>Status :</u></strong></div>
                                <div class="record-value"><strong>: {{ $statusLabels[$item->status] ?? 'Belum diperiksa' }}</strong></div>
                            </div>
                        </div>
                    </article>
                @endforeach
            @empty
                <div class="report-empty">Belum ada indikator verifikasi untuk audit ini.</div>
            @endforelse
        </section>

        <section class="ispo-results">
            <h2>RINGKASAN KETIDAKSESUAIAN / TEMUAN</h2>
            @if ($audit->findings->isEmpty() && $items->where('status', 'non_compliant')->isEmpty())
                <p>Tidak ada temuan ketidaksesuaian yang dicatat.</p>
            @else
                @foreach ($audit->findings as $finding)
                    <article class="verification-record">
                        <h3>{{ $finding->note }}</h3>
                        @if ($finding->recommendation)
                            <p>{{ $finding->recommendation }}</p>
                        @endif
                    </article>
                @endforeach
                @foreach ($items->where('status', 'non_compliant') as $item)
                    <article class="verification-record">
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->note ?: 'Belum ada catatan tindak lanjut.' }}</p>
                    </article>
                @endforeach
            @endif
        </section>

    </main>
</body>
</html>
