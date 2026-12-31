<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekapRecord extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'user_id', 'branch_id', 'resort_id', 'tanggal',
        'anggota_lama', 'anggota_baru', 'total_auth',
        'target', 'stort', 'drop', 'casbon', 'aut', 'transp', 'kendaraan',
        'foto_casbon', 'foto_casbon_name', 'reported_saldo_akhir',
        'pakai_note', 'final',
        'simp', 'adm', 'drop_120', 'jml', 'jml2', 'tunai',
        'saldo_harian', 'persen', 'drop_berjalan', 'storting_berjalan',
        'persen_2', 'casbon_pakai', 'saldo_akhir', 'saldo_akhir_pimpinan',
        'calc_values',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'anggota_lama' => 'integer',
            'anggota_baru' => 'integer',
            'total_auth' => 'integer',
            'target' => 'float',
            'stort' => 'float',
            'drop' => 'float',
            'casbon' => 'float',
            'aut' => 'float',
            'transp' => 'float',
            'kendaraan' => 'float',
            'reported_saldo_akhir' => 'float',
            'final' => 'boolean',
            'simp' => 'float',
            'adm' => 'float',
            'drop_120' => 'float',
            'jml' => 'float',
            'jml2' => 'float',
            'tunai' => 'float',
            'saldo_harian' => 'float',
            'persen' => 'float',
            'drop_berjalan' => 'float',
            'storting_berjalan' => 'float',
            'persen_2' => 'float',
            'casbon_pakai' => 'float',
            'saldo_akhir' => 'float',
            'saldo_akhir_pimpinan' => 'float',
            'calc_values' => 'array',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function resort(): BelongsTo
    {
        return $this->belongsTo(Resort::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'userId' => $this->user_id,
            'branchId' => $this->branch_id,
            'resortId' => $this->resort_id,
            'tanggal' => $this->tanggal?->format('Y-m-d'),
            'anggota_lama' => (int) $this->anggota_lama,
            'anggota_baru' => (int) $this->anggota_baru,
            'total_auth' => (int) $this->total_auth,
            'target' => (float) $this->target,
            'stort' => (float) $this->stort,
            'drop' => (float) $this->drop,
            'casbon' => (float) $this->casbon,
            'aut' => (float) $this->aut,
            'transp' => (float) $this->transp,
            'kendaraan' => (float) $this->kendaraan,
            'foto_casbon' => $this->foto_casbon,
            'foto_casbon_name' => $this->foto_casbon_name ?? '',
            'reported_saldo_akhir' => $this->reported_saldo_akhir,
            'pakai_note' => $this->pakai_note ?? '',
            'final' => (bool) $this->final,
            'calc' => $this->calc_values ?? [
                'simp' => (float) $this->simp,
                'adm' => (float) $this->adm,
                'drop_120' => (float) $this->drop_120,
                'jml' => (float) $this->jml,
                'jml2' => (float) $this->jml2,
                'tunai' => (float) $this->tunai,
                'saldo_harian' => (float) $this->saldo_harian,
                'persen' => (float) $this->persen,
                'drop_berjalan' => (float) $this->drop_berjalan,
                'storting_berjalan' => (float) $this->storting_berjalan,
                'persen_2' => (float) $this->persen_2,
                'casbon_pakai' => (float) $this->casbon_pakai,
                'saldo_akhir' => (float) $this->saldo_akhir,
                'saldo_akhir_pimpinan' => (float) $this->saldo_akhir_pimpinan,
            ],
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
