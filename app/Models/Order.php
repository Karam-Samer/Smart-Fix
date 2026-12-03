<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Notifications\Notifiable;

class Order extends Authenticable implements MustVerifyEmail
{
    public function client()
    {
        return $this->belongsTo(Client::class);
    }


    public function fixer()
    {
        return $this->belongsTo(Fixer::class);
    }
}
