<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addtocart extends Model
{
    protected $table = 'addcart';
    protected $primaryKey = 'id';

    protected $fillable = [
        'student_id',
        'book_id',
    ];
}
