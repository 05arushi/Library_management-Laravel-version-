<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SemController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\SubController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AllotbookController;
use App\Http\Controllers\emailController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\BookissueController;
use App\Http\Controllers\ApiController;
use Illuminate\Validation\Rules\Email;

Route::get('/',[UserController::class, 'index']);
Route::get('/login',[UserController::class, 'index']);
Route::post('/login',[UserController::class, 'login']);
Route::get  ('/signup',[UserController::class, 'viewsign']);
Route::post('/signup',[UserController::class, 'store']);

//Route::get  ('/userlogin',[UserController::class, 'viewuserlogin']);
//Route::post  ('/userlogin',[UserController::class, 'userlogin']);

Route::get('/changepass',[UserController::class, 'pwdchange']);
Route::post('/verifypsw',[UserController::class, 'updatepsw']);

Route::get('/home',[UserController::class, 'home']);
Route::get('/myprofile',[UserController::class, 'show']);
Route::get('/logout',[UserController::class, 'index']);
Route::post('/myprofile',[UserController::class, 'update']);
Route::get('/showchartvalue',[UserController::class, 'getbooksdet']);

//route of addcategory data
Route::get('/addcategory',[CatController::class, 'addcategory']);
Route::post('/categorydata',[CatController::class, 'showmodel']);
Route::post('/altercategorydata',[CatController::class, 'store']);
Route::post('/delcategorydata',[CatController::class, 'delcategorydata']);

//route of addcourse data
Route::get('/addcourse',[CourseController::class,'addcourse']);
Route::post('/addcoursemodel',[CourseController::class,'getcoursemodeldata']);
Route::post('/addcoursedata',[CourseController::class,'insertdata']);
Route::post('/delcoursedata',[CourseController::class,'deletedata']);

//route for semester addsemmodel
Route::get('/addsem',[SemController::class,'addsem']);
Route::post('/addsemmodel',[SemController::class,'getsemmodel']);
Route::get('/getdynamicsem', [SemController::class, 'dynamicsem']);
Route::post('/addsemdrop',[SemController::class,'dynamicdrop']);
Route::post('/addsemesterdata',[SemController::class,'insertdata']);
Route::post('/delsemdata',[SemController::class,'deletedata']);

//route for subjects showdynamicsem
Route::get('/addsubject',[SubController::class,'addsubject']);
Route::post('/showsubmodel',[SubController::class,'getsubjectmodel']);
Route::post('/addsubdata',[SubController::class,'insertupdate']);
Route::post('/delsubjectdata',[SubController::class,'deletedata']);

//route for books
Route::get('/addbook',[BookController::class,'addbook']);
Route::post('/showbookdetails',[BookController::class,'bookdetails']);
Route::post('/showbookmodel',[BookController::class,'getbookmodel']);
Route::get('/booksemoptions',[BookController::class,'dynamicsem1']);
Route::get('/bookcatoptions',[BookController::class,'dynamiccat1']);
Route::get('/booksuboptions',[BookController::class,'dynamicsubject1']);
Route::post('/addbookdata',[BookController::class,'insertbookdata']);
Route::post('/delbookdata',[BookController::class,'deletedata']);
Route::post('/addtocart',[BookController::class,'addtocart']);
Route::post('/deletefromcart',[BookController::class,'removefromcart']);
Route::post('/showcartcount',[BookController::class,'cartcount']);
Route::post('/datasuggestion',[BookController::class,'getsuggestion']);
Route::post('/addtofav',[BookController::class,'addtofav']);
Route::post('/removefromfav',[BookController::class,'removefromfav']);
Route::get('/viewcartpage',[BookController::class,'viewcartpage']);

//favourite books
Route::get('/favouritebooks',[BookController::class,'favbooks']);

//bookissue request controller
Route::post('/issuerequest',[BookissueController::class,'issuerequest']);
Route::get('/requestbook',[BookissueController::class,'bookrequest']);
Route::post('/approvereq',[BookissueController::class,'approvereq']);
Route::post('/cancelreq',[BookissueController::class,'cancelreq']);
Route::post('/reqbookdetails',[BookissueController::class,'requestedbook']);
Route::post('/shownotifycount',[BookissueController::class,'notifycount']);
Route::post('/markread',[BookissueController::class,'makread']);
Route::get('/viewnotify',[BookissueController::class,'viewnotify']);
Route::post('/deletenotif',[BookissueController::class,'deletenotif']);
Route::get('/issuedbook',[BookissueController::class,'issueedbook']);
Route::post('/returnbook',[BookissueController::class,'returnbook']);
Route::post('/studentbk',[BookissueController::class,'studentbook']);
Route::post('/withdrawreq',[BookissueController::class,'withdrawreq']);


//route for student
Route::get('/addstudent',[StudentController::class,'addstudent']);
Route::post('/addstudentmodel',[StudentController::class,'showmodel']);
Route::post('/addstudentid',[StudentController::class,'getstudid']);
Route::post('/addstudentdata',[StudentController::class,'insertupdatedata']);
Route::post('/delstudata',[StudentController::class,'deletedata']);
Route::get('/studprofile',[StudentController::class, 'show']);
Route::post('/reqpswlink',[StudentController::class,'requestlink']);

//route for alloted books
Route::get('/allotedbook',[AllotbookController::class,'allotedbook']);

//route for staff
Route::get('/addstaff',[StaffController::class,'addstaff']); 
Route::post('/addstaffmodel',[StaffController::class,'showmodel']);
Route::post('/addstaffdata',[StaffController::class,'insertupdatedata']);
Route::post('/delstfdata',[StaffController::class,'deletedata']);



