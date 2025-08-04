<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IssueRequest extends Model
{
    protected $table = 'issuerequest';
    protected $primaryKey = 'id';

    protected $fillable = [
        'student_id',
        'book_id',
        'status',
        'days',
        'issue_date',
        'return_date',
        'fine',
    ];
}
