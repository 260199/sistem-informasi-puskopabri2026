<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeadOffice extends Model
{
    protected $fillable = [
        'app_name', 'app_tagline', 'name', 'location',
        'address', 'phone', 'email', 'leader', 'established',
    ];

    public function toFrontendArray(): array
    {
        return [
            'appName' => $this->app_name,
            'appTagline' => $this->app_tagline,
            'name' => $this->name,
            'location' => $this->location,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'leader' => $this->leader,
            'established' => $this->established,
        ];
    }
}
