<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Notifications\Notifiable;

class SystemMoneyTransaction extends Authenticable implements MustVerifyEmail
{
    protected $table = 'system_money_transactions';

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_sender_id');
    }

    public function receiver()
    {
        return $this->morphTo('receiver');
    }
}
