<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // $fillable - specifies which model attributes are allowed to be assigned in bulk
    protected $fillable = [
        'title',
        'description',
        'priority',
        'due_date',
        'is_completed',
    ];
}
