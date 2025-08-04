<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Userdata extends Authenticatable
{
    use HasFactory, Notifiable,HasApiTokens;
    protected $table = 'usertb';
    protected $primaryKey = 'id';

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'phone_no',
        'username',
        'email',
        'password',
        'role',
        'status',
        'position',
        'course_id',
        'enrollment_id',
        'token',
    ];
}
