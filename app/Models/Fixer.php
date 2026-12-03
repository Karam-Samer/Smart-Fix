<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticable;

class Fixer extends Authenticable
{

    protected $hidden = [
        'password',
    ];

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'online',
        'is_banned',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
