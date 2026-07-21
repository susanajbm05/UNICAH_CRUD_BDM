<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'position_id',
        'user_id',
        'dni',
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'birth_date',
        'salary',
        'status'
    ];
}
