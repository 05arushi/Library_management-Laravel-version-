<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notification';
    protected $primaryKey = 'id';

    protected $fillable = [
        'student_id',
        'admin_id',
        'is_read',
        'notify_header',
        'notify_body',
    ];
}
