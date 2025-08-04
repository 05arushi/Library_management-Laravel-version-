<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AllotbookController extends Controller
{
    public function allotedbook(){

        $data = DB::table('issuerequest')
        ->where('issuerequest.status','=',1)
        ->join('book', 'book.id', '=', 'issuerequest.book_id')  
        ->join('usertb', 'usertb.id', '=', 'issuerequest.student_id') 
        ->join('coursetb', 'coursetb.id', '=', 'book.book_course')  
        ->join('categorytb', 'categorytb.id', '=', 'book.book_category')
        ->select(
            'issuerequest.id', 
            'book.book_name', 
            'book.book_quantity', 
            'usertb.enrollment_id',
            'coursetb.course_name',
            'categorytb.catname'
        )
        ->get();

        return view('allotedbook',compact('data'));
    }
}
