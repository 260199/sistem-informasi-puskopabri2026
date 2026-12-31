<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\CashTransaction;
use App\Models\Formula;
use App\Models\Resort;
use App\Models\User;
use App\Services\RekapCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    public function branches(Request $request): JsonResponse
    {
        return response()->json([
            'data' => Branch::orderByDesc('is_headquarters')->orderBy('code')->get()
                ->map(fn (Branch $b) => $b->toFrontendArray())->values(),
        ]);
    }

    public function resorts(Request $request): JsonResponse
    {
        $user = $request->user();
        $q = Resort::orderBy('branch_id')->orderBy('number');
        if ($user && !$user->canAccessAllBranches()) {
            $q->where('branch_id', $user->branch_id);
        }
        return response()->json(['data' => $q->get()->map(fn (Resort $r) => $r->toFrontendArray())->values()]);
    }

    public function cashTransactions(Request $request): JsonResponse
    {
        $user = $request->user();
        $q = CashTransaction::orderByDesc('tanggal')->orderByDesc('created_at');
        if (!$user->canAccessAllBranches()) {
            $q->where('branch_id', $user->branch_id);
        }
        return response()->json(['data' => $q->get()->map(fn (CashTransaction $c) => $c->toFrontendArray())->values()]);
    }

    public function storeCashTransaction(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSuperAdmin() && !$user->isAdminStaff()) {
            return response()->json(['message' => 'Tidak memiliki akses menulis Kas Kantor.'], 403);
        }

        $data = $request->validate([
            'id' => ['nullable', 'string', 'max:64'],
            'branchId' => ['required', 'string', 'exists:branches,id'],
            'tanggal' => ['required', 'date'],
            'type' => ['required', 'in:masuk,keluar'],
            'category' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        if (!$user->canAccessAllBranches() && $data['branchId'] !== $user->branch_id) {
            return response()->json(['message' => 'Akses ditolak untuk cabang lain.'], 403);
        }

        $tx = CashTransaction::updateOrCreate(
            ['id' => $data['id'] ?? ('kas-'.Str::lower(Str::random(10)))],
            [
                'source_type' => 'manual',
                'branch_id' => $data['branchId'],
                'tanggal' => $data['tanggal'],
                'type' => $data['type'],
                'category' => $data['category'],
                'amount' => $data['amount'],
                'description' => $data['description'] ?? '',
                'created_by' => $user->name,
                'user_id' => $user->id,
            ]
        );

        return response()->json(['data' => $tx->toFrontendArray()], 201);
    }

    public function formulas(): JsonResponse
    {
        return response()->json([
            'data' => Formula::orderBy('no')->get()->map(fn (Formula $f) => $f->toFrontendArray())->values(),
        ]);
    }

    public function updateFormula(Request $request, string $key, RekapCalculationService $calcService): JsonResponse
    {
        if (!$request->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Hanya Super Admin yang dapat mengubah rumus.'], 403);
        }

        $formula = Formula::findOrFail($key);
        $data = $request->validate([
            'label' => ['sometimes', 'string', 'max:120'],
            'expr' => ['sometimes', 'string', 'max:500'],
            'format' => ['sometimes', 'in:rupiah,percent'],
            'desc' => ['nullable', 'string'],
        ]);
        $formula->update($data);
        $calcService->recalculate();

        return response()->json(['data' => $formula->toFrontendArray()]);
    }

    public function users(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user->isSuperAdmin() && !$user->isPimpinan()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        return response()->json([
            'data' => User::orderBy('id')->get()->map(fn (User $u) => $u->toFrontendArray())->values(),
        ]);
    }

    public function storeUser(Request $request): JsonResponse
    {
        if (!$request->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Hanya Super Admin yang dapat mengelola pengguna.'], 403);
        }

        $data = $request->validate([
            'id' => ['nullable', 'string', 'max:64'],
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'password' => ['nullable', 'string', 'min:4'],
            'role' => ['required', 'in:Super Admin,Pimpinan,Kepala Cabang,Admin Staff'],
            'branchId' => ['nullable', 'string', 'exists:branches,id'],
            'status' => ['nullable', 'in:Aktif,Nonaktif'],
        ]);

        $id = $data['id'] ?? ('u-'.Str::lower(Str::random(8)));
        $existing = User::find($id);

        $attrs = [
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?? ($existing?->email),
            'role' => $data['role'],
            'branch_id' => $data['branchId'] ?? null,
            'status' => $data['status'] ?? 'Aktif',
        ];

        if (!empty($data['password'])) {
            $attrs['password'] = Hash::make($data['password']);
        } elseif (!$existing) {
            $attrs['password'] = Hash::make(Str::random(16));
        }

        $user = User::updateOrCreate(['id' => $id], $attrs);

        return response()->json(['data' => $user->toFrontendArray()], 201);
    }
}
