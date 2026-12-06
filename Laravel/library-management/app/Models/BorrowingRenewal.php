<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowingRenewal extends Model
{
    protected $table = 'borrowing_renewal';

    protected $primaryKey = 'renewal_id';

    public $timestamps = false;

    protected $fillable = [
        'borrowing_id',
        'previous_due_date',
        'new_due_date',
        'renewed_at',
    ];

    // A renewal belongs to a borrowing record
    public function borrowing()
    {
        return $this->belongsTo(
            Borrowing::class,
            'borrowing_id',
            'borrowing_id'
        );
    }
}
