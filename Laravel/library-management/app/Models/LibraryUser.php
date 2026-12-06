<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryUser extends Model
{
    protected $table = 'library_user';

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = [
        'user_name',
        'email',
        'phone',
        'category_id',
        'account_status',
    ];

    // A library user belongs to a user category
    public function category()
    {
        return $this->belongsTo(
            UserCategory::class,
            'category_id',
            'category_id'
        );
    }

    // A library user can have multiple borrowings
    public function borrowings()
    {
        return $this->hasMany(
            Borrowing::class,
            'user_id',
            'user_id'
        );
    }

    // A library user can have multiple fees
    public function fees()
    {
        return $this->hasMany(
            Fee::class,
            'user_id',
            'user_id'
        );
    }
}
