<?php

namespace App\Models;

use App\Models\User;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'related_user_id',
        'type',
        'amount',
        'balance_after'
    ];

    public function relatedUser()
    {
        return $this->belongsTo(User::class, 'related_user_id');
    }
}
