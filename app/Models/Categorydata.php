<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorydata extends Model
{
    protected $table = 'categorytb';
    protected $primaryKey = 'id';

    protected $fillable = [
        'catname',
        'catabb',
    ];
}
