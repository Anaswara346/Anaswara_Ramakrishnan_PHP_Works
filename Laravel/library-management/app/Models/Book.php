<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $table = 'book';

    protected $primaryKey = 'item_id';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'publication_year',
        'isbn',
        'physical_format',
        'genre_id',
        'description',
        'price',
    ];

    // A book belongs to one genre
    public function genre(): BelongsTo
    {
        return $this->belongsTo(
            Genre::class,
            'genre_id',
            'genre_id'
        );
    }

    // A book can have multiple authors
    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(
            Author::class,
            'book_author',
            'item_id',
            'author_id',
            'item_id',
            'author_id'
        );
    }

    // A book can have multiple physical copies
    public function copies(): HasMany
    {
        return $this->hasMany(
            BookCopy::class,
            'item_id',
            'item_id'
        );
    }
}
