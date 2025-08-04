<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Userdata;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    
    public function addstaff(){
        $stfdata = DB::table('usertb')
                    ->select('usertb.id','first_name','last_name','gender','email','status','phone_no','role','position',
                    DB::raw("DATE_FORMAT(created_at, '%d-%m-%Y') as date"))
                    ->whereNotIn('role', ['1', '3'])
                    ->get();

        return view('addstaff',compact('stfdata'));
    }

    public function showmodel(Request $request){
        
        $stf_id = $request->id;
        $fname = $lname = $pno = $mail = $gender = $stfpos = $stfrole = $stfuname = "";

        $position = Role::select('id','role_name')->whereNotIn('id',['1','3'])->get();

        if($stf_id > 0){
            $stfdata = Userdata::select('first_name','last_name','gender','phone_no','email','status','position','username','role')
                        ->whereId($stf_id)->first();
            $fname = $stfdata->first_name;
            $lname = $stfdata->last_name;
            $pno = $stfdata->phone_no;
            $mail = $stfdata->email;
            $status = $stfdata->status;
            $gender = $stfdata->gender;
            $stfpos = $stfdata->position;
            $stfuname = $stfdata->username;
            $stfrole = $stfdata->role;
        }

        $htmltxt = '<form id = "staffform">
                  <div class="modal-body">
                     <div class="row">
                        <input type="hidden" name="staffid" id="staffid" value = "'.$stf_id.'">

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
                              <label>Phone no.</label>
                            <input type="text" name="phoneno" id="phoneno" class="form-control" placeholder="Enter Phone No" value="'.$pno.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Email</label>
                              <input type="email" name="stfmail" id="stfmail" class="form-control" placeholder="Enter staff mail" value="'.$mail.'">
                           </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Username</label>
                              <input type="text" name="username" id="username" class="form-control" placeholder="Enter Username"  value="'.$stfuname.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                            <label>Select Position</label>
                            <div class="custom-select">
                                <select class="form-control form-control-sm" name="position" id="position" onchange ="">
                                <option value="0" selected>Select Position</option>';
                                    foreach($position as $pos){
                                        $selected = ($pos->id == $stfrole) ? 'selected' : '';
                                        $htmltxt .= '<option value="'.$pos->id.'"'.$selected.'>' . $pos->role_name. '</option>';
                                    }
                                $htmltxt .='</select>
                            </div>
                        </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="sidebyside">
                                <label>Status</label>
                                    <div class="center">
                                    <input type="hidden" name="stfstatus" value="0">';
                                        if($stf_id > 0){
                                            $htmltxt .= '<input id="stfstatus" name="stfstatus" type="checkbox" onclick="getstatus();" value="'.$stfdata->status.'"';
                                            if ($status == 1) {
                                                $htmltxt .= ' checked="checked"';
                                            }
                                            $htmltxt .= '/>';
                                        }else{
                                            $htmltxt .= '<input id="stfstatus" name="stfstatus" type="checkbox" onclick = "getstatus();" value ="1" checked/>';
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

    public function insertupdatedata(Request $request){

        $stfid = $request->staffid;

        $baseValidation = [
            'firstname' => 'required|string|alpha|max:255',
            'lastname' => 'string|alpha|max:255',
            'gender' => 'required|alpha|max:1',
            'username' => 'required|string|max:255|min:5|alpha_dash',
            'phoneno' => 'required|integer|min:10',
            'stfmail' => 'required|email|max:255',
            'stfstatus' => 'required',
            'position' => 'required',
        ];

        if($stfid == 0){
            $baseValidation['username'] .= '|unique:usertb,username';
            $baseValidation['stfmail'] .= '|unique:usertb,email';
        }
        
        $request->validate($baseValidation);

        $loginid = $request->input('username'); 
        $roleid =  $request->input('position');
        $pos = Role::whereId($roleid)->first();

        if($stfid > 0){

            $email = $request->stfmail;
            $uname = $request->username;

            $exstfdata = Userdata::where('Id','=',$stfid)->where('username','=',$uname)->where('email','=', $email)->first();
           
            if(!$exstfdata){
                Userdata::whereId($stfid)
                    ->update([
                        'username' => $request->input('username'),
                        'email' => $request->input('stfmail'),
                    ]);
            }
                $stfdata = Userdata::whereId($stfid)
                    ->update([
                        'first_name' => $request->input('firstname'),
                        'last_name' => $request->input('lastname'),
                        'phone_no' => $request->input('phoneno'),
                        'status' => $request->input('stfstatus'),
                        'gender' => $request->input('gender'),
                        'position' => $pos->role_name,
                        'role'=> $roleid,
                    ]);
        }else{

            $result = $this->genpass($loginid);  
            $password = $result['password'];

            $stfdata = Userdata::create([
                'first_name' => $request->input('firstname'),
                'last_name' => $request->input('lastname'),
                'gender' => $request->input('gender'),
                'username' => $request->input('username'),
                'phone_no' => $request->input('phoneno'),
                'email' => $request->input('stfmail'),
                'status' => $request->input('stfstatus'),
                'position' => $pos->role_name,
                'role' => $roleid,
                'password' => Hash::make($password),
            ]);
        }
        return back()->with('success');
    }

    public function genpass($loginid){

        $password = Str::password(8, true, true, false, false);
        $api_token = " ";
        $mailcontroller = new emailController;
        $mailcontroller->sendEmail($loginid,$password,$api_token,'loginmail');
        return ['password' => $password, 'api_token' => $api_token];
    }

    public function deletedata(Request $request){
        $stf_id = $request->id;
        $deldata = Userdata::whereId($stf_id)->delete();
        return back()->with('success');
    }
}
