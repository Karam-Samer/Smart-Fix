<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticable;

class Client extends Authenticable
{

    protected $hidden = [
        'password',
    ];

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
