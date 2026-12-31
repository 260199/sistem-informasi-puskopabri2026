<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaldoAuditLog extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'target', 'from_value', 'to_value', 'by_name', 'logged_at'];

    protected function casts(): array
    {
        return [
            'from_value' => 'float',
            'to_value' => 'float',
            'logged_at' => 'datetime',
        ];
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'target' => $this->target,
            'from' => (float) $this->from_value,
            'to' => (float) $this->to_value,
            'by' => $this->by_name,
            'at' => $this->logged_at?->toISOString(),
        ];
    }
}
