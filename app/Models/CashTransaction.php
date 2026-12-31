<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashTransaction extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'source_rekap_id', 'source_type', 'branch_id',
        'tanggal', 'type', 'category', 'amount',
        'description', 'created_by', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'amount' => 'float',
        ];
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'sourceRekapId' => $this->source_rekap_id,
            'sourceType' => $this->source_type,
            'branchId' => $this->branch_id,
            'tanggal' => $this->tanggal?->format('Y-m-d'),
            'type' => $this->type,
            'category' => $this->category,
            'amount' => (float) $this->amount,
            'description' => $this->description ?? '',
            'createdBy' => $this->created_by ?? '',
            'userId' => $this->user_id,
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
        ];
    }
}
