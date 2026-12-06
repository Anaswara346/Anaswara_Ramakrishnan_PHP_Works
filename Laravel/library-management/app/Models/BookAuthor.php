<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookAuthor extends Model
{
    protected $table = 'book_author';

    public $timestamps = false;

    protected $fillable = [
        'item_id',
        'author_id'
    ];

}
