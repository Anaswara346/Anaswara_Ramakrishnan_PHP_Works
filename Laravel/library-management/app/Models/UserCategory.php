<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCategory extends Model
{
    protected $table = 'user_category';

    protected $primaryKey = 'category_id';

    public $timestamps = false;

    protected $fillable = [
        'category_name',
        'max_items',
        'loan_days',
        'late_fee_per_day',
    ];

    // A category can have multiple library users
    public function libraryUsers()
    {
        return $this->hasMany(
            LibraryUser::class,
            'category_id',
            'category_id'
        );
    }
}
