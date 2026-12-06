<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $table = 'fee';

    protected $primaryKey = 'fee_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'borrowing_id',
        'fee_type',
        'amount',
        'fee_date',
        'paid',
        'payment_date',
    ];

    // Fee belongs to a library user
    public function libraryUser()
    {
        return $this->belongsTo(
            LibraryUser::class,
            'user_id',
            'user_id'
        );
    }

    // Fee belongs to a borrowing record
    public function borrowing()
    {
        return $this->belongsTo(
            Borrowing::class,
            'borrowing_id',
            'borrowing_id'
        );
    }
}
