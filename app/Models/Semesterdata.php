<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semesterdata extends Model
{
    protected $table = 'semestertb';
    protected $primaryKey = 'id';

    protected $fillable = [
        'semester_num',
        'course_id',
        'maxcat',
        'category_ids',
    ];
}
