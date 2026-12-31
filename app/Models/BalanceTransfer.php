<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BalanceTransfer extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'branch_id', 'from_resort_id', 'to_resort_id',
        'amount', 'reason', 'transferred_by', 'transferred_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'transferred_at' => 'datetime',
        ];
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'branchId' => $this->branch_id,
            'fromResortId' => $this->from_resort_id,
            'toResortId' => $this->to_resort_id,
            'amount' => (float) $this->amount,
            'reason' => $this->reason ?? '',
            'transferredBy' => $this->transferred_by ?? '',
            'transferredAt' => $this->transferred_at?->toISOString(),
        ];
    }
}
