<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studentdata extends Model
{
    protected $table = 'studentdata';
    protected $primaryKey = 'id';

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'course_id',
        'phone_no',
        'student_mail',
        'status',
        'enrollment_id',
        'password',
        'token',
    ];
}
