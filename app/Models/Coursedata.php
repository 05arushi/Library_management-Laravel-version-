<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coursedata extends Model
{
    protected $table = 'coursetb';
    protected $primaryKey = 'id';

    protected $fillable = [
        'course_name',
        'course_abb',
        'total_sem',
    ];
}
