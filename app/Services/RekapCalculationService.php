<?php

namespace App\Services;

use App\Models\BalanceTransfer;
use App\Models\CashTransaction;
use App\Models\Formula;
use App\Models\RekapRecord;
use App\Models\Resort;
use Illuminate\Support\Str;

class RekapCalculationService
{
    private const KNOWN_KEYS = [
        'simp', 'adm', 'drop_120', 'jml', 'jml2', 'tunai',
        'saldo_harian', 'persen', 'drop_berjalan', 'storting_berjalan',
        'persen_2', 'casbon_pakai', 'saldo_akhir', 'saldo_akhir_pimpinan',
    ];

    public function __construct(private FormulaEvaluator $evaluator)
    {
    }

    /**
     * Recalculate all rekap records for a single resort (or all resorts if null),
     * matching the sequential monthly accumulation and chained balance formulas.
     */
    public function recalculate(?string $resortId = null): void
    {
        $formulas = Formula::orderBy('no')->get();
        $resortsQuery = Resort::query();
        if ($resortId) {
            $resortsQuery->where('id', $resortId);
        }
        $resorts = $resortsQuery->get();

        $transfersByResort = BalanceTransfer::all()->groupBy('to_resort_id');

        foreach ($resorts as $resort) {
            $records = RekapRecord::where('resort_id', $resort->id)
                ->orderBy('tanggal')
                ->orderBy('created_at')
                ->get();

            $incomingTransfer = (float) ($transfersByResort->get($resort->id)?->sum('amount') ?? 0);
            $prevSaldoAkhir = (float) $resort->initial_balance + $incomingTransfer;
            $prevSaldoPimpinan = (float) $resort->initial_balance + $incomingTransfer;

            $currentMonth = null;
            $monthDropPrev = 0.0;
            $monthStortPrev = 0.0;

            foreach ($records as $rec) {
                $month = substr((string) $rec->tanggal->format('Y-m-d'), 0, 7);
                if ($month !== $currentMonth) {
                    $currentMonth = $month;
                    $monthDropPrev = 0.0;
                    $monthStortPrev = 0.0;
                }

                $vars = [
                    'anggota_lama' => (float) $rec->anggota_lama,
                    'anggota_baru' => (float) $rec->anggota_baru,
                    'total_auth' => (float) $rec->total_auth,
                    'target' => (float) $rec->target,
                    'stort' => (float) $rec->stort,
                    'drop' => (float) $rec->drop,
                    'casbon' => (float) $rec->casbon,
                    'aut' => (float) $rec->aut,
                    'transp' => (float) $rec->transp,
                    'kendaraan' => (float) $rec->kendaraan,
                    'saldo_sebelumnya' => $prevSaldoAkhir,
                    'saldo_pimpinan_sebelumnya' => $prevSaldoPimpinan,
                    'drop_bulan_sebelumnya' => $monthDropPrev,
                    'stort_bulan_sebelumnya' => $monthStortPrev,
                ];

                $computed = [];
                foreach ($formulas as $f) {
                    try {
                        $val = $this->evaluator->evaluate($f->expr, $vars);
                    } catch (\Throwable) {
                        $val = 0.0;
                    }
                    $rounded = $f->format === 'percent' ? round($val, 4) : round($val, 2);
                    $vars[$f->key] = $rounded;
                    $computed[$f->key] = $rounded;
                }

                $update = ['calc_values' => $computed];
                foreach (self::KNOWN_KEYS as $k) {
                    if (array_key_exists($k, $computed)) {
                        $update[$k] = $computed[$k];
                    }
                }
                $rec->forceFill($update)->saveQuietly();

                $monthDropPrev += (float) $rec->drop;
                $monthStortPrev += (float) $rec->stort;
                $prevSaldoAkhir = (float) ($computed['saldo_akhir'] ?? $prevSaldoAkhir);
                $prevSaldoPimpinan = (float) ($computed['saldo_akhir_pimpinan'] ?? $prevSaldoPimpinan);
            }
        }
    }

    /**
     * Automatically sync a rekap record's Casbon disbursement into Kas Kantor.
     */
    public function syncCasbonToKas(RekapRecord $rec, ?string $actorName = null): string
    {
        $existing = CashTransaction::where('source_rekap_id', $rec->id)
            ->where('source_type', 'rekap_casbon')
            ->first();

        $casbonAmt = (float) $rec->casbon;
        if ($casbonAmt <= 0) {
            if ($existing) {
                $existing->delete();
                return 'removed';
            }
            return 'unchanged';
        }

        $resortName = Resort::where('id', $rec->resort_id)->value('name') ?? $rec->resort_id;
        $desc = "Pencairan Casbon otomatis dari Rekap Harian Resort {$resortName} ({$rec->tanggal->format('Y-m-d')})";

        if ($existing) {
            $existing->update([
                'branch_id' => $rec->branch_id,
                'tanggal' => $rec->tanggal->format('Y-m-d'),
                'amount' => $casbonAmt,
                'description' => $desc,
            ]);
            return 'updated';
        }

        CashTransaction::create([
            'id' => 'kas-'.Str::lower(Str::random(10)),
            'source_rekap_id' => $rec->id,
            'source_type' => 'rekap_casbon',
            'branch_id' => $rec->branch_id,
            'tanggal' => $rec->tanggal->format('Y-m-d'),
            'type' => 'keluar',
            'category' => 'Pencairan Casbon',
            'amount' => $casbonAmt,
            'description' => $desc,
            'created_by' => $actorName ?? 'Sistem Rekap Harian',
            'user_id' => $rec->user_id,
        ]);

        return 'added';
    }
}
