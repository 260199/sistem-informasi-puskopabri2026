<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaldoConfig extends Model
{
    protected $fillable = ['fiscal_year', 'cutoff_date', 'allow_staff_edit', 'formula_version'];

    protected function casts(): array
    {
        return [
            'cutoff_date' => 'date:Y-m-d',
            'allow_staff_edit' => 'boolean',
            'formula_version' => 'integer',
        ];
    }
}
