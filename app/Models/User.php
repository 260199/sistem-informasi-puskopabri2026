<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'name', 'username', 'email', 'password',
        'role', 'branch_id', 'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'Super Admin';
    }

    public function isPimpinan(): bool
    {
        return $this->role === 'Pimpinan';
    }

    public function isKepalaCabang(): bool
    {
        return $this->role === 'Kepala Cabang';
    }

    public function isAdminStaff(): bool
    {
        return $this->role === 'Admin Staff';
    }

    public function canAccessAllBranches(): bool
    {
        return $this->isSuperAdmin() || $this->isPimpinan();
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role,
            'branchId' => $this->branch_id,
            'status' => $this->status,
        ];
    }
}
