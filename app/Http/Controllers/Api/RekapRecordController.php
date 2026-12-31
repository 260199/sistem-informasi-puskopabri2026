<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RekapRecord;
use App\Models\Resort;
use App\Models\SaldoConfig;
use App\Services\RekapCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RekapRecordController extends Controller
{
    public function __construct(private RekapCalculationService $calcService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $q = RekapRecord::query();

        if (!$user->canAccessAllBranches()) {
            $q->where('branch_id', $user->branch_id);
        } elseif ($request->filled('branch_id') && $request->branch_id !== 'all') {
            $q->where('branch_id', $request->branch_id);
        }

        if ($request->filled('resort_id') && $request->resort_id !== 'all') {
            $q->where('resort_id', $request->resort_id);
        }
        if ($request->filled('tanggal')) {
            $q->whereDate('tanggal', $request->tanggal);
        }
        if ($request->filled('month') && $request->month !== 'all') {
            $q->where('tanggal', 'like', $request->month.'-%');
        }

        $records = $q->orderByDesc('tanggal')->get()->map(fn (RekapRecord $r) => $r->toFrontendArray())->values();

        return response()->json(['data' => $records]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user->isPimpinan() || $user->isKepalaCabang()) {
            return response()->json(['message' => 'Peran Anda hanya memiliki akses baca untuk Rekap Harian.'], 403);
        }

        $data = $request->validate([
            'id' => ['nullable', 'string', 'max:64'],
            'resortId' => ['required', 'string', 'exists:resorts,id'],
            'tanggal' => ['required', 'date'],
            'anggota_lama' => ['nullable', 'integer', 'min:0'],
            'anggota_baru' => ['nullable', 'integer', 'min:0'],
            'total_auth' => ['nullable', 'integer', 'min:0'],
            'target' => ['nullable', 'numeric', 'min:0'],
            'stort' => ['nullable', 'numeric', 'min:0'],
            'drop' => ['nullable', 'numeric', 'min:0'],
            'casbon' => ['nullable', 'numeric', 'min:0'],
            'aut' => ['nullable', 'numeric', 'min:0'],
            'transp' => ['nullable', 'numeric', 'min:0'],
            'kendaraan' => ['nullable', 'numeric', 'min:0'],
            'foto_casbon' => ['nullable', 'string'],
            'foto_casbon_name' => ['nullable', 'string', 'max:255'],
            'reported_saldo_akhir' => ['nullable', 'numeric'],
            'pakai_note' => ['nullable', 'string'],
            'final' => ['nullable', 'boolean'],
        ]);

        $resort = Resort::findOrFail($data['resortId']);
        if (!$user->canAccessAllBranches() && $resort->branch_id !== $user->branch_id) {
            return response()->json(['message' => 'Akses ditolak untuk cabang lain.'], 403);
        }

        $record = RekapRecord::updateOrCreate(
            ['id' => $data['id'] ?? ('rec-'.Str::lower(Str::random(10)))],
            [
                'user_id' => $user->id,
                'branch_id' => $resort->branch_id,
                'resort_id' => $resort->id,
                'tanggal' => $data['tanggal'],
                'anggota_lama' => $data['anggota_lama'] ?? 0,
                'anggota_baru' => $data['anggota_baru'] ?? 0,
                'total_auth' => $data['total_auth'] ?? 0,
                'target' => $data['target'] ?? 0,
                'stort' => $data['stort'] ?? 0,
                'drop' => $data['drop'] ?? 0,
                'casbon' => $data['casbon'] ?? 0,
                'aut' => $data['aut'] ?? 0,
                'transp' => $data['transp'] ?? 0,
                'kendaraan' => $data['kendaraan'] ?? 0,
                'foto_casbon' => $data['foto_casbon'] ?? null,
                'foto_casbon_name' => $data['foto_casbon_name'] ?? '',
                'reported_saldo_akhir' => $data['reported_saldo_akhir'] ?? null,
                'pakai_note' => $data['pakai_note'] ?? '',
                'final' => (bool) ($data['final'] ?? false),
            ]
        );

        $this->calcService->recalculate($resort->id);
        $record->refresh();
        $kasSync = $this->calcService->syncCasbonToKas($record, $user->name);

        return response()->json([
            'data' => $record->toFrontendArray(),
            'kasSyncStatus' => $kasSync,
        ], 201);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $user = $request->user();
        $record = RekapRecord::findOrFail($id);

        if (!$user->isSuperAdmin() && ($user->branch_id !== $record->branch_id || !$user->isAdminStaff())) {
            return response()->json(['message' => 'Tidak diizinkan menghapus rekap ini.'], 403);
        }

        if ($record->final && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Rekap yang sudah final hanya bisa dihapus Super Admin.'], 403);
        }

        $resortId = $record->resort_id;
        $record->delete();
        $this->calcService->recalculate($resortId);

        return response()->json(['ok' => true]);
    }

    public function recalculate(Request $request): JsonResponse
    {
        if (!$request->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Hanya Super Admin yang dapat menghitung ulang seluruh data.'], 403);
        }

        $this->calcService->recalculate();
        return response()->json(['ok' => true, 'formulaVersion' => SaldoConfig::first()?->formula_version ?? 4]);
    }
}
