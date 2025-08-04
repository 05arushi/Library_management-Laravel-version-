<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subjectdata extends Model
{
    protected $table = 'subject';
    protected $primaryKey = 'id';

    protected $fillable = [
        'cat_id',
        'sub_name',
    ];
}
