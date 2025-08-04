<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;


    Route::post('/logindata',[ApiController::class, 'login']);
    Route::post('/signup',[ApiController::class, 'signup']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/showdata',[ApiController::class, 'showUser']);
        Route::get('/pdata',[ApiController::class, 'show']);
        Route::get('/homedata',[ApiController::class, 'home']);
        Route::get('/showchartvaluedata',[ApiController::class, 'getbooksdet']);
        Route::get('/changepassdata',[ApiController::class, 'pwdchange']);
        Route::get('/allotedbookdata',[ApiController::class,'allotedbook']);
        Route::post('/showcartcount',[ApiController::class,'cartcount']);
        Route::post('/shownotifycount',[ApiController::class,'notifycount']);

        //update myprofile
        
        Route::post('/myprofile',[ApiController::class, 'updateprofile']);
        
        Route::post('/reqpswlink',[ApiController::class,'requestlink']);

        //notification page
        Route::post('/deletenotif',[ApiController::class,'deletenotif']);
        Route::post('/markread',[ApiController::class,'markread']);

        //cartpage
        Route::get('/viewcartpage',[ApiController::class,'viewcartpage']);
        Route::post('/deletefromcart',[ApiController::class,'removefromcart']);
        
        //allotedbookdata
        Route::get('/addbookdatar',[ApiController::class,'addbook']);
        Route::get('/booksemoptionsdata',[ApiController::class,'dynamicsem1']);
        Route::post('/reqbookdata',[ApiController::class,'requestedbook']);
        Route::get('/bookrequest',[ApiController::class,'bookrequests']);

        //category data
        Route::get('/categorydata',[ApiController::class, 'viewcategory']);
        Route::post('/categorydet',[ApiController::class, 'catmodel']);
        Route::post('/altercatdata',[ApiController::class, 'storecat']);
        Route::post('/delcategorydata',[ApiController::class, 'delcategorydata']);

        //subject data
        Route::get('/addsubject',[ApiController::class,'subjectdata']);
        Route::post('/subjectmodel',[ApiController::class,'getsubjectmodel']);
        Route::post('/addsubdata',[ApiController::class,'updatesubject']);
        Route::post('/delsubjectdata',[ApiController::class,'deletesub']);

        //coursedata
        Route::get('/courses',[ApiController::class,'coursedata']);
        Route::post('/coursemodel',[ApiController::class,'getcoursemodel']);
        Route::post('/addcoursedata',[ApiController::class,'updatecoursedata']);
        Route::post('/delcoursedata',[ApiController::class,'deletecourse']);

        //Semester data
        Route::get('/semesterdata',[ApiController::class,'semdata']);
        Route::post('/delsemdata',[ApiController::class,'deletesem']); 
        Route::post('/addsemmodel',[ApiController::class,'getsemmodel']);
        Route::post('/getsem',[ApiController::class,'dynamicsem']);
        Route::post('/addsemdata',[ApiController::class,'insertsemdata']);
        Route::post('/adddynamicsem',[ApiController::class,'dynamicdrop']);

        //student data
        Route::get('/getstudentdet',[ApiController::class,'getstudentdata']);
        Route::post('/addstudentmodel',[ApiController::class,'showstudentmodel']);
        Route::post('/addstudentid',[ApiController::class,'getstudid']);
        Route::post('/addstudentdata',[ApiController::class,'insertupdatestudata']);
        Route::post('/delstudata',[ApiController::class,'deletestudata']);

        //staff data
        Route::get('/viewstaffdet',[ApiController::class,'addstaff']);
        Route::post('/addstaffmodel',[ApiController::class,'showstaffmodel']);
        Route::post('/delstfdata',[ApiController::class,'deletestfdata']);
        Route::post('/addstaffdata',[ApiController::class,'insertupdatestfdata']);

        //book data
        Route::get('/getbookdet',[ApiController::class,'showbook']);
        Route::post('/showbookdetails',[ApiController::class,'bookdetails']);
        Route::post('/delbookdata',[ApiController::class,'deletedata']);
        Route::post('/showbookmodel',[ApiController::class,'getbookmodel']);
        Route::get('/booksemoptions',[ApiController::class,'dynamicsem1']);
        Route::get('/bookcatoptions',[ApiController::class,'dynamiccat1']);
        Route::get('/booksuboptions',[ApiController::class,'dynamicsubject1']);
        Route::post('/addbookdata',[ApiController::class,'insertbookdata']);
        Route::post('/returnbook',[ApiController::class,'returnbook']);
        Route::post('/reqbookdetails',[ApiController::class,'reqbookdet']);

        
        Route::post('/approvereq',[ApiController::class,'approvereq']);
        Route::post('/cancelreq',[ApiController::class,'cancelreq']);

        Route::post('/datasuggestion',[ApiController::class,'getsuggestion']);

        //student book functions
        Route::post('/issuerequest',[ApiController::class,'issuerequest']);
        Route::post('/addtofav',[ApiController::class,'addtofav']);
        Route::post('/addtocart',[ApiController::class,'addtocart']);
        Route::get('/favbkpage',[ApiController::class,'favbooks']);
        Route::post('/removefromfav',[ApiController::class,'removefromfav']);
        Route::get('/issuedbook',[ApiController::class,'issueedbook']);
        Route::get('/stdbkrequest',[ApiController::class,'stdbookrequest']);
        Route::post('/withdrawreq',[ApiController::class,'withdrawreq']);
        Route::post('/studentbk',[ApiController::class,'studentbook']);
        
        //messages
        Route::post('/messages',[ApiController::class,'storemsg']);

        //logout
        // Route::post('/logout',[ApiController::class,'logout']);

    });

    //for the chatbot
    Route::get('/getallLibrarian',[ApiController::class, 'selectLib']);


    Route::post('/changepass',[ApiController::class, 'pwdchange']);
    Route::post('/verifypsw',[ApiController::class, 'updatepsw']);
    Route::get('/logindata',[ApiController::class, 'login'])->name('login');


    