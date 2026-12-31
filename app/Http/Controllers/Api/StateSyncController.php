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
use App\Services\RekapCalculationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Persists full or partial SPA state changes into normalized MySQL tables inside a transaction,
 * enforcing RBAC scopes and server-side formula recalculation.
 */
class StateSyncController extends Controller
{
    public function __construct(private RekapCalculationService $calcService)
    {
    }

    public function sync(Request $request): JsonResponse
    {
        $user = $request->user();
        $payload = $request->all();
        $isSuperAdmin = $user->isSuperAdmin();
        $branchScope = $user->canAccessAllBranches() ? null : $user->branch_id;

        DB::transaction(function () use ($payload, $user, $isSuperAdmin, $branchScope) {
            if ($isSuperAdmin && isset($payload['headOffice']) && is_array($payload['headOffice'])) {
                $ho = $payload['headOffice'];
                HeadOffice::updateOrCreate(['id' => 1], [
                    'app_name' => $ho['appName'] ?? 'PuskoPabri',
                    'app_tagline' => $ho['appTagline'] ?? null,
                    'name' => $ho['name'] ?? 'PuskoPabri Pusat',
                    'location' => $ho['location'] ?? null,
                    'address' => $ho['address'] ?? null,
                    'phone' => $ho['phone'] ?? null,
                    'email' => $ho['email'] ?? null,
                    'leader' => $ho['leader'] ?? null,
                    'established' => $ho['established'] ?? null,
                ]);
            }

            if ($isSuperAdmin && isset($payload['branches']) && is_array($payload['branches'])) {
                $keepBranchIds = [];
                foreach ($payload['branches'] as $b) {
                    if (empty($b['id']) || empty($b['code'])) {
                        continue;
                    }
                    $keepBranchIds[] = $b['id'];
                    Branch::updateOrCreate(['id' => $b['id']], [
                        'code' => $b['code'],
                        'name' => $b['name'] ?? $b['code'],
                        'city' => $b['city'] ?? '',
                        'manager' => $b['manager'] ?? '',
                        'address' => $b['address'] ?? '',
                        'phone' => $b['phone'] ?? '',
                        'is_headquarters' => (bool) ($b['isHeadquarters'] ?? false),
                        'initial_cash_balance' => (float) ($b['initialCashBalance'] ?? 0),
                    ]);
                }
                if (!empty($keepBranchIds) && !empty($payload['pruneMissing'])) {
                    Branch::whereNotIn('id', $keepBranchIds)->delete();
                }
            }

            if (isset($payload['resorts']) && is_array($payload['resorts']) && ($isSuperAdmin || $user->isAdminStaff())) {
                $keepResortIds = [];
                foreach ($payload['resorts'] as $r) {
                    if (empty($r['id']) || empty($r['branchId'])) {
                        continue;
                    }
                    if ($branchScope && $r['branchId'] !== $branchScope) {
                        continue;
                    }
                    $keepResortIds[] = $r['id'];
                    $existing = Resort::find($r['id']);
                    $attrs = [
                        'branch_id' => $r['branchId'],
                        'number' => (int) ($r['number'] ?? 1),
                        'name' => $r['name'] ?? 'Resort',
                        'officer' => $r['officer'] ?? '',
                        'status' => $r['status'] ?? 'Aktif',
                        'na' => $r['na'] ?? 'N',
                        'deactivated_at' => !empty($r['deactivatedAt']) ? Carbon::parse($r['deactivatedAt']) : null,
                        'deactivated_by' => $r['deactivatedBy'] ?? null,
                        'deactivated_reason' => $r['deactivatedReason'] ?? '',
                        'transferred_to_resort_id' => $r['transferredToResortId'] ?? null,
                        'transferred_amount' => (float) ($r['transferredAmount'] ?? 0),
                        'transferred_at' => !empty($r['transferredAt']) ? Carbon::parse($r['transferredAt']) : null,
                        'balance_locked' => (bool) ($r['balanceLocked'] ?? false),
                    ];
                    if ($isSuperAdmin || (bool) SaldoConfig::value('allow_staff_edit')) {
                        $attrs['initial_balance'] = (float) ($r['initialBalance'] ?? 0);
                    } elseif (!$existing) {
                        $attrs['initial_balance'] = 0;
                    }
                    Resort::updateOrCreate(['id' => $r['id']], $attrs);
                }
                if ($isSuperAdmin && !empty($keepResortIds) && !empty($payload['pruneMissing'])) {
                    Resort::whereNotIn('id', $keepResortIds)->delete();
                }
            }

            if ($isSuperAdmin && isset($payload['users']) && is_array($payload['users'])) {
                foreach ($payload['users'] as $u) {
                    if (empty($u['id']) || empty($u['username'])) {
                        continue;
                    }
                    $existing = User::find($u['id']);
                    $attrs = [
                        'name' => $u['name'] ?? $u['username'],
                        'username' => $u['username'],
                        'role' => $u['role'] ?? 'Admin Staff',
                        'branch_id' => $u['branchId'] ?: null,
                        'status' => $u['status'] ?? 'Aktif',
                    ];
                    if (!empty($u['email'])) {
                        $attrs['email'] = $u['email'];
                    }
                    if (!empty($u['password'])) {
                        $attrs['password'] = Hash::make($u['password']);
                    } elseif (!$existing) {
                        $attrs['password'] = Hash::make('puskopabri2026');
                    }
                    User::updateOrCreate(['id' => $u['id']], $attrs);
                }
            }

            if (isset($payload['records']) && is_array($payload['records']) && ($isSuperAdmin || $user->isAdminStaff())) {
                $keepRecordIds = [];
                foreach ($payload['records'] as $rec) {
                    if (empty($rec['id']) || empty($rec['resortId']) || empty($rec['tanggal'])) {
                        continue;
                    }
                    $resort = Resort::find($rec['resortId']);
                    if (!$resort) {
                        continue;
                    }
                    if ($branchScope && $resort->branch_id !== $branchScope) {
                        continue;
                    }
                    $keepRecordIds[] = $rec['id'];

                    RekapRecord::updateOrCreate(
                        ['id' => $rec['id']],
                        [
                            'user_id' => $rec['userId'] ?? $user->id,
                            'branch_id' => $resort->branch_id,
                            'resort_id' => $resort->id,
                            'tanggal' => substr((string) $rec['tanggal'], 0, 10),
                            'anggota_lama' => (int) ($rec['anggota_lama'] ?? 0),
                            'anggota_baru' => (int) ($rec['anggota_baru'] ?? 0),
                            'total_auth' => (int) ($rec['total_auth'] ?? 0),
                            'target' => (float) ($rec['target'] ?? 0),
                            'stort' => (float) ($rec['stort'] ?? 0),
                            'drop' => (float) ($rec['drop'] ?? 0),
                            'casbon' => (float) ($rec['casbon'] ?? 0),
                            'aut' => (float) ($rec['aut'] ?? 0),
                            'transp' => (float) ($rec['transp'] ?? 0),
                            'kendaraan' => (float) ($rec['kendaraan'] ?? 0),
                            'foto_casbon' => $rec['foto_casbon'] ?? null,
                            'foto_casbon_name' => $rec['foto_casbon_name'] ?? '',
                            'reported_saldo_akhir' => isset($rec['reported_saldo_akhir']) && $rec['reported_saldo_akhir'] !== '' ? (float) $rec['reported_saldo_akhir'] : null,
                            'pakai_note' => $rec['pakai_note'] ?? '',
                            'final' => (bool) ($rec['final'] ?? false),
                        ]
                    );
                }

                if (!empty($payload['pruneMissing'])) {
                    $delQ = RekapRecord::query();
                    if ($branchScope) {
                        $delQ->where('branch_id', $branchScope);
                    }
                    if (!empty($keepRecordIds)) {
                        $delQ->whereNotIn('id', $keepRecordIds)->delete();
                    } else {
                        $delQ->delete();
                    }
                }
            }

            if (isset($payload['cashTransactions']) && is_array($payload['cashTransactions']) && ($isSuperAdmin || $user->isAdminStaff())) {
                $keepKasIds = [];
                foreach ($payload['cashTransactions'] as $tx) {
                    if (empty($tx['id']) || empty($tx['branchId']) || empty($tx['tanggal'])) {
                        continue;
                    }
                    if ($branchScope && $tx['branchId'] !== $branchScope) {
                        continue;
                    }
                    $keepKasIds[] = $tx['id'];
                    $sourceRekapId = (!empty($tx['sourceRekapId']) && RekapRecord::where('id', $tx['sourceRekapId'])->exists())
                        ? $tx['sourceRekapId']
                        : null;
                    CashTransaction::updateOrCreate(['id' => $tx['id']], [
                        'source_rekap_id' => $sourceRekapId,
                        'source_type' => $tx['sourceType'] ?? 'manual',
                        'branch_id' => $tx['branchId'],
                        'tanggal' => substr((string) $tx['tanggal'], 0, 10),
                        'type' => in_array($tx['type'] ?? 'masuk', ['masuk', 'keluar'], true) ? $tx['type'] : 'masuk',
                        'category' => $tx['category'] ?? 'Lain-lain',
                        'amount' => (float) ($tx['amount'] ?? 0),
                        'description' => $tx['description'] ?? '',
                        'created_by' => $tx['createdBy'] ?? $user->name,
                        'user_id' => $tx['userId'] ?? $user->id,
                    ]);
                }
                if (!empty($payload['pruneMissing'])) {
                    $delQ = CashTransaction::query();
                    if ($branchScope) {
                        $delQ->where('branch_id', $branchScope);
                    }
                    if (!empty($keepKasIds)) {
                        $delQ->whereNotIn('id', $keepKasIds)->delete();
                    } else {
                        $delQ->delete();
                    }
                }
            }

            if (isset($payload['balanceTransfers']) && is_array($payload['balanceTransfers']) && $isSuperAdmin) {
                foreach ($payload['balanceTransfers'] as $tr) {
                    if (empty($tr['id']) || empty($tr['fromResortId']) || empty($tr['toResortId'])) {
                        continue;
                    }
                    BalanceTransfer::updateOrCreate(['id' => $tr['id']], [
                        'branch_id' => $tr['branchId'],
                        'from_resort_id' => $tr['fromResortId'],
                        'to_resort_id' => $tr['toResortId'],
                        'amount' => (float) ($tr['amount'] ?? 0),
                        'reason' => $tr['reason'] ?? '',
                        'transferred_by' => $tr['transferredBy'] ?? $user->name,
                        'transferred_at' => !empty($tr['transferredAt']) ? Carbon::parse($tr['transferredAt']) : now(),
                    ]);
                }
            }

            if ($isSuperAdmin && isset($payload['formulas']) && is_array($payload['formulas'])) {
                foreach ($payload['formulas'] as $f) {
                    if (empty($f['key']) || empty($f['expr'])) {
                        continue;
                    }
                    Formula::updateOrCreate(['key' => $f['key']], [
                        'no' => (int) ($f['no'] ?? 1),
                        'label' => $f['label'] ?? $f['key'],
                        'expr' => $f['expr'],
                        'format' => ($f['format'] ?? 'rupiah') === 'percent' ? 'percent' : 'rupiah',
                        'desc' => $f['desc'] ?? '',
                    ]);
                }
            }

            if ($isSuperAdmin && isset($payload['saldoConfig']) && is_array($payload['saldoConfig'])) {
                $sc = $payload['saldoConfig'];
                SaldoConfig::updateOrCreate(['id' => 1], [
                    'fiscal_year' => (string) ($sc['fiscalYear'] ?? '2025'),
                    'cutoff_date' => !empty($sc['cutoffDate']) ? substr((string) $sc['cutoffDate'], 0, 10) : null,
                    'allow_staff_edit' => (bool) ($sc['allowStaffEdit'] ?? false),
                    'formula_version' => (int) ($payload['formulaVersion'] ?? 4),
                ]);
                if (isset($sc['auditLog']) && is_array($sc['auditLog'])) {
                    foreach (array_slice($sc['auditLog'], 0, 100) as $log) {
                        if (empty($log['id'])) {
                            continue;
                        }
                        SaldoAuditLog::firstOrCreate(['id' => $log['id']], [
                            'target' => $log['target'] ?? '-',
                            'from_value' => (float) ($log['from'] ?? 0),
                            'to_value' => (float) ($log['to'] ?? 0),
                            'by_name' => $log['by'] ?? $user->name,
                            'logged_at' => !empty($log['at']) ? Carbon::parse($log['at']) : now(),
                        ]);
                    }
                }
            }

            if ($isSuperAdmin && isset($payload['emailConfig']) && is_array($payload['emailConfig'])) {
                $ec = $payload['emailConfig'];
                EmailConfig::updateOrCreate(['id' => 1], [
                    'enabled' => (bool) ($ec['enabled'] ?? true),
                    'mode' => $ec['mode'] ?? 'simulation',
                    'recipients' => $ec['recipients'] ?? '',
                    'subject_template' => $ec['subjectTemplate'] ?? '',
                    'trigger_on_save' => (bool) ($ec['triggerOnSave'] ?? true),
                    'trigger_on_import' => (bool) ($ec['triggerOnImport'] ?? true),
                    'emailjs_service_id' => $ec['emailjsServiceId'] ?? '',
                    'emailjs_template_id' => $ec['emailjsTemplateId'] ?? '',
                    'emailjs_public_key' => $ec['emailjsPublicKey'] ?? '',
                    'webhook_url' => $ec['webhookUrl'] ?? '',
                ]);
            }

            if (isset($payload['emailLogs']) && is_array($payload['emailLogs'])) {
                foreach (array_slice($payload['emailLogs'], 0, 50) as $el) {
                    if (empty($el['id'])) {
                        continue;
                    }
                    EmailLog::firstOrCreate(['id' => $el['id']], [
                        'event_type' => $el['eventType'] ?? 'save',
                        'mode' => $el['mode'] ?? 'simulation',
                        'recipients' => $el['recipients'] ?? '',
                        'subject' => $el['subject'] ?? '',
                        'summary_text' => $el['summaryText'] ?? '',
                        'status' => $el['status'] ?? 'simulated',
                        'payload' => $el['payload'] ?? null,
                        'sent_at' => !empty($el['timestamp']) ? Carbon::parse($el['timestamp']) : now(),
                    ]);
                }
            }

            if ($isSuperAdmin && isset($payload['backupLogs']) && is_array($payload['backupLogs'])) {
                foreach (array_slice($payload['backupLogs'], 0, 30) as $bl) {
                    if (empty($bl['id'])) {
                        continue;
                    }
                    BackupLog::firstOrCreate(['id' => $bl['id']], [
                        'action' => $bl['action'] ?? 'backup',
                        'filename' => $bl['filename'] ?? '-',
                        'size_bytes' => (int) ($bl['sizeBytes'] ?? 0),
                        'by_name' => $bl['by'] ?? $user->name,
                        'logged_at' => !empty($bl['timestamp']) ? Carbon::parse($bl['timestamp']) : now(),
                    ]);
                }
            }

            if ($isSuperAdmin && isset($payload['securityToggles']) && is_array($payload['securityToggles'])) {
                AppSetting::updateOrCreate(['key' => 'security_toggles'], ['value' => $payload['securityToggles']]);
            }
            if ($isSuperAdmin && isset($payload['kasCategories']) && is_array($payload['kasCategories'])) {
                AppSetting::updateOrCreate(['key' => 'kas_categories'], ['value' => $payload['kasCategories']]);
            }
        });

        // Recompute all affected formulas cleanly server-side
        $this->calcService->recalculate();

        return response()->json(['ok' => true, 'syncedAt' => now()->toISOString()]);
    }
}
