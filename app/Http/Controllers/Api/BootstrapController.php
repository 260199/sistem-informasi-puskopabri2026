<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\BackupLog;
use App\Models\BalanceTransfer;
use App\Models\Branch;
use App\Models\CashTransaction;
use App\Models\EmailConfig;
use App\Models\EmailLog;
use App\Models\Formula;
use App\Models\HeadOffice;
use App\Models\RekapRecord;
use App\Models\Resort;
use App\Models\SaldoAuditLog;
use App\Models\SaldoConfig;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BootstrapController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $headOffice = HeadOffice::first()?->toFrontendArray();
        $branches = Branch::orderByDesc('is_headquarters')->orderBy('code')->get()
            ->map(fn (Branch $b) => $b->toFrontendArray())->values();

        $user = $request->user();

        if (!$user) {
            return response()->json([
                'authenticated' => false,
                'csrfToken' => csrf_token(),
                'headOffice' => $headOffice,
                'branches' => $branches,
                'formulas' => Formula::orderBy('no')->get()->map(fn (Formula $f) => $f->toFrontendArray())->values(),
                'currentUser' => null,
            ]);
        }

        $branchScope = $user->canAccessAllBranches() ? null : $user->branch_id;

        $resortsQuery = Resort::orderBy('branch_id')->orderBy('number');
        $recordsQuery = RekapRecord::orderBy('tanggal')->orderBy('created_at');
        $cashQuery = CashTransaction::orderByDesc('tanggal')->orderByDesc('created_at');
        $transfersQuery = BalanceTransfer::orderByDesc('transferred_at');

        if ($branchScope) {
            $resortsQuery->where('branch_id', $branchScope);
            $recordsQuery->where('branch_id', $branchScope);
            $cashQuery->where('branch_id', $branchScope);
            $transfersQuery->where('branch_id', $branchScope);
        }

        $usersQuery = User::orderBy('id');
        if (!$user->isSuperAdmin() && !$user->isPimpinan()) {
            $usersQuery->where('id', $user->id);
        }

        $saldoConfig = SaldoConfig::first();
        $emailConfig = EmailConfig::first();
        $securityToggles = AppSetting::where('key', 'security_toggles')->value('value');
        $kasCategories = AppSetting::where('key', 'kas_categories')->value('value');

        return response()->json([
            'authenticated' => true,
            'csrfToken' => csrf_token(),
            'headOffice' => $headOffice,
            'branches' => $branches,
            'resorts' => $resortsQuery->get()->map(fn (Resort $r) => $r->toFrontendArray())->values(),
            'users' => $usersQuery->get()->map(fn (User $u) => $u->toFrontendArray())->values(),
            'records' => $recordsQuery->get()->map(fn (RekapRecord $r) => $r->toFrontendArray())->values(),
            'cashTransactions' => $cashQuery->get()->map(fn (CashTransaction $c) => $c->toFrontendArray())->values(),
            'balanceTransfers' => $transfersQuery->get()->map(fn (BalanceTransfer $t) => $t->toFrontendArray())->values(),
            'formulas' => Formula::orderBy('no')->get()->map(fn (Formula $f) => $f->toFrontendArray())->values(),
            'formulaVersion' => $saldoConfig?->formula_version ?? 4,
            'saldoConfig' => [
                'fiscalYear' => $saldoConfig?->fiscal_year ?? '2025',
                'cutoffDate' => $saldoConfig?->cutoff_date?->format('Y-m-d') ?? '2025-12-31',
                'allowStaffEdit' => (bool) ($saldoConfig?->allow_staff_edit ?? false),
                'auditLog' => SaldoAuditLog::orderByDesc('logged_at')->limit(100)->get()
                    ->map(fn (SaldoAuditLog $l) => $l->toFrontendArray())->values(),
            ],
            'emailConfig' => $emailConfig?->toFrontendArray(),
            'emailLogs' => EmailLog::orderByDesc('sent_at')->limit(50)->get()
                ->map(fn (EmailLog $l) => $l->toFrontendArray())->values(),
            'backupLogs' => BackupLog::orderByDesc('logged_at')->limit(30)->get()
                ->map(fn (BackupLog $l) => $l->toFrontendArray())->values(),
            'securityToggles' => $securityToggles,
            'kasCategories' => $kasCategories,
            'currentUser' => $user->toFrontendArray(),
        ]);
    }
}
