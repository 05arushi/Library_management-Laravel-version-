<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favouritebook extends Model
{
    protected $table = 'favourite';
    protected $primaryKey = 'id';

    protected $fillable = [
        'student_id',
        'book_id',
    ];
}
