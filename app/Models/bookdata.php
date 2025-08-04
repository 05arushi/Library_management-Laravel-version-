<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bookdata extends Model
{
    protected $table = 'book';
    protected $primaryKey = 'id';

    protected $fillable = [
        'book_name',
        'book_course',
        'book_category',
        'book_subject',
        'book_sem',
        'book_pub',
        'book_author',
        'book_quantity',
        'book_img',
    ];
}
