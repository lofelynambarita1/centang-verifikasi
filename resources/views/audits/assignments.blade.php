@extends('layouts.app')

@section('title', 'Penugasan auditor | Verifikasi Audit ISPO')
@section('eyebrow', 'PENGELOLAAN AUDIT')
@section('heading', 'Penugasan auditor')

@section('actions')
    <div class="app-topbar__actions">
        @if (auth()->user()?->isAdmin())
            <a class="btn btn--primary" href="{{ route('audits.create') }}">+ Buat Proyek Audit Baru</a>
        @endif
    </div>
@endsection

@section('content')
    <div class="assignment-page">
        <form class="assignment-search-bar" data-assignment-search-form>
            <label class="sr-only" for="assignment-search">Cari proyek audit</label>
            <span class="dashboard-live-search__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            </span>
            <input id="assignment-search" type="search" placeholder="Cari nama perusahaan, judul audit, atau auditor..." autocomplete="off" data-assignment-search>
            <button class="dashboard-live-search__clear" type="button" aria-label="Hapus pencarian" data-assignment-clear hidden>×</button>
            <select aria-label="Filter status audit" data-assignment-status>
                <option value="all">Semua Status</option>
                <option value="pending">Belum Mulai</option>
                <option value="in_progress">Berjalan</option>
                <option value="completed">Selesai</option>
            </select>
        </form>
        <section class="assignment-list" aria-label="Daftar proyek audit">
            @forelse ($audits as $audit)
                @php
                    $totalItems = $audit->items->count();
                    $verifiedItems = $audit->items->whereIn('status', ['compliant', 'non_compliant', 'not_applicable'])->count();
                    $progress = $totalItems ? round($verifiedItems / $totalItems * 100) : 0;
                    $teamAuditorNames = $audit->teamAuditors()
                        ->reject(fn ($user) => $user->id === $audit->leadMember?->user_id)
                        ->pluck('name')
                        ->implode(', ');
                    $membersByFirstSubmission = $audit->members
                        ->filter(fn ($member) => $member->first_submitted_at !== null)
                        ->sortBy(fn ($member) => $member->first_submitted_at->getTimestamp());
                    $membersWithoutSubmission = $audit->members
                        ->filter(fn ($member) => $member->first_submitted_at === null);
                    $auditStatus = $audit->status === 'completed'
                        ? 'Selesai'
                        : ($audit->status === 'in_progress' ? 'Sedang diverifikasi' : 'Belum mulai');
                    $statusClass = $audit->status === 'completed'
                        ? 'assignment-status--complete'
                        : ($audit->status === 'in_progress' ? 'assignment-status--active' : 'assignment-status--pending');
                @endphp

                <article class="assignment-card" aria-labelledby="audit-{{ $audit->id }}-title" data-assignment-card data-status="{{ $audit->status }}" data-search="{{ strtolower($audit->company->name.' '.($audit->title ?: 'Audit Verifikasi ISPO').' '.($audit->leadMember?->user?->name ?: '').' '.$teamAuditorNames) }}">
                    <header class="assignment-card__header">
                        <div class="assignment-card__identity">
                            <span class="assignment-card__eyebrow">Perusahaan</span>
                            <h2 id="audit-{{ $audit->id }}-title">{{ $audit->company->name }}</h2>
                            <p>{{ $audit->title ?: 'Audit Verifikasi ISPO' }}</p>
                        </div>
                        <span class="assignment-status {{ $statusClass }}">{{ $auditStatus }}</span>
                    </header>

                    <dl class="assignment-card__details">
                        <div class="assignment-card__detail">
                            <dt>Periode audit</dt>
                            <dd>
                                @if ($audit->start_date || $audit->end_date)
                                    {{ $audit->start_date?->translatedFormat('d M Y') ?: 'Belum ditentukan' }}
                                    – {{ $audit->end_date?->translatedFormat('d M Y') ?: 'Belum ditentukan' }}
                                @else
                                    Belum ditentukan
                                @endif
                            </dd>
                        </div>
                        <div class="assignment-card__detail">
                            <dt>Deadline proyek</dt>
                            <dd>{{ $audit->due_date?->translatedFormat('d M Y') ?: 'Belum ditetapkan' }}</dd>
                        </div>
                        <div class="assignment-card__detail">
                            <dt>Lead auditor</dt>
                            <dd>{{ $audit->leadMember?->user?->name ?: 'Belum ditugaskan' }}</dd>
                            <span class="assignment-card__meta">Tim: {{ $teamAuditorNames ?: 'Belum ditentukan' }}</span>
                            @if (auth()->user()->isAdmin() && $audit->members->isNotEmpty())
                                <details class="audit-team-details">
                                    <summary>Detail Tim &amp; Deadline</summary>
                                    <div class="audit-member-timeline" aria-label="Timeline pengerjaan auditor">
                                        @foreach ($membersByFirstSubmission as $member)
                                            <div class="audit-member-timeline__item">
                                                <strong>{{ $member->user?->name ?? 'Auditor' }}</strong>
                                                @if ($member->isLate($audit->status))
                                                    <span class="late-badge">Terlambat</span>
                                                @endif
                                                <div>Deadline proyek: {{ $audit->due_date?->translatedFormat('d M Y') ?: 'Belum ditetapkan' }}</div>
                                                <div>Pengiriman pertama: {{ $member->first_submitted_at?->format('d M Y H:i') ?? '-' }}</div>
                                                <div>Aktivitas terakhir: {{ $member->last_submitted_at?->format('d M Y H:i') ?? '-' }}</div>
                                            </div>
                                        @endforeach
                                        @foreach ($membersWithoutSubmission as $member)
                                            <div class="audit-member-timeline__item">
                                                <strong>{{ $member->user?->name ?? 'Auditor' }}</strong>
                                                @if ($member->isLate($audit->status))
                                                    <span class="late-badge">Terlambat</span>
                                                @endif
                                                <div>Deadline proyek: {{ $audit->due_date?->translatedFormat('d M Y') ?: 'Belum ditetapkan' }}</div>
                                                <div>Pengiriman pertama: Belum ada</div>
                                                <div>Aktivitas terakhir: {{ $member->last_submitted_at?->format('d M Y H:i') ?? '-' }}</div>
                                                @if ($member->last_submitted_at === null)
                                                    <div>Belum ada aktivitas pengerjaan</div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            @endif
                            @if ($audit->assignees->isNotEmpty())
                                <details class="audit-team-details">
                                    <summary>Pembagian Prinsip</summary>
                                    <div class="audit-member-timeline" aria-label="Pembagian prinsip auditor">
                                        @foreach ($audit->assignees->groupBy(fn ($assignee) => (int) $assignee->pivot->principle_number) as $principleNumber => $principleAssignees)
                                            <div class="audit-member-timeline__item">
                                                <strong>Prinsip {{ $principleNumber }}</strong>
                                                <div>PIC: {{ $principleAssignees->pluck('name')->join(', ') }}</div>
                                                <div>Deadline proyek: {{ $audit->due_date?->translatedFormat('d M Y') ?: 'Belum ditetapkan' }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            @endif
                        </div>
                        <div class="assignment-card__detail assignment-card__detail--progress">
                            <dt>Progres indikator</dt>
                            <dd class="assignment-progress">
                                <span
                                    class="assignment-progress__track"
                                    role="progressbar"
                                    aria-label="Progres indikator audit"
                                    aria-valuenow="{{ $progress }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    aria-valuetext="{{ $verifiedItems }} dari {{ $totalItems }} indikator selesai"
                                >
                                    <span class="assignment-progress__bar" style="width: {{ $progress }}%"></span>
                                </span>
                                <strong>{{ $progress }}%</strong>
                            </dd>
                            <span class="assignment-card__meta">
                                <strong>{{ $verifiedItems }}</strong> / {{ $totalItems }} Indikator Selesai
                            </span>
                        </div>
                    </dl>

                    <footer class="assignment-card__actions">
                        @if (auth()->user()?->canManageAssignments($audit))
                            <a class="btn btn--primary btn--sm" href="{{ route('audits.assignments.edit', $audit) }}">Atur Tim/Penugasan</a>
                        @endif
                        <div class="assignment-card__secondary-actions">
                            <a class="btn btn--ghost btn--sm" href="{{ route('audits.show', $audit) }}">Buka Checklist</a>
                            <a class="btn btn--ghost btn--sm" href="{{ route('audits.pdf', $audit) }}" target="_blank" rel="noopener noreferrer">Laporan</a>
                            @if (auth()->user()?->isAdmin())
                                <button class="btn btn--danger btn--sm" type="button" data-open-delete-modal data-delete-url="{{ route('audits.destroy', $audit) }}" data-project-title="{{ $audit->title }}">Hapus proyek</button>
                            @endif
                        </div>
                    </footer>
                </article>
            @empty
                <div class="assignment-empty">
                    <span class="assignment-empty__icon" aria-hidden="true">✓</span>
                    <strong>Belum ada audit ISPO</strong>
                    @if (auth()->user()?->isAdmin())
                        <a class="btn btn--primary" href="{{ route('audits.create') }}">+ Buat Proyek Audit Baru</a>
                    @else
                        <a class="btn btn--primary" href="{{ route('companies.index') }}">Lihat perusahaan</a>
                    @endif
                </div>
            @endforelse
            @if ($audits->isNotEmpty())
                <div class="assignment-empty assignment-filter-empty" data-assignment-empty hidden>
                    <strong>Proyek audit tidak ditemukan</strong>
                    <span>Coba ubah kata kunci atau filter status.</span>
                </div>
            @endif
        </section>
    </div>

    @if (auth()->user()?->isAdmin())
        <div class="project-delete-modal" data-delete-modal hidden>
            <div class="project-delete-modal__backdrop" data-close-delete-modal></div>
            <section class="project-delete-modal__card" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
                <div class="project-delete-modal__header">
                    <div>
                        <span class="project-delete-modal__eyebrow">Konfirmasi penghapusan</span>
                        <h2 id="delete-modal-title">Hapus proyek audit?</h2>
                    </div>
                    <button class="project-delete-modal__close" type="button" aria-label="Tutup" data-close-delete-modal>×</button>
                </div>
                <p class="project-delete-modal__warning">Tindakan ini akan menghapus seluruh data checklist dan bukti audit secara permanen. Ketik ulang judul proyek di bawah untuk mengonfirmasi:</p>
                <div class="project-delete-modal__title" data-delete-title></div>
                <form method="POST" data-delete-form>
                    @csrf
                    @method('DELETE')
                    <input name="title_confirmation" type="text" required autocomplete="off" placeholder="Ketik judul proyek di atas" data-delete-input>
                    <div class="project-delete-modal__actions">
                        <button class="btn btn--ghost" type="button" data-close-delete-modal>Batal</button>
                        <button class="btn btn--danger" type="submit" disabled data-delete-submit>Konfirmasi hapus</button>
                    </div>
                </form>
            </section>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.querySelector('[data-assignment-search]');
        const clear = document.querySelector('[data-assignment-clear]');
        const status = document.querySelector('[data-assignment-status]');
        const cards = Array.from(document.querySelectorAll('[data-assignment-card]'));
        const empty = document.querySelector('[data-assignment-empty]');
        if (!input || !clear || !status || !empty) return;

        let timer;
        const filter = function () {
            const keyword = input.value.trim().toLowerCase();
            const selectedStatus = status.value;
            let visible = 0;
            cards.forEach(function (card) {
                const matchesKeyword = !keyword || card.dataset.search.includes(keyword);
                const matchesStatus = selectedStatus === 'all' || card.dataset.status === selectedStatus;
                card.hidden = !(matchesKeyword && matchesStatus);
                if (!card.hidden) visible++;
            });
            clear.hidden = keyword === '';
            empty.hidden = visible > 0;
        };
        input.addEventListener('input', function () {
            window.clearTimeout(timer);
            timer = window.setTimeout(filter, 300);
        });
        status.addEventListener('change', filter);
        clear.addEventListener('click', function () {
            input.value = '';
            status.value = 'all';
            filter();
            input.focus();
        });
    });

    const deleteModal = document.querySelector('[data-delete-modal]');
    if (deleteModal) {
        const deleteForm = deleteModal.querySelector('[data-delete-form]');
        const deleteTitle = deleteModal.querySelector('[data-delete-title]');
        const deleteInput = deleteModal.querySelector('[data-delete-input]');
        const deleteSubmit = deleteModal.querySelector('[data-delete-submit]');

        const closeDeleteModal = function () {
            deleteModal.hidden = true;
            deleteInput.value = '';
            deleteSubmit.disabled = true;
            document.body.classList.remove('modal-open');
        };

        document.querySelectorAll('[data-open-delete-modal]').forEach(function (button) {
            button.addEventListener('click', function () {
                const title = button.dataset.projectTitle || '';
                deleteForm.action = button.dataset.deleteUrl;
                deleteTitle.textContent = title;
                deleteInput.value = '';
                deleteSubmit.disabled = true;
                deleteModal.hidden = false;
                document.body.classList.add('modal-open');
                window.setTimeout(function () { deleteInput.focus(); }, 50);
            });
        });

        deleteInput.addEventListener('input', function () {
            deleteSubmit.disabled = deleteInput.value !== deleteTitle.textContent;
        });
        deleteModal.querySelectorAll('[data-close-delete-modal]').forEach(function (button) {
            button.addEventListener('click', closeDeleteModal);
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !deleteModal.hidden) closeDeleteModal();
        });
    }
</script>
@endpush
