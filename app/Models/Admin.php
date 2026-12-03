<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticable implements MustVerifyEmail
{
    use Notifiable;

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'email_verified_at',
        'online',
        'is_banned',
        'remember_token'
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
