<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'author';

    protected $primaryKey = 'author_id';
    
    public $timestamps = false;

    protected $fillable = [
        'author_name',
        'biography',
        'birth_date',
        'death_date',
    ];

    public function books()
    {
        return $this->belongsToMany(
            Book::class,
            'book_author',
            'author_id',
            'item_id',
            'author_id',
            'item_id'
        );
    }
    
}
