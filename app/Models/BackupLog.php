<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'action', 'filename', 'size_bytes', 'by_name', 'logged_at'];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'logged_at' => 'datetime',
        ];
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'timestamp' => $this->logged_at?->toISOString(),
            'action' => $this->action,
            'filename' => $this->filename ?? '-',
            'sizeBytes' => (int) $this->size_bytes,
            'by' => $this->by_name ?? 'Super Admin',
        ];
    }
}
