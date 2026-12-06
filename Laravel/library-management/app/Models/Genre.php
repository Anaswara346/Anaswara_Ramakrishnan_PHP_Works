<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 'genre';

    protected $primaryKey = 'genre_id';

    public $timestamps = false;

    protected $fillable = [
        'genre_name',
        'parent_genre_id',
    ];

    // Parent genre 
    public function parent()
    {
        return $this->belongsTo(
            Genre::class,
            'parent_genre_id',
            'genre_id'
        );
    }

    // Child genres
    public function children()
    {
        return $this->hasMany(
            Genre::class,
            'parent_genre_id',
            'genre_id'
        );
    }
}
