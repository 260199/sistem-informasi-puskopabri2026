<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resort extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'branch_id', 'number', 'name', 'officer', 'initial_balance',
        'status', 'na', 'deactivated_at', 'deactivated_by', 'deactivated_reason',
        'transferred_to_resort_id', 'transferred_amount', 'transferred_at', 'balance_locked',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'initial_balance' => 'float',
            'transferred_amount' => 'float',
            'balance_locked' => 'boolean',
            'deactivated_at' => 'datetime',
            'transferred_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function records(): HasMany
    {
        return $this->hasMany(RekapRecord::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'branchId' => $this->branch_id,
            'number' => (int) $this->number,
            'name' => $this->name,
            'officer' => $this->officer ?? '',
            'initialBalance' => (float) $this->initial_balance,
            'status' => $this->status,
            'na' => $this->na,
            'deactivatedAt' => $this->deactivated_at?->toISOString(),
            'deactivatedBy' => $this->deactivated_by,
            'deactivatedReason' => $this->deactivated_reason ?? '',
            'transferredToResortId' => $this->transferred_to_resort_id,
            'transferredAmount' => (float) $this->transferred_amount,
            'transferredAt' => $this->transferred_at?->toISOString(),
            'balanceLocked' => (bool) $this->balance_locked,
        ];
    }
}
