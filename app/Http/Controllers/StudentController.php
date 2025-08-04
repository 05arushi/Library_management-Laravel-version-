<?php

namespace App\Http\Controllers;
use App\Http\Controllers\emailController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Coursedata;
use App\Models\Studentdata;
use App\Models\Userdata;
use Illuminate\Support\Str;

class StudentController extends Controller
{

    public function addstudent(Request $request){

        $studata = DB::table('usertb')
                    ->select('usertb.id','first_name','last_name','gender','phone_no','email',
                    'status','enrollment_id','coursetb.course_name as course_name')
                    ->join('coursetb','usertb.course_id','=','coursetb.id')
                    ->where('role','=',3)
                    ->get();

        return view('addstudent',compact('studata'));
    }

    public function showmodel(Request $request){
        $stud_id = $request->id;
        $fname = $lname = $pno = $mail=$eid =$gender ="";
        $coursedet = Coursedata::select('id','course_abb','course_name')->get();
        if($stud_id > 0){
            $studata = Userdata::select('first_name','last_name','gender','course_id','phone_no','student_mail','status','enrollment_id')
                        ->whereId($stud_id)->first();
            $fname = $studata->first_name;
            $lname = $studata->last_name;
            $pno = $studata->phone_no;
            $mail = $studata->student_mail;
            $eid = $studata->enrollment_id;
            $status = $studata->status;
            $gender = $studata->gender;
        }

        $htmltxt = '<form id = "studentform">
                  <div class="modal-body">
                     <div class="row">
                        <input type="hidden" name="studentid" id="studentid" value = "'.$stud_id.'">

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>First Name</label>
                              <input type="text" name="firstname" id="firstname" class="form-control" placeholder="Enter first name" value="'.$fname.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Last Name</label>
                              <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Enter last name" value="'.$lname.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                            <label>Select Course</label>
                            <div class="custom-select">
                                <select class="form-control form-control-sm" name="studcourse" id="studcourse" onchange ="getenrollid();">
                                <option value="0" selected>Select Course</option>';
                                if($stud_id > 0){
                                    foreach($coursedet as $cdata){
                                        $selected = ($cdata->id == $studata->course_id) ? 'selected' : '';
                                        $htmltxt .= '<option value="' . $cdata->id . '"'.$selected.'>' . $cdata->course_name. '</option>';
                                    }
                                    }else{
                                    foreach($coursedet as $cdata){
                                        $htmltxt .= '<option value="'.$cdata->id.'">'.$cdata->course_name.'('.$cdata->course_abb.')</option>';
                                    }
                                    }
                                $htmltxt .='</select>
                            </div>
                        </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Phone no.</label>
                              <input type="text" name="phoneno" id="phoneno" class="form-control" placeholder="Enter Phone No" value="'.$pno.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Email</label>
                              <input type="email" name="stumail" id="stumail" class="form-control" placeholder="Enter student mail" value="'.$mail.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Enrollment Id</label>
                              <input type="text" name="enrollid" id="enrollid" class="form-control" placeholder="Select course" value="'.$eid.'" readonly>
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="sidebyside">
                                <label>Status</label>
                                    <div class="center">
                                    <input type="hidden" name="studstatus" value="0">';
                                        if($stud_id > 0){
                                            $htmltxt .= '<input id="studstatus" name="studstatus" type="checkbox" onclick="getstatus();" value="'.$studata->status.'"';
                                            if ($status == 1) {
                                                $htmltxt .= ' checked="checked"';
                                            }
                                            $htmltxt .= '/>';
                                        }else{
                                            $htmltxt .= '<input id="studstatus" name="studstatus" type="checkbox" onclick = "getstatus();" value ="1" checked/>';
                                        }
                                        $htmltxt .='
                                    </div>
                            </div>
                        </div>

                        
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label>Gender</label>
                                <div class="center">
                                    <ul>
                                            
                                        <li>
                                            <input type="radio" id="s-option" name="gender" value="M" ' . ($gender == 'M' ? 'checked' : '') . '>
                                            <label for="s-option">Male</label>
                                            <div class="check"><div class="inside"></div></div>
                                        </li>

                                        <li>
                                            <input type="radio" id="f-option" name="gender" value="F" ' . ($gender == 'F' ? 'checked' : '') . '>
                                            <label for="f-option">Female</label>
                                            <div class="check"></div>
                                        </li>

                                        <li>
                                            <input type="radio" id="t-option" name="gender" value="O" ' . ($gender == 'O' ? 'checked' : '') . '>
                                            <label for="t-option">Others</label>
                                            <div class="check"><div class="inside"></div></div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        </div>
                     </div>
                  </div>
            </form>';
        
        return response()->json($htmltxt);

    }

    public function getstudid(Request $request){

        $courseid = $request->id;
        $cdata = Coursedata::select('course_abb')->whereId($courseid)->first();
        $courseabb = $cdata->course_abb;
        $currentYear = now()->year;
        $entries = Userdata::select('id','enrollment_id')->where('course_id','=',$courseid)->where('role','=',3)->get();
        $entry = $entries->last();
        //if(empty(count($entry->toArray())))
        if(!$entry){
            $sequencenum = 1;
            $seqnum= str_pad($sequencenum, 4, '0', STR_PAD_LEFT);
        }else{
            $sequencenum = substr($entry->enrollment_id,-4);
            $seqnum = (int)$sequencenum;
            $seqnum++;
            $seqnum= str_pad($seqnum, 4, '0', STR_PAD_LEFT);
        }
        $enrollid = $courseabb.$currentYear.$seqnum;
        return response()->json($enrollid);
    }

    public function insertupdatedata(Request $request){
        
        $stuid = $request->studentid;

        $request->validate([
            'firstname' => 'required|string|alpha|max:255',
            'lastname' => 'string|alpha|max:255',
            'gender' => 'required|alpha|max:1',
            'studcourse' => 'required',
            'phoneno' => 'required|integer|min:10',
            'stumail' => 'required|email|unique:usertb,email|max:255' ,
            'studstatus' => 'required',
            'enrollid' => 'required',
        ]);


        $loginid = $request->input('enrollid'); 

        if($stuid > 0){

            $sdata = Userdata::select('enrollment_id')->whereId($stuid)->first();
            $entereid = $request->input('enrollid');
            //dd("entered enrollement id".$entereid."  "."fetched enrollment id is".$stuid->enrollment_id);
            if($entereid!= $sdata->enrollment_id){

                $result = $this->genpass($loginid);  
                $password = $result['password'];
                $api_token = $result['api_token']; 
                
                $studata = Userdata::whereId($stuid)->update([
                    'course_id' => $request->input('studcourse'),
                    'enrollment_id' => $request->input('enrollid'),
                    'password' => Hash::make($password),
                    'token'=>$api_token,
                ]);

            }

            $studata = Userdata::whereId($stuid)->update([
                'first_name' => $request->input('firstname'),
                'last_name' => $request->input('lastname'),
                'phone_no' => $request->input('phoneno'),
                'email' => $request->input('stumail'),
                'status' => $request->input('studstatus'),
                'gender' => $request->input('gender'),
            ]);

        }else{

            $result = $this->genpass($loginid);  
            $password = $result['password'];
            $api_token = $result['api_token']; 

            $studata = Userdata::create([
                'first_name' => $request->input('firstname'),
                'last_name' => $request->input('lastname'),
                'gender' => $request->input('gender'),
                'course_id' => $request->input('studcourse'),
                'phone_no' => $request->input('phoneno'),
                'email' => $request->input('stumail'),
                'status' => $request->input('studstatus'),
                'enrollment_id' => $request->input('enrollid'),
                'password' => Hash::make($password),
                'token'=>$api_token,
                'position'=> 'student',
                'role'=>3,
            ]);

            $short_token = md5($studata->token);
            $token = $studata->token;
            $token_escaped = addslashes($token);

            // Write the SQL query to schedule the deletion event directly here
            $sql = "CREATE EVENT `delete_{$studata->getTable()}_token_{$short_token}` 
                        ON SCHEDULE AT CURRENT_TIMESTAMP + INTERVAL 1 HOUR
                        DO UPDATE `{$studata->getTable()}` Set `token` = NULL WHERE `token` = '$token_escaped'";

            DB::statement($sql);
        }
        return back()->with('success');
    }

    public function genpass($loginid){

        //generating password and token
        $password = Str::password(8, true, true, false, false);
        $api_token = Str::random(60);
        //calling the mail controller
        $mailcontroller = new emailController;
        $mailcontroller->sendEmail($loginid,$password,$api_token,'loginmail');
        return ['password' => $password, 'api_token' => $api_token];
        
    }

    public function deletedata(Request $request){

        $stud_id = $request->id;
        $deldata = Userdata::whereId($stud_id)->delete();
        return back()->with('success');
    }

    //this 2 function is not added in the api controller
    public function show(Request $request){
        //dd($request->session());
        
        if($request->session()->get('role') == 'student'){
                
            $stud_det = DB::table('usertb')
            ->join('coursetb','coursetb.id','=','usertb.course_id')
            ->select('coursetb.course_name','usertb.*')
            ->where('usertb.id',$request->session()->get('id'))->first();

        }else{
            $stud_det = DB::table('usertb')
                    ->select('usertb.*')
                    ->where('usertb.id',$request->session()->get('id'))->first();
        }
        return view('studprofile',compact('stud_det'));
    }

    public function requestlink(Request $request){
        // dd($request->all());

        if(!$request->studentid){
            $sid= Userdata::select('id')->where('enrollment_id','=',$request->eid)->first();
            dd($request->eid);
            if(!$sid) return response()->json(['error' => 'Student not found'],404);
            $studid = $sid->id;
            if(!$studid) {
                return response()->json(['error' => 'Student not found'],404);
            }
        }else{
            $studid = $request->studentid;
        }
        $studata = Userdata::where('id', '=', $studid)->first();
        if ($studata) {
            $api_token = Str::random(60);
            $studata->update(['token' => $api_token]);
            $short_token = md5($api_token);

            // Write the SQL query to schedule the deletion event directly here
            // $sql = "CREATE EVENT `delete_{$studata->getTable()}_token_{$short_token}` 
            //             ON SCHEDULE AT CURRENT_TIMESTAMP + INTERVAL 1 HOUR
            //             DO UPDATE `{$studata->getTable()}` Set `token` = NULL WHERE `token` = ?";


            // DB::statement($sql, [$studata->token]);

            if(!$request->studentid){
                $mailcontroller = new emailController;
                $mailcontroller->sendEmail($request->eid,null,$api_token,'loginmail');
            }else{
                $mailcontroller = new emailController;
                $mailcontroller->sendEmail(null,null,$api_token,'loginmail');
            }
            
        }else{
            return response()->json(['error' => 'Student not found'], 404);
        }
        return back();
    }
    
}
