<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\BorrowingRenewal;

class Borrowing extends Model
{
    protected $table = 'borrowing';

    protected $primaryKey = 'borrowing_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'item_id',
        'copy_id',
        'borrow_date',
        'due_date',
        'return_date',
        'borrowing_status',
    ];

    // Borrowing belongs to a library user
    public function libraryUser()
    {
        return $this->belongsTo(
            LibraryUser::class,
            'user_id',
            'user_id'
        );
    }

    // Borrowing belongs to a book
    public function book()
    {
        return $this->belongsTo(
            Book::class,
            'item_id',
            'item_id'
        );
    }

    // Borrowing belongs to a physical book copy
    public function bookCopy()
    {
        return $this->belongsTo(
            BookCopy::class,
            'copy_id',
            'copy_id'
        );
    }

    public function renewals()
    {
        return $this->hasMany(
            BorrowingRenewal::class,
            'borrowing_id',
            'borrowing_id'
        );
    }
}
