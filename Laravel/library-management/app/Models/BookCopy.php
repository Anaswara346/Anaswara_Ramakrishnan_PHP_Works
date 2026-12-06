<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Book;

class BookCopy extends Model
{
    protected $table = 'book_copy';

    protected $primaryKey = 'copy_id';

    public $timestamps = false;

    protected $fillable = [
        'item_id',
        'copy_status',
        'date_added',
    ];

    public function book()
    {
        return $this->belongsTo(
            Book::class,
            'item_id',
            'item_id'
        );
    }
}
