<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use App\Models\AuditItem;
use App\Models\Company;
use App\Models\User;
use App\Support\AuditProgressSummary;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $viewer = request()->user();
        $canViewAllProgress = $viewer->isAdmin() || $viewer->isLeadAuditor();
        $search = trim((string) request()->query('search', ''));

        $companies = Company::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($companyQuery) use ($search): void {
                    $companyQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('industry', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->with(['audits' => fn ($query) => $query->latest()->with([
                'company:id,name',
                'items:id,audit_id,title,status',
                'leadMember.user:id,name,role,requested_role',
                'members.user:id,name,role,requested_role',
                'assignees:id,name',
            ])])
            ->latest()
            ->get();

        $audits = $companies->flatMap->audits->values();
        if (! $canViewAllProgress) {
            $audits = $audits
                ->filter(fn (Audit $audit): bool => $audit->assignees->contains(
                    fn (User $assignee): bool => $assignee->is($viewer),
                ))
                ->values();
        }

        $activeAudits = $audits->whereIn('status', ['pending', 'in_progress'])->values();
        $dashboardProgress = $audits->mapWithKeys(function (Audit $audit) use ($canViewAllProgress, $viewer): array {
            $assignedPrinciples = $audit->assignees
                ->filter(fn (User $assignee): bool => $assignee->is($viewer))
                ->map(fn (User $assignee): int => (int) $assignee->pivot->principle_number)
                ->filter(fn (int $number): bool => $number > 0)
                ->unique()
                ->values()
                ->all();
            $progressItems = $canViewAllProgress
                ? $audit->items
                : $audit->items
                    ->filter(fn (AuditItem $item): bool => in_array($item->principleNumber(), $assignedPrinciples, true))
                    ->values();
            $isIspoChecklist = $audit->items->contains(
                fn (AuditItem $item): bool => Audit::matchesIndicatorCode($item->title),
            );
            $principleNumbers = $isIspoChecklist
                ? ($canViewAllProgress ? $audit->principleNumbers() : $assignedPrinciples)
                : [];

            return [$audit->id => [
                'items' => $progressItems,
                'summary' => AuditProgressSummary::forItems($progressItems),
                'principles' => AuditProgressSummary::byPrinciple($audit->items, $principleNumbers),
            ]];
        });
        $items = $dashboardProgress->flatMap(fn (array $progress): mixed => $progress['items']);
        $totalItems = $items->count();
        $verifiedItems = $items->whereIn('status', ['compliant', 'non_compliant', 'not_applicable'])->count();
        $metItems = $items->where('status', 'compliant')->count();
        $notMetItems = $items->where('status', 'non_compliant')->count();
        $notApplicableItems = $items->where('status', 'not_applicable')->count();
        $pendingItems = $items->where('status', 'pending')->count();
        $statusCompanies = collect([
            'met' => 'compliant',
            'not_met' => 'non_compliant',
            'not_applicable' => 'not_applicable',
            'pending' => 'pending',
        ])->mapWithKeys(function (string $status, string $key) use ($audits, $dashboardProgress): array {
            $companies = $audits
                ->filter(fn (Audit $audit): bool => $dashboardProgress[$audit->id]['items']
                    ->contains(fn (AuditItem $item): bool => $item->status === $status))
                ->unique('company_id')
                ->sortBy(fn (Audit $audit): string => $audit->company->name)
                ->map(fn (Audit $audit): string => $audit->company->name)
                ->values();

            return [$key => $companies];
        });

        return view('welcome', [
            'companies' => $companies,
            'activeAudits' => $activeAudits,
            'dashboardProgress' => $dashboardProgress,
            'statusCompanies' => $statusCompanies,
            'canViewAllProgress' => $canViewAllProgress,
            'filters' => [
                'search' => $search,
            ],
            'stats' => [
                'companies' => $canViewAllProgress
                    ? $companies->count()
                    : $audits->pluck('company_id')->unique()->count(),
                'in_progress' => $audits->where('status', 'in_progress')->count(),
                'completed' => $audits->where('status', 'completed')->count(),
                'met' => $items->where('status', 'compliant')->count(),
                'not_met' => $items->where('status', 'non_compliant')->count(),
                'completed_items' => $verifiedItems,
                'total_items' => $totalItems,
                'completion_percentage' => $totalItems > 0 ? round($verifiedItems / $totalItems * 100) : 0,
                'met_percentage' => $totalItems > 0 ? round($metItems / $totalItems * 100, 1) : 0,
                'not_met_percentage' => $totalItems > 0 ? round($notMetItems / $totalItems * 100, 1) : 0,
                'not_applicable_percentage' => $totalItems > 0 ? round($notApplicableItems / $totalItems * 100, 1) : 0,
                'pending_percentage' => $totalItems > 0 ? round($pendingItems / $totalItems * 100, 1) : 0,
                'pending_items' => $pendingItems,
                'not_applicable_items' => $notApplicableItems,
                'met_items' => $metItems,
                'not_met_items' => $notMetItems,
            ],
        ]);
    }
}
