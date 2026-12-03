<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'studentid';

    protected $fillable = [
        'fullname',
        'email',
        'contact',
        'course',
    ];
}
