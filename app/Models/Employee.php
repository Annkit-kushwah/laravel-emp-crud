<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
        protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'image',
        'status',
        'date_of_birth',
    ];
}
