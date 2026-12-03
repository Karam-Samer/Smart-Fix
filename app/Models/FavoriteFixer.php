<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Notifications\Notifiable;

class FavoriteFixer extends Authenticable implements MustVerifyEmail
{
    use Notifiable;
    
    protected $guarded = [
        'created_at',
        'updated_at',
    ];
}
