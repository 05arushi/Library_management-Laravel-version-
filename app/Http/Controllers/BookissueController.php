<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IssueRequest;
use App\Models\Addtocart;
use App\Models\bookdata;
use App\Models\Studentdata;
use App\Models\Userdata;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class BookissueController extends Controller
{
    public function issuerequest(Request $request){

        if (count($request->book_id) == 1) {
            $bkavl = bookdata::select('book_quantity')->where('id', '=', $request->book_id[0])->first();
            //dd($bkavl);
            if($request->role == 'student'){
                $isbkcount =  IssueRequest::select('id')->where('student_id','=',$request->stu_id)
                ->where('is_return','!=','1')
                ->count();

                if ($bkavl && $bkavl->book_quantity <= 0 || $isbkcount == 2) {
                    return response()->json(['status' => 'error']);
                }
            }else{
                if($bkavl && $bkavl->book_quantity <= 0 ){
                    return response()->json(['status' => 'error']);
                }
            }
        }
        
        $bookname = $bk_author = $bk_publisher = [];
        $bkcount = count($request->book_id);

        foreach($request->book_id as $bookids){

            $isbkcount =  IssueRequest::select('id')->where('student_id','=',$request->stu_id)
                        ->where('book_id','=',$bookids)
                        ->where('is_return','!=','1')
                        ->count();
                        
            if($isbkcount == 2) continue;
            IssueRequest::create([
                'student_id' => $request->stu_id,
                'book_id' => $bookids,
                'status' => 0,
                'days' => 15,
                'issue_date' => now(),
                ]);

            $bkdet = bookdata::select('book_name','book_author','book_pub')->where('id','=',$bookids)->first();
            $bookname[] = $bkdet->book_name;
            $bk_author[] = $bkdet->book_author;
            $bk_publisher[] = $bkdet->book_pub;

            Addtocart::where('student_id','=',$request->stu_id)
                    ->where('book_id','=',$bookids)->delete();
        }

        if($request->role == 'student'){
             //mailing the admin for the request made by the student
            $usr_det = UserData::select('enrollment_id','first_name','last_name')->whereId($request->stu_id)->first();
            $usr_name =  $usr_det->first_name." ".$usr_det->last_name;
            $mailcontroller = new emailController;
            $mailcontroller->sendadminmail($bookname,$bk_author,$bk_publisher,$usr_name,$usr_det->enrollment_id,$request->role,null);
        }else{
            $usr_det = UserData::select('username','first_name','last_name')->whereId($request->stu_id)->first();
            $usr_name =  $usr_det->first_name." ".$usr_det->last_name;
            $mailcontroller = new emailController;
            $mailcontroller->sendadminmail($bookname,$bk_author,$bk_publisher,$usr_name,$usr_det->username,$request->role ,null);
        }

        //notification for the admin
        $headertxt = $usr_name." Requested for approval";
        $notifybody =$bkcount." books are requested check mail";

        $adminid = Userdata::select('id')->where('role','=',1)->orwhere('role','=',2)->get();

        
        // Notify admin users
        foreach ($adminid as $admin) {
            $notifymsg = Notification::create([
                'admin_id' => $admin->id,
                'notify_header' => $headertxt,
                'notify_body' => $notifybody,
            ]);
        }

        return response()->json(['status'=>'success']);
    }
    
    public function notifycount(Request $request){

        if($request->role == 'admin'){

            $notifys = notification::select([
                'id','notify_header','notify_body'
            ])->where('student_id','=',null)
                ->where('is_read','=',0)->get();

        }else{

            $notifys = notification::select([
                'id','notify_header','notify_body'
            ])->where('admin_id','=',null)
                ->where('student_id','=',$request->id)
                ->where('is_read','=',0)->get();

        }

        if($notifys->isEmpty()){
            $notifytxt = '<a class="dropdown-item border">
                                <div class="icon-btn">
                                    <i class="material-icons">notifications_off</i>
                                </div>
                                <div class="details">
                                    <h6>No notification</h6>
                                    <p>nothing to show</p>
                                </div>
                            </a>';
            return response()->json([
                'notifycount' => 0,
                'notifications' => $notifytxt
            ]);
        }

        $notifycount =  $notifys->count();

        $notifytxt = "";
        foreach ($notifys as $notify) {
            $notifytxt .= '<a class="dropdown-item border" onclick="markread(' . $notify->id . ')">
                                <div class="icon-btn border">
                                    <i class="material-icons">mail</i>
                                </div>
                                <div class="details">
                                    <h6>' . htmlspecialchars($notify->notify_header) . '</h6>
                                    <p>' . htmlspecialchars($notify->notify_body) . '</p>
                                </div>
                            </a>';
        }

        return response()->json([
            'notifycount' => $notifycount,
            'notifications' => $notifytxt
        ]);
    }

    public function makread(Request $request){

        Notification::where('id', '=', $request->notifyid)
            ->update(['is_read' => 1]);

        return back()->with('success');
    }

    public function viewnotify(Request $request){
        
        if($request->session()->get('role') == 'admin'){

            $notifys = notification::select([
                'id','notify_header','notify_body','is_read'
            ])->where('student_id','=',null)->get();


        }else{

            $notifys = notification::select([
                'id','notify_header','notify_body','is_read'
            ])->where('admin_id','=',null)
                ->where('student_id','=',$request->session()->get('id'))->get();

        }

        return view('viewnotification',compact('notifys'));
    }

    public function deletenotif(Request $request){

        $delnot = notification::whereId($request->id)->delete();
        if(!$delnot){
            return response()->json(['status' => 'error']);
        }
        return response()->json(['status' => 'success']);
    }

    public function bookrequest(Request $request){
    
        if($request->session()->get('role') == "admin")
        {
            $data = DB::table('issuerequest')
                ->where('issuerequest.status','=',0)
                ->join('book', 'book.id', '=', 'issuerequest.book_id')  
                ->join('usertb', 'usertb.id', '=', 'issuerequest.student_id') 
                ->join('coursetb', 'coursetb.id', '=', 'book.book_course')  
                ->join('categorytb', 'categorytb.id', '=', 'book.book_category')
                ->select(
                    'issuerequest.id', 
                    'book.book_name', 
                    'book.book_quantity', 
                    'usertb.enrollment_id',
                    'usertb.username',
                    'coursetb.course_name',
                    'categorytb.catname',
                    DB::raw('
                        CASE 
                            WHEN usertb.username IS NOT NULL AND usertb.username != "" THEN usertb.username
                            ELSE usertb.enrollment_id
                        END as usrid
                    ')
                )
                ->get();
        }else{

            $data = DB::table('issuerequest')
            ->where('issuerequest.status','=',0)
            ->where('issuerequest.student_id','=',$request->session()->get('id'))
            ->join('book', 'book.id', '=', 'issuerequest.book_id')  
            ->join('coursetb', 'coursetb.id', '=', 'book.book_course')  
            ->join('categorytb', 'categorytb.id', '=', 'book.book_category')
            ->select(
                'issuerequest.id', 
                'issuerequest.issue_date',
                'book.book_name', 
                'book.book_quantity', 
                'coursetb.course_name',
                'categorytb.catname'
            )
            ->get();
        }
        
        return view('requestbook',compact('data'));
    }

    public function approvereq(Request $request){
       
        $bookname =  $bk_author = $bk_publisher = [];
    
        $bkreq = IssueRequest::whereId($request->reqbk_id)
                ->update([
                    'status' => 1,
                    'issue_date' => now(),
                    'return_date' => now()->addDays(15),
                ]);

            bookdata::whereId($request->bookid)
            ->update([
                'book_quantity' => DB::raw('book_quantity - 1')
            ]);

        $reqbkdet =  IssueRequest::select('student_id','book_id')
                    ->where('id','=',$request->reqbk_id)
                    ->first();

        $bkdet = bookdata::select('book_name','book_author','book_pub')->where('id','=',$reqbkdet->book_id)->first();
            $bookname[] = $bkdet->book_name;
            $bk_author[] = $bkdet->book_author;
            $bk_publisher[] = $bkdet->book_pub;

        $stdet = UserData::select('enrollment_id','first_name','last_name','username')->whereId($reqbkdet->student_id)->first();
        $stud_name =  $stdet->first_name." ".$stdet->last_name;
        if($request->role == 'student'){
            $stud_id = $stdet->enrollment_id;
        }else{
            $stud_id = $stdet->username;
        }

        // mailing the student when request is accepted by the admin
        $mailcontroller = new emailController;
        $mailcontroller->sendstudentmail($bookname,$bk_author,$bk_publisher,$stud_name,$stud_id,$request->role,null);

        //notification for the admin
        $headertxt =" Book Issued";
        $notifybody1 = $bookname[0]." check mail";
        $notifybody2 = $bookname[0]." By you";

        $adminids = Userdata::select('id')->where('role','=',1)->orwhere('role','=',2)->get();

        foreach ( $adminids as $admin) {
            Notification::create([
                'admin_id' => $admin->id,
                'notify_header' => $headertxt,
                'notify_body' => $notifybody2,
            ]);
        }
        
        //notification for the student
         Notification::create([
            'student_id' =>$reqbkdet->student_id,
            'notify_header' => $headertxt,
            'notify_body' => $notifybody1,
        ]);
            
        return back();
    }

    public function cancelreq(Request $request){

        IssueRequest::whereId($request->reqbk_id)
                ->update([
                    'status' => -1,
                ]);

        $reqbkdet =  IssueRequest::select('student_id','book_id')
        ->where('id','=',$request->reqbk_id)
        ->first();

        $bkdet = bookdata::select('book_name','book_author','book_pub')->where('id','=',$reqbkdet->book_id)->first();
            $bookname[] = $bkdet->book_name;
            $bk_author[] = $bkdet->book_author;
            $bk_publisher[] = $bkdet->book_pub;

        $stdet = UserData::select('enrollment_id','first_name','last_name','username')->whereId($reqbkdet->student_id)->first();
        $stud_name =  $stdet->first_name." ".$stdet->last_name;
        if($request->role == 'student'){
            $stud_id = $stdet->enrollment_id;
        }else{
            $stud_id = $stdet->username;
        }

        // mailing the student and admin when request is cancelled by the admin
        $mailcontroller = new emailController;
        $mailcontroller->approvalcancelled($bookname,$bk_author,$bk_publisher,$stud_name,$stud_id,$request->role,null);

        //notification for the admin
        $headertxt ="Cancelled Book Request";
        $notifybody1 = $bookname[0]." check mail";
        $notifybody2 = $bookname[0]." By you";

        $adminids = Userdata::select('id')->where('role','=',1)->orwhere('role','=',2)->get();

        foreach ( $adminids as $admin) {
            Notification::create([
                'admin_id' => $admin->id,
                'notify_header' => $headertxt,
                'notify_body' => $notifybody2,
            ]);
        }
    
        //notification for the student
        Notification::create([
            'student_id' =>$reqbkdet->student_id,
            'notify_header' => $headertxt,
            'notify_body' => $notifybody1,
        ]);

        return back();

    }

    public function withdrawreq(Request $request){
        
        IssueRequest::whereId($request->reqbk_id)
                ->delete();

         //notification for the admin
         $headertxt ="Withdrawed Request";
         $notifybody = $request->bookname." By you";
 
     
         //notification for the student
         Notification::create([
             'student_id' =>$request->studentid,
             'notify_header' => $headertxt,
             'notify_body' => $notifybody,
         ]);

        return back();
    }

    public function requestedbook(Request $request){

        $bkreq = DB::table('issuerequest as ir')
                ->join('usertb as stdata', 'ir.student_id', '=', 'stdata.id')
                ->join('book as bk', 'ir.book_id', '=', 'bk.id')
                ->join('coursetb as course', 'bk.book_course', '=', 'course.id')
                ->join('categorytb as cat', 'bk.book_category', '=', 'cat.id')
                ->join('subject as sub','sub.id','=','bk.book_subject')
                ->select(
                    'ir.book_id', 
                    'ir.student_id', 
                    'stdata.first_name', 
                    'stdata.last_name', 
                    'stdata.enrollment_id', 
                    'stdata.username',
                    'stdata.role',
                    'bk.id',
                    'bk.book_name', 
                    'bk.book_quantity', 
                    'bk.book_course', 
                    'bk.book_category', 
                    'bk.book_subject', 
                    'bk.book_pub', 
                    'bk.book_author', 
                    'course.course_name', 
                    'sub.sub_name',
                    'cat.catname',
                    DB::raw('
                        CASE 
                            WHEN stdata.username IS NOT NULL AND stdata.username != "" THEN stdata.username
                            ELSE stdata.enrollment_id
                        END as usrid
                    ')
                )
                ->where('ir.id', '=', $request->req_id)
                ->first();

        if(!$bkreq){
            $htmltxt = "No Request Available";
        }
        $htmltxt = '<form id = "bookdetailsform">
                  <div class="modal-body">
                     <div class="row">
                        <input type="hidden" name="reqbookid" id="reqbookid" value = "'.$request->req_id.'">
                        <input type="hidden" name="bookid" id="bookid" value = "'.$bkreq->id.'">
                        <input type="hidden" name="role" id="role" value = "'.$bkreq->role.'">

                        <h4 class="model-header">User Details</h4>

                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label><b>User Name</b></label>
                                <p>' . $bkreq->first_name . ' ' . $bkreq->last_name . '</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label><b>Student EnrollmentID/Staff Username</b></label>
                                <p>' . $bkreq->usrid.'</p>
                            </div>
                        </div>

                        <h4 class="model-header">Book Details</h4>

                        <div class="col-lg-6 col-md-6 col-12 border">
                           <div class="form-group">
                              <label><b>Book Name</b> (Avl.Quantity:'.$bkreq->book_quantity.')</label>
                              <p>'. $bkreq->book_name.'</p>
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12 border">
                        <div class="form-group">
                            <label><b>Course</b></label>
                            <p>'. $bkreq->course_name.'</p>   
                        </div>
                        </div>


                        <div class="col-lg-6 col-md-6 col-12 border">
                        <div class="form-group">
                            <label><b>Category</b></label>
                            <p>'. $bkreq->catname.'</p>   
                        </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12 border">
                           <div class="form-group">
                              <label><b>Subject</b></label>
                              <p>'. $bkreq->sub_name.'</p> 
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12 border">
                           <div class="form-group">
                              <label><b>Publisher</b></label>
                              <p>'. $bkreq->book_pub.'</p>
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12 border">
                           <div class="form-group">
                              <label><b>Author</b></label>
                              <p>'. $bkreq->book_author.'</p>
                           </div>
                        </div>

                     </div>
                  </div>
            </form>';
            
        return response()->json($htmltxt);
    }

    public function issueedbook(Request $request){
        
        $bookdata = DB::table('issuerequest as ir')
        ->join('book as bk','bk.id','=','ir.book_id')
        ->select(
            'ir.id as req_id',
            'ir.book_id',  
            'bk.id',
            'bk.book_name',  
            'bk.book_course', 
            'bk.book_pub', 
            'bk.book_author',
            'ir.issue_date')
        ->where('ir.student_id', '=', $request->session()->get('id'))
        ->where('ir.status','=',1)
        ->where('ir.is_return','=',0)
        ->get();

        return view('issuedbook',compact('bookdata'));
    }

    public function studentbook(Request $request){

        $options = $request->selectopt;
        switch($options){
            case 'returnbk':
                $bookdata = DB::table('issuerequest as ir')
                ->join('book as bk','bk.id','=','ir.book_id')
                ->select(
                    'ir.id as req_id',
                    'ir.book_id',  
                    'bk.id',
                    'bk.book_name', 
                    'bk.book_course', 
                    'bk.book_pub', 
                    'bk.book_author',
                    'ir.issue_date',
                    'ir.return_date' 
                )
                ->where('ir.student_id', '=', $request->session()->get('id'))
                ->where('ir.status','=',1)
                ->where('ir.is_return','=',1)
                ->get();
                break;
            case 'rejectedbk':
                $bookdata = DB::table('issuerequest as ir')
                ->join('book as bk','bk.id','=','ir.book_id')
                ->select(
                    'ir.id as req_id',
                    'ir.book_id',  
                    'bk.id',
                    'bk.book_name', 
                    'bk.book_course', 
                    'bk.book_pub', 
                    'bk.book_author', 
                )
                ->where('ir.student_id', '=', $request->session()->get('id'))
                ->where('ir.status','=',-1)
                ->get();
                break;
            default:
            $bookdata = DB::table('issuerequest as ir')
            ->join('book as bk','bk.id','=','ir.book_id')
            ->select(
                'ir.id as req_id',
                'ir.book_id',  
                'bk.id',
                'bk.book_name', 
                'bk.book_img',
                'bk.book_quantity', 
                'bk.book_course', 
                'bk.book_pub', 
                'bk.book_author', 
                'ir.status',
                'ir.issue_date',
            )
            ->where('ir.student_id', '=', $request->session()->get('id'))
            ->where('ir.status','=',1)
            ->where('ir.is_return','=',0)
            ->get();
            break;
        }
        $htmltxt = '';
        if($bookdata->count()){
            $htmltxt .= "<div class=\"col-lg-12\">
                        <div class=\"table-responsive table-verticalScrolled\">
                            <table class=\"table table-bordered\">
                                <thead>
                                    <tr>
                                    <th>Book Name</th>
                                    <th>Book Publisher</th>
                                    <th>Book Author</th>";
                                    if (property_exists($bookdata->first(), 'issue_date') && $bookdata->first()->issue_date) { 
                                        $htmltxt .= "<th>Issue date</th>";
                                    }
                                    if (property_exists($bookdata->first(), 'status') && $bookdata->first()->status) { 
                                        $htmltxt .= "<th>Status</th>";
                                    }
                                    if (property_exists($bookdata->first(), 'return_date') && $bookdata->first()->return_date) { 
                                        $htmltxt .= "<th>Return date</th>";
                                    }
                                $htmltxt .="</tr>
                                </thead>
                                <tbody>";
                                foreach($bookdata as $bkdata){
                                    $htmltxt .="<tr>
                                    <td>$bkdata->book_name</td>
                                    <td>$bkdata->book_pub</td>
                                    <td>$bkdata->book_author</td>";
                                    if (property_exists($bkdata, 'issue_date') && $bkdata->issue_date) $htmltxt .= "<td>$bkdata->issue_date</td>";
                                    if (property_exists($bkdata, 'status') && $bkdata->status) $htmltxt .= 
                                    " <td>
                                           <div class='action-btns'>
                                                <button type='button' class='btn btn-danger' onclick='returnbbok($bkdata->req_id)'>
                                                   Return
                                               </button>                                               
                                            </div>
                                    </td>";
                                    if (property_exists($bkdata, 'return_date') && $bkdata->return_date) $htmltxt .= "<td>$bkdata->return_date</td>"; 
                                    $htmltxt .=   "</tr>";
                                }
                    $htmltxt .="</tbody>
                            </table>
                        </div>
                        </div>";
            }
            else{
                $htmltxt .= '<p> No Record Found </p>';
            }

        return compact('htmltxt');
    }

    public function returnbook(Request $request){

        $fine = 0;
        $tdate =  Carbon::today()->toDateString();
        
        $getdata = IssueRequest::select('return_date','book_id','student_id')->where('id','=',$request->req_id)->first();

        if(!$getdata){
            return response()->json(['status' => 'error']);
        }

        $returnDate = Carbon::parse($getdata->return_date);
        $today = Carbon::today();

        if ($today->gt($returnDate)) {
            $daysLate = $today->diffInDays($returnDate);
            $fine = $daysLate * 5;
        }

        IssueRequest::where('id', '=', $request->req_id)->update([
            'is_return' => 1,
            'fine' => $fine,
            'return_date' => $tdate,
        ]);

        bookdata::where('id','=',$getdata->book_id)->update(
            ['book_quantity' => DB::raw('book_quantity + 1')]);

        $bkdata = bookdata::select('book_name', 'book_author', 'book_pub')->first();
        $studata = Userdata::select('id','first_name','last_name','enrollment_id','role','username')->where('id','=',$getdata->student_id)->first();
        $stud_name = $studata->first_name." ".$studata->last_name;

        if($studata->role == 3){
            $usr_id = $studata->enrollment_id;
        }else{
            $usr_id = $studata->username;
        }
        

        $mailcontroller = new emailController;
        $mailcontroller->bookreturned($bkdata->book_name,$bkdata->book_author,$bkdata->book_pub,$stud_name,$usr_id,$studata->role,null);

        //notification for the admin
        $headertxt ="Book Returned";
        $notifybody1 = $bkdata->book_name." by " .$stud_name;
        $notifybody2 = $bkdata->book_name." By you";

        $adminids = Userdata::select('id')->where('role','=',1)->orwhere('role','=',2)->get();

        foreach ( $adminids as $admin) {
            Notification::create([
                'admin_id' => $admin->id,
                'notify_header' => $headertxt,
                'notify_body' => $notifybody1,
            ]);
        }
    
        //notification for the student
        Notification::create([
            'student_id' =>$studata->id,
            'notify_header' => $headertxt,
            'notify_body' => $notifybody2,
        ]);

            return response()->json(['status' => 'success']);
    }
   
}
