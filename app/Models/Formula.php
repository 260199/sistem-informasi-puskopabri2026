<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formula extends Model
{
    public $incrementing = false;
    protected $primaryKey = 'key';
    protected $keyType = 'string';

    protected $fillable = ['key', 'no', 'label', 'expr', 'format', 'desc'];

    protected function casts(): array
    {
        return ['no' => 'integer'];
    }

    public function toFrontendArray(): array
    {
        return [
            'key' => $this->key,
            'no' => (int) $this->no,
            'label' => $this->label,
            'expr' => $this->expr,
            'format' => $this->format,
            'desc' => $this->desc ?? '',
        ];
    }
}
