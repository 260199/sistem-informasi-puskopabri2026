<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'code', 'name', 'city', 'manager',
        'address', 'phone', 'is_headquarters', 'initial_cash_balance',
    ];

    protected function casts(): array
    {
        return [
            'is_headquarters' => 'boolean',
            'initial_cash_balance' => 'float',
        ];
    }

    public function resorts(): HasMany
    {
        return $this->hasMany(Resort::class)->orderBy('number');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function records(): HasMany
    {
        return $this->hasMany(RekapRecord::class);
    }

    public function cashTransactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'city' => $this->city,
            'manager' => $this->manager ?? '',
            'address' => $this->address ?? '',
            'phone' => $this->phone ?? '',
            'isHeadquarters' => (bool) $this->is_headquarters,
            'initialCashBalance' => (float) $this->initial_cash_balance,
        ];
    }
}
