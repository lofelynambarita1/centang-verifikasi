<?php

namespace App\Http\Controllers;

use App\Enums\ProjectRole;
use App\Http\Requests\AssignAuditPrinciplesRequest;
use App\Http\Requests\StoreAuditRequest;
use App\Http\Requests\UpdateAuditItemRequest;
use App\Models\Audit;
use App\Models\AuditHasil;
use App\Models\AuditHasilEvidence;
use App\Models\AuditItem;
use App\Models\AuditProjectMember;
use App\Models\Company;
use App\Models\User;
use App\Notifications\AuditSystemNotification;
use App\Support\AuditProgressSummary;
use App\Support\BioenergiChecklist;
use App\Support\HilirChecklist;
use App\Support\HuluPekebunChecklist;
use App\Support\IspoChecklist;
use App\Support\NotificationDispatcher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class AuditController extends Controller
{
    public function create(): View
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $companies = Company::orderBy('name')->get();
        $auditors = User::query()
            ->where('role', 'auditor')
            ->whereNull('requested_role')
            ->orderBy('name')
            ->get();
        $selectedCompanyId = request()->integer('company_id') ?: null;

        return view('audits.create', compact('companies', 'auditors', 'selectedCompanyId'));
    }

    public function store(StoreAuditRequest $request, NotificationDispatcher $notifications): RedirectResponse
    {
        $validated = $request->validated();
        $company = Company::findOrFail($validated['company_id']);
        $leadAuditor = User::findOrFail($validated['lead_auditor_id']);

        $audit = DB::transaction(function () use ($validated, $company, $leadAuditor): Audit {
            $title = ! empty($validated['title'])
                ? $validated['title']
                : "Audit Verifikasi ISPO {$company->name}";

            $scope = $validated['scope_category'] === 'hulu'
                ? $validated['scope_detail']
                : $validated['scope_category'];
            $ruangLingkup = $validated['scope_category'] === 'hulu'
                && $validated['scope_detail'] === 'hulu_integrasi'
                ? 'hulu_pekebun'
                : $validated['scope_category'];

            $audit = Audit::create([
                'company_id' => $company->id,
                'title' => $title,
                'status' => 'pending',
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'due_date' => $validated['end_date'],
                'scope' => $scope,
                'ruang_lingkup' => $ruangLingkup,
                'auditor_name' => $leadAuditor->name,
                'terbit_sertifikat' => (bool) ($validated['terbit_sertifikat'] ?? false),
            ]);

            // Integrasi tetap kategori Hulu, tetapi memakai checklist Pekebun lima prinsip.
            $checklistItems = match ($audit->ruang_lingkup) {
                'hilir' => HilirChecklist::items(),
                'bioenergi' => BioenergiChecklist::items(),
                'hulu_pekebun' => HuluPekebunChecklist::items(),
                default => IspoChecklist::items(),
            };
            $items = collect($checklistItems)
                ->map(fn (array $item, int $pos): array => $item + [
                    'sort_order' => $pos,
                    'status' => 'pending',
                ])
                ->values()
                ->all();

            $audit->items()->createMany($items);

            // Daftarkan Lead Auditor langsung ke tabel AuditProjectMember dengan project_role = 'lead_audit'
            AuditProjectMember::create([
                'audit_id' => $audit->id,
                'user_id' => $leadAuditor->id,
                'project_role' => ProjectRole::LeadAudit->value,
                'added_by' => auth()->id(),
            ]);

            return $audit;
        });

        $notifications->send(collect([$leadAuditor])->filter(fn (User $user): bool => $user->id !== $request->user()->id), new AuditSystemNotification(
            'audit_created',
            'Audit baru dibuat',
            "{$request->user()->name} membuat proyek audit {$audit->title} untuk {$company->name}.",
            route('audits.show', $audit, false),
            sendMail: false,
        ));

        return redirect()->route('audits.assignments.edit', $audit)
            ->with('success', "Proyek audit untuk {$company->name} berhasil dibuat. Silakan atur penugasan prinsip untuk tim auditor.");
    }

    public function destroy(Request $request, Audit $audit): RedirectResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $request->validate([
            'title_confirmation' => ['required', 'string', Rule::in([$audit->title])],
        ], [
            'title_confirmation.in' => 'Judul proyek tidak cocok. Penghapusan dibatalkan.',
        ]);

        $paths = collect([$audit->file_sertifikat])
            ->merge($audit->certificationProcess()->pluck('summary_document_path'))
            ->merge($audit->certificationProcess()->pluck('audit_correction_document_path'))
            ->merge($audit->certificationProcess()->pluck('certificate_document_path'))
            ->filter()
            ->values()
            ->all();

        $audit->items()->with(['hasils.evidences'])->get()->each(function (AuditItem $item) use (&$paths): void {
            if ($item->evidence_path) {
                $paths[] = $item->evidence_path;
            }

            foreach ($item->hasils as $hasil) {
                if ($hasil->evidence_path) {
                    $paths[] = $hasil->evidence_path;
                }

                foreach ($hasil->evidences as $evidence) {
                    $paths[] = $evidence->path;
                }
            }
        });

        DB::transaction(fn (): ?bool => $audit->delete());
        Storage::disk('local')->delete(array_values(array_unique($paths)));

        return redirect()->route('audits.assignments.index')
            ->with('success', 'Proyek audit berhasil dihapus.');
    }

    public function assignmentsIndex(): View
    {
        abort_unless(auth()->user()?->canManageAssignments(), 403);

        $audits = Audit::visibleTo(auth()->user())
            ->with([
                'company:id,name',
                'items:id,audit_id,title,status',
                'leadMember.user:id,name,email',
                'members.user:id,name,role,requested_role',
                'assignees:id,name',
            ])
            ->latest()
            ->get()
            ->filter(fn (Audit $audit): bool => $audit->items->contains(
                fn (AuditItem $item): bool => Audit::matchesIndicatorCode($item->title),
            ))
            ->values();

        return view('audits.assignments', ['audits' => $audits]);
    }

    public function assignmentsEdit(Audit $audit): View
    {
        abort_unless(auth()->user()?->canManageAssignments($audit), 403);

        $audit->load([
            'company:id,name',
            'assignees',
            'items:id,audit_id,title',
            'leadMember.user:id,name,email,role',
            'members.user:id,name,email,role',
        ]);
        abort_unless($audit->items->contains(
            fn (AuditItem $item): bool => Audit::matchesIndicatorCode($item->title),
        ), 404);

        $availableAuditors = User::query()
            ->whereNull('requested_role')
            ->where('role', '!=', 'admin')
            ->orderBy('name')
            ->get();

        $teamAuditors = $audit->teamAuditors();

        return view('audits.assignment-edit', [
            'audit' => $audit,
            'availableAuditors' => $availableAuditors,
            'teamAuditors' => $teamAuditors,
            'projectAuditors' => $teamAuditors,
            'users' => $teamAuditors,
        ]);
    }

    public function show(Audit $audit): View
    {
        $audit->load(['company', 'findings', 'assignees', 'leadMember.user', 'members.user']);
        $teamAuditorNames = $audit->members
            ->reject(fn (AuditProjectMember $member): bool => $member->isLead())
            ->map(fn (AuditProjectMember $member): ?string => $member->user?->name)
            ->filter()
            ->values();
        $user = auth()->user();
        abort_unless($user !== null && $audit->userCanAccessReport($user), 403);
        $hasDirectProjectAccess = $user->isAdmin() || $audit->userIsMember($user) || $audit->assignees()->whereKey($user->getKey())->exists();
        $isReadOnly = $audit->status === 'completed' || ! $hasDirectProjectAccess;
        $canEditAllItems = ! $isReadOnly && ($user->isAdmin() || $audit->userIsLead($user));
        $editablePrinciples = $canEditAllItems || $user === null
            ? collect()
            : $audit->assignees()
                ->whereKey($user->getKey())
                ->pluck('principle_number')
                ->map(fn ($number): int => (int) $number)
                ->unique()
                ->values();
        $assigneesByPrinciple = $audit->assignees
            ->groupBy(fn (User $assignee): int => (int) $assignee->pivot->principle_number)
            ->map(fn ($assignees) => $assignees->pluck('name')->join(', '));
        $canViewAllProgress = $user !== null
            && ($isReadOnly || $user->isAdmin() || $user->isLeadAuditor($audit));
        $canDownloadReport = $user !== null && $audit->userCanAccessReport($user);
        $allItems = $audit->items()->with('hasils')->get();
        $evidenceUrls = $this->evidenceUrls($allItems);
        $isIspoChecklist = $allItems->contains(fn (AuditItem $item): bool => Audit::matchesIndicatorCode($item->title));
        $assignedPrinciples = $user === null
            ? []
            : $audit->assignees
                ->filter(fn (User $assignee): bool => $assignee->is($user))
                ->map(fn (User $assignee): int => (int) $assignee->pivot->principle_number)
                ->filter(fn (int $number): bool => $number > 0)
                ->unique()
                ->values()
                ->all();
        $principleFilter = request()->query('principle');
        $filterMyPrinciples = $isIspoChecklist && $assignedPrinciples !== [] && $principleFilter !== 'all';
        $progressItems = $canViewAllProgress
            ? $allItems
            : $allItems
                ->filter(fn (AuditItem $item): bool => in_array($item->principleNumber(), $assignedPrinciples, true))
                ->values();
        $visiblePrinciples = $isIspoChecklist
            ? ($filterMyPrinciples ? $assignedPrinciples : $audit->principleNumbers())
            : [];
        $progressSummary = AuditProgressSummary::forItems($progressItems);
        $previousAudits = $audit->company->audits()
            ->where('audits.id', '!=', $audit->getKey())
            ->where('status', 'completed')
            ->with(['items.hasils'])
            ->latest('start_date')
            ->latest('id')
            ->get();
        $previousAuditItems = $previousAudits
            ->flatMap(fn (Audit $previousAudit) => $previousAudit->items->mapWithKeys(fn (AuditItem $previousItem): array => [
                $previousItem->title => [
                    'audit' => $previousAudit,
                    'item' => $previousItem,
                ],
            ]));

        if ($isIspoChecklist) {
            $principleNumbers = $filterMyPrinciples ? $assignedPrinciples : $audit->principleNumbers();
            $principleNumbers = array_values($principleNumbers);
            $principles = collect($principleNumbers)->mapWithKeys(function (int $number) use ($allItems): array {
                return [$number => $allItems->filter(fn (AuditItem $item): bool => (int) $item->title === $number)->values()];
            });
            $currentPage = max(1, min(request()->integer('page', 1), count($principleNumbers)));
            $currentPrinciple = $principleNumbers[$currentPage - 1] ?? null;
            $items = $currentPrinciple !== null ? $principles->get($currentPrinciple, collect()) : collect();
        } else {
            $principles = collect();
            $currentPage = request()->integer('page', 1);
            $currentPrinciple = null;
            $items = $audit->items()->paginate(10)->withQueryString();
        }

        return view('audits.show', [
            'audit' => $audit,
            'items' => $items,
            'allItems' => $allItems,
            'evidenceUrls' => $evidenceUrls,
            'principles' => $principles,
            'isIspoChecklist' => $isIspoChecklist,
            'currentPage' => $currentPage,
            'currentPrinciple' => $currentPrinciple,
            'canDownloadReport' => $canDownloadReport,
            'teamAuditorNames' => $teamAuditorNames,
            'canEditAllItems' => $canEditAllItems,
            'editablePrinciples' => $editablePrinciples,
            'assigneesByPrinciple' => $assigneesByPrinciple,
            'canViewAllProgress' => $canViewAllProgress,
            'progressSummary' => $progressSummary,
            'isReadOnly' => $isReadOnly,
            'previousAudits' => $previousAudits,
            'previousAuditItems' => $previousAuditItems,
            'principleProgress' => AuditProgressSummary::byPrinciple($allItems, $visiblePrinciples),
            'assignedPrinciples' => $assignedPrinciples,
            'filterMyPrinciples' => $filterMyPrinciples,
        ]);
    }

    public function updateSummary(Request $request, Audit $audit): RedirectResponse
    {
        Gate::authorize('update-audit-summary', $audit);

        $validated = $request->validate([
            'summary_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $audit->update(['summary_notes' => $validated['summary_notes'] ?? null]);
        $this->recordAuditActivity($audit, $request->user());

        return redirect()->route('audits.show', $audit)
            ->with('success', 'Ringkasan penilaian berhasil disimpan.');
    }

    public function assignPrinciples(
        AssignAuditPrinciplesRequest $request,
        Audit $audit,
        NotificationDispatcher $notifications,
    ): RedirectResponse {
        abort_unless($request->user()?->canManageAssignments($audit), 403);

        $audit->loadMissing('company');
        $validated = $request->validated();
        if (array_key_exists('terbit_sertifikat', $validated)) {
            $audit->update(['terbit_sertifikat' => (bool) $validated['terbit_sertifikat']]);
        }
        $previousLeadId = (int) ($audit->leadMember?->user_id ?? 0);
        $previousMemberIds = AuditProjectMember::query()
            ->where('audit_id', $audit->id)
            ->orderBy('user_id')
            ->pluck('user_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        $previousAssignments = $audit->assignees()->get()
            ->map(fn (User $user): string => $user->id.':'.$user->pivot->principle_number)
            ->sort()
            ->values()
            ->all();

        // 1. Tentukan Lead Auditor proyek
        $leadAuditorId = null;
        if (array_key_exists('lead_auditor_id', $validated)) {
            $leadAuditorId = ! empty($validated['lead_auditor_id']) ? (int) $validated['lead_auditor_id'] : null;
        } elseif ($audit->leadMember) {
            $leadAuditorId = (int) $audit->leadMember->user_id;
        }

        // 2. Periksa anggota tim proyek yang dipilih
        $teamMemberIds = collect($validated['team_members'] ?? [])
            ->map(fn ($id): int => (int) $id)
            ->reject(fn (int $id): bool => $id === $leadAuditorId)
            ->unique()
            ->values()
            ->all();

        $allowedMemberIds = array_values(array_unique(array_filter(array_merge(
            $leadAuditorId ? [$leadAuditorId] : [],
            $teamMemberIds,
        ))));

        if ($leadAuditorId) {
            AuditProjectMember::where('audit_id', $audit->id)
                ->whereIn('project_role', [ProjectRole::LeadAudit->value, ProjectRole::LeadAuditor->value])
                ->where('user_id', '!=', $leadAuditorId)
                ->delete();

            AuditProjectMember::updateOrCreate(
                ['audit_id' => $audit->id, 'user_id' => $leadAuditorId],
                $this->projectMemberAttributes($request, ProjectRole::LeadAudit)
            );
        } else {
            AuditProjectMember::where('audit_id', $audit->id)
                ->whereIn('project_role', [ProjectRole::LeadAudit->value, ProjectRole::LeadAuditor->value])
                ->delete();
        }

        foreach ($teamMemberIds as $memberId) {
            AuditProjectMember::updateOrCreate(
                ['audit_id' => $audit->id, 'user_id' => $memberId],
                $this->projectMemberAttributes($request, ProjectRole::Auditor)
            );
        }

        AuditProjectMember::where('audit_id', $audit->id)
            ->whereNotIn('user_id', $allowedMemberIds)
            ->delete();
        $audit->assignees()->whereNotIn('users.id', $allowedMemberIds)->detach();

        // Ambil daftar anggota tim proyek yang sah
        $currentProjectMemberIds = AuditProjectMember::where('audit_id', $audit->id)
            ->pluck('user_id')
            ->all();

        // 3. Kelola penugasan prinsip audit
        $assignments = collect($validated['assignments'] ?? [])
            ->filter(fn (array $assignment): bool => ! empty($assignment['user_id']))
            ->filter(fn (array $assignment): bool => in_array((int) $assignment['user_id'], $currentProjectMemberIds, true))
            ->map(fn (array $assignment): array => [
                'user_id' => (int) $assignment['user_id'],
                'principle_number' => (int) $assignment['principle'],
            ])
            ->values()
            ->all();

        $audit->assignees()->detach();
        foreach ($assignments as $assignment) {
            $audit->assignees()->attach($assignment['user_id'], [
                'principle_number' => $assignment['principle_number'],
            ]);
        }

        $currentMemberIds = AuditProjectMember::query()
            ->where('audit_id', $audit->id)
            ->orderBy('user_id')
            ->pluck('user_id')
            ->map(fn ($id): int => (int) $id)
            ->all();
        $currentAssignments = $audit->assignees()->get()
            ->map(fn (User $user): string => $user->id.':'.$user->pivot->principle_number)
            ->sort()
            ->values()
            ->all();

        if (
            $previousLeadId !== ($leadAuditorId ?? 0)
            || $previousMemberIds !== $currentMemberIds
            || $previousAssignments !== $currentAssignments
        ) {
            $notifications->send($this->teamRecipients($audit, $request->user()), new AuditSystemNotification(
                'principle_assignment',
                'Penugasan tim audit diperbarui',
                "{$request->user()->name} memperbarui Lead Auditor, anggota tim, atau penanggung jawab prinsip untuk audit {$audit->company->name}.",
                route('audits.show', $audit, false),
                sendMail: false,
            ));
        }

        return redirect()->route('audits.assignments.index')
            ->with('success', 'Penugasan tim audit berhasil diperbarui.');
    }

    public function updateItem(
        UpdateAuditItemRequest $request,
        AuditItem $auditItem,
        NotificationDispatcher $notifications,
    ): mixed {
        abort_unless($request->user()?->canUpdateChecklist($auditItem), 403);

        $previousStatus = $auditItem->status;
        $previousNote = $auditItem->note;
        $validated = $request->validated();
        $auditItem->update($validated);
        $audit = $auditItem->audit()->with('company')->firstOrFail();
        $audit->update(['status' => 'in_progress']);
        $this->recordAuditActivity($audit, $request->user());

        if ($auditItem->wasChanged(['status', 'note'])) {
            $isNewFinding = $validated['status'] === 'non_compliant' && $previousStatus !== 'non_compliant';
            $statusLabels = [
                'compliant' => 'Memenuhi',
                'non_compliant' => 'Tidak Memenuhi',
                'not_applicable' => 'Tidak berlaku (NA)',
            ];
            $details = $isNewFinding
                ? 'menandai sebagai Tidak Memenuhi'
                : 'memperbarui hasil review menjadi '.($statusLabels[$auditItem->status] ?? $auditItem->status);

            if ($previousNote !== $auditItem->note && filled($auditItem->note)) {
                $details .= ' dan memperbarui catatan';
            }

            if ($isNewFinding) {
                $notifications->send($this->findingRecipients($audit, $request->user()), new AuditSystemNotification(
                    'audit_finding',
                    'Temuan audit baru',
                    "{$request->user()->name} {$details} untuk indikator {$auditItem->title} di {$audit->company->name}.",
                    route('audits.show', $audit, false),
                    sendMail: false,
                ));
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Hasil verifikasi tersimpan.']);
        }

        return redirect()->route('audits.show', [
            'audit' => $auditItem->audit_id,
            'page' => $request->integer('page', 1),
        ])->with('success', 'Hasil verifikasi tersimpan.');
    }

    public function storeEvidence(
        Request $request,
        AuditItem $auditItem,
    ): mixed {
        abort_unless($request->user()?->canWorkOn($auditItem), 403);

        $request->validate(['evidence' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240']]);
        $auditItem->update(['evidence_path' => $request->file('evidence')->store('audit-evidence', 'local')]);
        $audit = $auditItem->audit()->with('company')->firstOrFail();
        $this->recordAuditActivity($audit, $request->user());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Bukti pendukung berhasil diunggah.',
                'evidence_url' => route('audit-items.evidence.show', $auditItem),
            ]);
        }

        return back()->with('success', 'Bukti pendukung berhasil diunggah.');
    }

    public function showItemEvidence(AuditItem $auditItem): BinaryFileResponse
    {
        abort_unless(auth()->user()?->isAdmin() || $auditItem->audit?->userCanAccessReport(auth()->user()), 403);

        return $this->serveEvidence($auditItem->audit, $auditItem->evidence_path);
    }

    public function showHasilEvidence(Request $request, AuditHasil $auditHasil): BinaryFileResponse
    {
        abort_unless(auth()->user()?->isAdmin() || $auditHasil->auditItem->audit?->userCanAccessReport(auth()->user()), 403);

        if ($request->filled('file')) {
            $evidence = $auditHasil->evidences()->findOrFail($request->integer('file'));

            return $this->serveEvidence($auditHasil->auditItem->audit, $evidence->path);
        }

        return $this->serveEvidence($auditHasil->auditItem->audit, $auditHasil->evidence_path);
    }

    public function destroyHasilEvidence(Request $request, AuditHasilEvidence $auditHasilEvidence): mixed
    {
        abort_unless($request->user()?->canWorkOn($auditHasilEvidence->hasil->auditItem), 403);
        $disk = $this->evidenceDisk($auditHasilEvidence->path);
        if ($disk !== null) {
            Storage::disk($disk)->delete($auditHasilEvidence->path);
        }
        $auditHasilEvidence->delete();

        return $request->expectsJson()
            ? response()->json(['message' => 'Bukti berhasil dihapus.'])
            : back()->with('success', 'Bukti berhasil dihapus.');
    }

    public function storeHasil(
        Request $request,
        AuditItem $auditItem,
    ): mixed {
        abort_unless($request->user()?->canWorkOn($auditItem), 403);

        $validated = $this->validateHasil($request);
        $audit = $auditItem->audit()->with('company')->firstOrFail();
        $uploadedEvidence = $request->file('evidence', []);
        $evidenceFiles = is_array($uploadedEvidence)
            ? array_values(array_filter($uploadedEvidence, fn (mixed $file): bool => $file instanceof UploadedFile && $file->isValid()))
            : ($uploadedEvidence instanceof UploadedFile && $uploadedEvidence->isValid() ? [$uploadedEvidence] : []);

        $hasil = $auditItem->hasils()->create([
            'content' => $validated['content'] ?? null,
            'evidence_path' => $evidenceFiles !== []
                ? $evidenceFiles[0]->store('audit-evidence', 'local')
                : null,
            'sort_order' => ((int) $auditItem->hasils()->max('sort_order')) + 1,
        ]);
        $extraEvidenceUrls = [];
        foreach (array_slice($evidenceFiles, 1) as $file) {
            $evidence = $hasil->evidences()->create(['path' => $file->store('audit-evidence', 'local')]);
            $extraEvidenceUrls[] = route('audit-hasils.evidence', $hasil).'?file='.$evidence->id;
        }
        $audit->update(['status' => 'in_progress']);
        $this->recordAuditActivity($audit, $request->user());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Hasil audit ditambahkan dan tersimpan sebagai draft.',
                'hasil' => [
                    'id' => $hasil->id,
                    'content' => $hasil->content,
                    'update_url' => route('audit-hasils.update', $hasil),
                    'delete_url' => route('audit-hasils.destroy', $hasil),
                    'evidence_url' => $hasil->evidence_path
                        ? route('audit-hasils.evidence', $hasil)
                        : null,
                    'extra_evidence_urls' => $extraEvidenceUrls,
                ],
            ]);
        }

        return back()->with('success', 'Hasil audit ditambahkan dan tersimpan sebagai draft.');
    }

    public function updateHasil(
        Request $request,
        AuditHasil $auditHasil,
    ): mixed {
        abort_unless($request->user()?->canWorkOn($auditHasil->auditItem), 403);

        $validated = $this->validateHasil($request);
        $auditItem = $auditHasil->auditItem;
        $audit = $auditHasil->auditItem->audit;
        $audit->loadMissing('company');

        $auditHasil->update(['content' => $validated['content'] ?? null]);

        if ($request->boolean('remove_evidence') && $auditHasil->evidence_path) {
            $disk = $this->evidenceDisk($auditHasil->evidence_path);

            if ($disk !== null) {
                Storage::disk($disk)->delete($auditHasil->evidence_path);
            }

            $auditHasil->update(['evidence_path' => null]);
        } elseif ($request->hasFile('evidence')) {
            $files = $request->file('evidence');
            $files = is_array($files) ? $files : [$files];
            foreach ($files as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $auditHasil->evidences()->create(['path' => $file->store('audit-evidence', 'local')]);
                }
            }
        }

        $audit->update(['status' => 'in_progress']);
        $this->recordAuditActivity($audit, $request->user());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Hasil audit tersimpan sebagai draft.',
                'hasil' => [
                    'id' => $auditHasil->id,
                    'content' => $auditHasil->content,
                    'update_url' => route('audit-hasils.update', $auditHasil),
                    'delete_url' => route('audit-hasils.destroy', $auditHasil),
                    'evidence_url' => $auditHasil->evidence_path
                        ? route('audit-hasils.evidence', $auditHasil)
                        : null,
                    'extra_evidence_urls' => $auditHasil->evidences->map(fn (AuditHasilEvidence $evidence): string => route('audit-hasils.evidence', $auditHasil).'?file='.$evidence->id)->values(),
                ],
            ]);
        }

        return back()->with('success', 'Hasil audit tersimpan sebagai draft.');
    }

    public function destroyHasil(
        Request $request,
        AuditHasil $auditHasil,
    ): RedirectResponse {
        abort_unless($request->user()?->canWorkOn($auditHasil->auditItem), 403);

        $audit = $auditHasil->auditItem->audit;
        $auditItem = $auditHasil->auditItem;

        if ($auditHasil->evidence_path) {
            $disk = $this->evidenceDisk($auditHasil->evidence_path);

            if ($disk !== null) {
                Storage::disk($disk)->delete($auditHasil->evidence_path);
            }
        }

        $auditHasil->delete();
        $audit->update(['status' => 'in_progress']);
        $this->recordAuditActivity($audit, request()->user());
        $audit->loadMissing('company');

        return back()->with('success', 'Hasil audit dihapus.');
    }

    /**
     * @return array{content?: ?string, evidence?: mixed}
     */
    private function validateHasil(Request $request): array
    {
        return $request->validate([
            'content' => ['nullable', 'string', 'max:5000', 'required_without:evidence'],
            'evidence' => ['nullable', 'array', 'required_without:content'],
            'evidence.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function projectMemberAttributes(
        AssignAuditPrinciplesRequest $request,
        ProjectRole $projectRole,
    ): array {
        $attributes = [
            'project_role' => $projectRole->value,
            'added_by' => $request->user()->id,
        ];

        return $attributes;
    }

    /** @return Collection<int, User> */
    private function teamRecipients(Audit $audit, User $actor): Collection
    {
        return User::query()
            ->whereHas('auditProjects', fn ($query) => $query->whereKey($audit->getKey()))
            ->where('users.id', '!=', $actor->getKey())
            ->get();
    }

    /** @return Collection<int, User> */
    private function findingRecipients(Audit $audit, User $actor): Collection
    {
        return User::query()
            ->where(function ($query) use ($audit): void {
                $query->where('role', 'admin')
                    ->orWhereHas('auditProjects', fn ($projectQuery) => $projectQuery->whereKey($audit->getKey())->whereIn('project_role', [ProjectRole::LeadAudit->value, ProjectRole::LeadAuditor->value]));
            })
            ->where('users.id', '!=', $actor->getKey())
            ->get();
    }

    /** @return Collection<int, User> */
    private function completionRecipients(Audit $audit, User $actor): Collection
    {
        return User::query()
            ->where(function ($query) use ($audit): void {
                $query->where('role', 'admin')
                    ->orWhereHas('auditProjects', fn ($projectQuery) => $projectQuery->whereKey($audit->getKey()));
            })
            ->where('users.id', '!=', $actor->getKey())
            ->get();
    }

    private function recordAuditActivity(Audit $audit, User $actor): void
    {
        $member = AuditProjectMember::query()
            ->where('audit_id', $audit->id)
            ->where('user_id', $actor->id)
            ->first();

        if ($member === null) {
            return;
        }

        $submittedAt = now();
        $member->update([
            'first_submitted_at' => $member->first_submitted_at ?? $submittedAt,
            'last_submitted_at' => $submittedAt,
        ]);
    }

    public function complete(Audit $audit, NotificationDispatcher $notifications): RedirectResponse
    {
        abort_unless(auth()->user()?->isLeadAuditor($audit) || auth()->user()?->isAdmin(), 403, 'Hanya Lead Auditor atau Admin yang berhak menyelesaikan audit.');

        $audit->load(['items', 'company']);
        abort_if($audit->items->contains('status', 'pending'), 422, 'Semua item checklist harus diisi terlebih dahulu.');

        $audit->update(['status' => 'completed', 'completed_at' => now()]);
        $this->recordAuditActivity($audit, auth()->user());

        $notifications->send($this->completionRecipients($audit, auth()->user()), new AuditSystemNotification(
            'audit_completed',
            'Audit selesai',
            auth()->user()->name." menandai audit {$audit->company->name} sebagai selesai.",
            route('audits.completed', [], false),
            sendMail: false,
        ));

        return back()->with('success', 'Audit berhasil diselesaikan dan siap dicetak.');
    }

    public function report(Audit $audit): mixed
    {
        return redirect()->route('audits.pdf', $audit);
    }

    public function pdf(Audit $audit, Request $request): mixed
    {
        abort_unless(auth()->user() !== null && $audit->userCanAccessReport(auth()->user()), 403);

        set_time_limit(300);

        $audit->load([
            'company',
            'items.hasils.evidences',
            'findings',
            'assignees',
            'leadMember.user',
            'members.user',
        ]);
        $items = $audit->items;
        $isIspoChecklist = $items->contains(fn (AuditItem $item): bool => Audit::matchesIndicatorCode($item->title));
        $evidenceImages = [];

        foreach ($items as $item) {
            $itemImagePath = $this->imageEvidencePath($item->evidence_path);

            if ($itemImagePath !== null) {
                $evidenceImages['item-'.$item->id] = [$itemImagePath];
            }

            foreach ($item->hasils as $hasil) {
                $hasilImagePath = $this->imageEvidencePath($hasil->evidence_path);

                if ($hasilImagePath !== null) {
                    $evidenceImages['hasil-'.$hasil->id][] = $hasilImagePath;
                }

                foreach ($hasil->evidences as $evidence) {
                    $evidenceImagePath = $this->imageEvidencePath($evidence->path);

                    if ($evidenceImagePath !== null) {
                        $evidenceImages['hasil-'.$hasil->id][] = $evidenceImagePath;
                    }
                }
            }
        }

        foreach ($evidenceImages as $key => $paths) {
            $evidenceImages[$key] = array_values(array_unique(array_filter(
                $paths,
                static fn ($path): bool => is_string($path) && $path !== ''
            )));
        }

        $principles = $isIspoChecklist
            ? collect($audit->principleNumbers())->mapWithKeys(fn (int $number): array => [
                $number => $items->filter(fn (AuditItem $item): bool => (int) $item->title === $number)->values(),
            ])
            : collect();
        $principleSummaries = collect($audit->principleNumbers())->mapWithKeys(function (int $number) use ($items): array {
            $principleItems = $items->filter(fn (AuditItem $item): bool => $item->principleNumber() === $number);

            return [$number => [
                'total' => $principleItems->count(),
                'compliant' => $principleItems->where('status', 'compliant')->count(),
                'non_compliant' => $principleItems->where('status', 'non_compliant')->count(),
                'not_applicable' => $principleItems->where('status', 'not_applicable')->count(),
                'pending' => $principleItems->where('status', 'pending')->count(),
            ]];
        });
        $principleAuditors = collect($audit->principleNumbers())->mapWithKeys(fn (int $number): array => [
            $number => $audit->assignees
                ->filter(fn (User $user): bool => (int) $user->pivot->principle_number === $number)
                ->pluck('name')
                ->unique()
                ->values(),
        ]);
        $leadAuditor = $audit->leadMember?->user;
        $teamAuditorNames = $audit->members
            ->reject(fn (AuditProjectMember $member): bool => $member->isLead())
            ->map(fn (AuditProjectMember $member): ?string => $member->user?->name)
            ->filter()
            ->values();
        $assignedAuditorNames = $audit->assignees
            ->reject(fn (User $user): bool => $leadAuditor !== null && $user->is($leadAuditor))
            ->pluck('name')
            ->unique()
            ->values()
            ->join(', ');

        $pdf = Pdf::loadView('audits.pdf', [
            'audit' => $audit,
            'items' => $items,
            'isIspoChecklist' => $isIspoChecklist,
            'principles' => $principles,
            'principleSummaries' => $principleSummaries,
            'principleAuditors' => $principleAuditors,
            'leadAuditor' => $leadAuditor,
            'teamAuditorNames' => $teamAuditorNames,
            'assignedAuditorNames' => $assignedAuditorNames,
            'evidenceImages' => $evidenceImages,
        ])->setPaper('letter', 'portrait');

        $filename = 'laporan-verifikasi-ispo-'.Str::slug($audit->company->name).'.pdf';

        return $request->boolean('download')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }

    private function serveEvidence(Audit $audit, ?string $evidencePath): BinaryFileResponse
    {
        $user = auth()->user();
        abort_unless($user !== null && $audit->userCanAccessReport($user), 403);

        $disk = $this->evidenceDisk($evidencePath);
        abort_if($disk === null, 404);

        $storage = Storage::disk($disk);
        $response = response()->file($storage->path($evidencePath), [
            'Content-Type' => $storage->mimeType($evidencePath) ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_INLINE,
            basename($evidencePath),
        );
        $response->setPrivate();
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }

    private function imageEvidencePath(?string $evidencePath): ?string
    {
        $disk = $this->evidenceDisk($evidencePath);

        if ($disk === null) {
            return null;
        }

        $storage = Storage::disk($disk);

        if (! in_array($storage->mimeType($evidencePath), ['image/jpeg', 'image/png', 'image/gif'], true)) {
            return null;
        }

        $path = $storage->path($evidencePath);
        if (! is_file($path) || ! is_readable($path)) {
            return null;
        }

        $dimensions = @getimagesize($path);
        if ($dimensions === false) {
            return null;
        }

        $size = filesize($path);
        if ($size !== false && $size <= 800 * 1024 && $dimensions[0] <= 1400 && $dimensions[1] <= 1400) {
            return $path;
        }

        $source = match ($storage->mimeType($evidencePath)) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/gif' => @imagecreatefromgif($path),
            default => false,
        };

        if ($source === false) {
            return null;
        }

        $maxDimension = 1400;
        $scale = min(1, $maxDimension / max($dimensions[0], $dimensions[1]));
        $width = max(1, (int) round($dimensions[0] * $scale));
        $height = max(1, (int) round($dimensions[1] * $scale));
        $resized = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($resized, 255, 255, 255);
        imagefill($resized, 0, 0, $white);
        imagecopyresampled($resized, $source, 0, 0, 0, 0, $width, $height, $dimensions[0], $dimensions[1]);

        $cacheDirectory = storage_path('framework/cache/pdf-evidence');
        if (! is_dir($cacheDirectory)) {
            mkdir($cacheDirectory, 0755, true);
        }

        $cachedPath = $cacheDirectory.'/'.sha1($path.'|'.($size ?: 0).'|'.filemtime($path)).'.jpg';
        if (! is_file($cachedPath)) {
            imagejpeg($resized, $cachedPath, 78);
        }

        imagedestroy($resized);
        imagedestroy($source);

        return is_file($cachedPath) ? $cachedPath : null;
    }

    /**
     * @param  iterable<AuditItem>  $items
     * @return array<string, string>
     */
    private function evidenceUrls(iterable $items): array
    {
        $evidenceUrls = [];

        foreach ($items as $item) {
            if ($this->evidenceDisk($item->evidence_path) !== null) {
                $evidenceUrls['item-'.$item->id] = route('audit-items.evidence.show', $item);
            }

            foreach ($item->hasils as $hasil) {
                if ($this->evidenceDisk($hasil->evidence_path) !== null) {
                    $evidenceUrls['hasil-'.$hasil->id] = route('audit-hasils.evidence', $hasil);
                }
            }
        }

        return $evidenceUrls;
    }

    private function evidenceDisk(?string $evidencePath): ?string
    {
        if (
            $evidencePath === null
            || ! str_starts_with($evidencePath, 'audit-evidence/')
            || str_contains($evidencePath, '..')
            || str_contains($evidencePath, '\\')
        ) {
            return null;
        }

        foreach (['local', 'audit_evidence_legacy', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($evidencePath) && is_file(Storage::disk($disk)->path($evidencePath))) {
                return $disk;
            }
        }

        return null;
    }

    public function download(Audit $audit): mixed
    {
        $audit->load(['company', 'items.hasils']);
        $items = $audit->items;
        $isIspoChecklist = $items->contains(fn (AuditItem $item): bool => Audit::matchesIndicatorCode($item->title));
        $compliant = $items->where('status', 'compliant')->count();
        $nonCompliant = $items->where('status', 'non_compliant')->count();
        $notApplicable = $items->where('status', 'not_applicable')->count();
        $verified = $compliant + $nonCompliant + $notApplicable;
        $totalItems = $items->count();
        $statusLabels = [
            'compliant' => 'Memenuhi',
            'non_compliant' => 'Tidak Memenuhi',
            'not_applicable' => 'NA',
            'pending' => 'Belum diperiksa',
        ];
        $principleTitles = $audit->principleTitles();

        $document = new PhpWord;
        $document->setDefaultFontName('Arial');
        $document->setDefaultFontSize(10);
        $section = $document->addSection(['marginTop' => 900, 'marginBottom' => 900, 'marginLeft' => 1100, 'marginRight' => 1100]);

        $section->addText('PT. GLOBAL INSPEKSI SERTIFIKASI', ['bold' => true, 'size' => 17, 'color' => '08755F']);
        $section->addText('Inspection & Certification Body', ['italic' => true, 'size' => 10, 'color' => '666666']);
        $section->addTextBreak(1);
        $section->addText($audit->reportTitle(), ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $section->addText('('.strtoupper($audit->company->name ?: 'AUDITEE / NAMA KLIEN').')', ['size' => 12], ['alignment' => 'center']);
        $section->addTextBreak(1);

        $facts = [
            'Nama Perusahaan' => $audit->company->name ?: '-',
            'Alamat Perusahaan' => $audit->company->address ?: '-',
            'Bidang Usaha' => $audit->company->industry ?: '-',
            'Auditor' => $audit->auditorNamesText() ?: '-',
            'Tanggal Audit' => $audit->start_date && $audit->end_date
                ? ($audit->start_date->locale('id')->translatedFormat('d F Y').' – '.$audit->end_date->locale('id')->translatedFormat('d F Y'))
                : ($audit->due_date?->locale('id')->translatedFormat('d F Y') ?: '-'),
        ];
        $factTable = $section->addTable(['borderSize' => 0, 'cellMargin' => 70]);
        foreach ($facts as $label => $value) {
            $row = $factTable->addRow();
            $row->addCell(3300)->addText($label, ['bold' => true]);
            $row->addCell(500)->addText(':');
            $row->addCell(6300)->addText($value);
        }
        $section->addTextBreak(1);

        $section->addText('I. HASIL PENILAIAN', ['bold' => true, 'size' => 12, 'color' => '08755F']);
        $section->addText('Ringkasan Penilaian', ['bold' => true, 'size' => 10]);
        if (filled($audit->summary_notes)) {
            $section->addText($audit->summary_notes);
        } else {
            foreach ($audit->defaultSummaryParagraphs() as $paragraph) {
                $section->addText($paragraph);
            }
        }

        $summaryTable = $section->addTable(['borderSize' => 6, 'borderColor' => 'D9E5DF', 'cellMargin' => 70]);
        $summaryTable->addRow();
        foreach (['Total indikator', 'Memenuhi', 'Tidak memenuhi', 'NA', 'Terisi'] as $heading) {
            $summaryTable->addCell(2000, ['bgColor' => 'E8F5EF'])->addText($heading, ['bold' => true]);
        }
        $summaryTable->addRow();
        foreach ([$totalItems, $compliant, $nonCompliant, $notApplicable, $verified.' / '.$totalItems] as $value) {
            $summaryTable->addCell(2000)->addText((string) $value);
        }
        $section->addTextBreak(1);

        $section->addText('II. HASIL VERIFIKASI PENILAIAN', ['bold' => true, 'size' => 12, 'color' => '08755F']);

        $groups = $isIspoChecklist
            ? collect($audit->principleNumbers())->mapWithKeys(fn (int $number): array => [
                $number => $items->filter(fn (AuditItem $item): bool => (int) $item->title === $number)->values(),
            ])
            : collect([0 => $items->values()]);

        foreach ($groups as $number => $group) {
            if ($group->isEmpty()) {
                continue;
            }

            if ($isIspoChecklist) {
                $section->addText('PRINSIP '.$number.' — '.($principleTitles[$number] ?? ''), ['bold' => true, 'size' => 11, 'color' => '123C32']);
            }

            $table = $section->addTable(['borderSize' => 6, 'borderColor' => 'D9E5DF', 'cellMargin' => 60]);
            $table->addRow();
            foreach (['No', 'Indikator', 'Parameter', 'Hasil Audit', 'Status'] as $heading) {
                $table->addCell($heading === 'No' ? 600 : 2000, ['bgColor' => 'E8F5EF'])->addText($heading, ['bold' => true]);
            }

            $position = 0;
            foreach ($group as $item) {
                $position++;
                $parsedIndicator = Audit::parseIndicatorTitle($item->title);
                $verificationMethod = $audit->verificationMethodFor($item->title);

                $table->addRow();
                $table->addCell(600)->addText((string) $position);
                $table->addCell(4600)->addText(($parsedIndicator['code'] ?? $position).' '.$parsedIndicator['title']);
                $parameterCell = $table->addCell(2600);
                $parameterCell->addText($item->description ?: '-');
                if ($verificationMethod !== null) {
                    $parameterCell->addText('Metode Verifikasi: '.$verificationMethod, ['italic' => true, 'size' => 8, 'color' => '444444']);
                }

                $hasilCell = $table->addCell(2000);
                if ($item->hasils->isEmpty()) {
                    $hasilCell->addText($item->note ?: '-');
                } else {
                    foreach ($item->hasils as $hasil) {
                        $hasilCell->addText($hasil->content ?: '(tanpa keterangan)');
                        if ($hasil->evidence_path) {
                            $hasilCell->addText('Bukti: '.basename($hasil->evidence_path), ['size' => 8, 'color' => '555555']);
                        }
                    }
                }

                $table->addCell(1400)->addText($statusLabels[$item->status] ?? 'Belum diperiksa');
            }

            if ($isIspoChecklist) {
                $section->addText('Prinsip '.$number.': Memenuhi '.$group->where('status', 'compliant')->count().' · Tidak memenuhi '.$group->where('status', 'non_compliant')->count().' · NA '.$group->where('status', 'not_applicable')->count(), ['size' => 9, 'color' => '555555']);
                $section->addTextBreak(1);
            }
        }

        if ($nonCompliant > 0) {
            $section->addText('III. TEMUAN AUDIT', ['bold' => true, 'size' => 12, 'color' => '08755F']);
            foreach ($items->where('status', 'non_compliant') as $item) {
                $section->addText('• '.$item->title.' — '.($item->note ?: 'Belum ada catatan tindak lanjut.'));
            }
            $section->addTextBreak(1);
        }

        $section->addTextBreak(2);
        $signatures = $section->addTable(['borderSize' => 0, 'cellMargin' => 70]);
        $signatures->addRow();
        $left = $signatures->addCell(5000);
        $right = $signatures->addCell(5000);

        foreach ([$left, $right] as $cell) {
            $cell->addText('');
            $cell->addText('');
            $cell->addText('');
            $cell->addText('');
            $cell->addText('(ttd)', ['bold' => true], ['alignment' => 'center']);
            $cell->addText('');
        }
        $left->addText($audit->auditorNamesText() ?: '(Nama Auditor)', [], ['alignment' => 'center']);
        $left->addText('Auditor', ['size' => 9, 'color' => '555555'], ['alignment' => 'center']);
        $right->addText('(Nama Pimpinan Perusahaan)', [], ['alignment' => 'center']);
        $right->addText($audit->company->name ?: 'Pimpinan Perusahaan', ['size' => 9, 'color' => '555555'], ['alignment' => 'center']);

        $section->addTextBreak(2);
        $section->addText('Status audit: '.($audit->status === 'completed' ? 'Selesai' : 'Belum selesai').'  ·  Dokumen dihasilkan otomatis dari sistem verifikasi audit ISPO pada '.now()->locale('id')->translatedFormat('d F Y H:i').'.', ['size' => 8, 'color' => '888888']);

        return response()->streamDownload(function () use ($document) {
            IOFactory::createWriter($document, 'Word2007')->save('php://output');
        }, 'laporan-audit-'.$audit->id.'.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ]);
    }
}
