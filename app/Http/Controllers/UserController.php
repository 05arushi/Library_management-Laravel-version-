<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Userdata;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Studentdata;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    
    public function index(){
        return view('login');
    }

    public function home(Request $request){
        
        if($request->session()->get('role') == 'student'){

            $userdata = DB::table('usertb as st')
                        ->join('coursetb', 'coursetb.id', '=', 'st.course_id') 
                        ->select(
                            'st.first_name', 
                            'st.last_name', 
                            'st.enrollment_id', 
                            'coursetb.course_name as course',
                            'coursetb.course_abb as cabb',
                            // counting the issue requests
                            DB::raw('(SELECT COUNT(*) FROM issuerequest WHERE student_id = st.id AND status = 1 AND is_return = 0) as issbooks'),
                            // counting the pending issue requests
                            DB::raw('(SELECT COUNT(*) FROM issuerequest WHERE student_id = st.id AND status = 0) as pendingreq'),
                            //calculate the total fine for the student
                            DB::raw('(SELECT SUM(fine) FROM issuerequest WHERE student_id = st.id) as total_fine')
                        )
                        ->where('st.id', '=', $request->session()->get('id'))
                        ->first();
        }
        else if( $request->session()->get('role') == 'Staff'){
            $userdata = DB::table('usertb')->select('id','first_name','last_name','username')
                        ->where('id','=',$request->session()->get('id'))->first();
        }
        // fetching admin data
        else if($request->session()->get('role') == 'admin' || $request->session()->get('role') == 'Librarian'){

            $admindata = DB::table('usertb')->select('id','first_name','last_name')->where('id','=',$request->session()->get('id'))->first();
                       
            // Count total students
            $totalStudents = DB::table('usertb')
            ->where('role',3)
            ->count('id');

            // Count books
            $totalBooks = DB::table('book')
            ->whereNotNull('id')
            ->count();

            // Count issues where status is 1 and is_return is 0
            $totalIssues = DB::table('issuerequest')
            ->where('status', 1)
            ->where('is_return', 0)
            ->count();
            
            $overdue = DB::table('issuerequest as isreq')
            ->join('book', 'book.id', '=', 'isreq.book_id')
            ->join('usertb as st', 'st.id', '=', 'isreq.student_id')
            ->select(
                'book.book_name as bookname',
                'st.first_name as fname',
                'st.last_name as lname',
                'st.enrollment_id as enrollid',
                'isreq.is_return',
                DB::raw("CASE WHEN isreq.is_return = 1 THEN (DATEDIFF(isreq.return_date, isreq.issue_date) - 15) * 5 ELSE 0 END as fine"),
                DB::raw("CASE WHEN isreq.is_return = 0 THEN (DATEDIFF(now(), isreq.issue_date) - 15 ) * 5 ELSE 0 END as fine"),
                DB::raw("CASE WHEN isreq.is_return = 1 THEN (DATEDIFF(isreq.return_date, isreq.issue_date) - 15) ELSE 0 END as dueby"),
                DB::raw("CASE WHEN isreq.is_return = 0 THEN (DATEDIFF(now(), isreq.issue_date) - 15) ELSE 0 END as dueby"),
                DB::raw("CASE 
                            WHEN isreq.is_return = 1 THEN 'Returned' 
                            WHEN isreq.is_return = 0 THEN CONCAT('Returned (delayed by ', (DATEDIFF(now(), isreq.issue_date) - 15), ' days)') 
                            ELSE null 
                        END as status")
            )
            ->where(function ($query) {
                $query->whereRaw('DATEDIFF(isreq.return_date, isreq.issue_date) > 15')
                ->where(function ($q) {
                    $q->where('isreq.is_return', '=', 0)
                      ->orWhere('isreq.is_return', '=', 1);
                });
            })
            ->get();
        

            // Combine the results in one object (or as needed)
            $userdata = (object) [
                'name' =>  $admindata->first_name.' '.$admindata->last_name,
                'totalstu' => $totalStudents,
                'totalbk' => $totalBooks,
                'issbooks' => $totalIssues,
                'overdue' => $overdue,
            ];
        }      
        
        return view('home',compact('userdata'));
    }

    public function getbooksdet(Request $request){ 

        $bkdata = DB::table('issuerequest')
        ->select(
            DB::raw("COUNT(CASE WHEN is_return = 0 AND student_id = ? AND status = 1 THEN 1 END) as borrowbk"),
            DB::raw("COUNT(CASE WHEN is_return = 1 AND student_id = ? AND status = 1 THEN 1 END) as returnbk"),
            DB::raw("COUNT(CASE WHEN student_id = ? AND status = -1 THEN 1 END) as cancelbk")
        )
        ->addBinding($request->studentid, 'select') 
        ->addBinding($request->studentid, 'select') 
        ->addBinding($request->studentid, 'select') 
        ->first();

        return response()->json($bkdata);
    }

    public function viewsign(){
        return view('signup');
    }

    public function viewuserlogin(){
        return view('userlogin');
    }

    public function pwdchange(Request $request){
        
        $fetch_token = $request->query('token');

        // $exitsdata = Userdata::select('id','first_name','last_name','password')
        // ->where('token','=', $fetch_token)->first();

         $timeout = Userdata::where('token', $fetch_token)
        ->where('updated_at', '<', now()->subHour())
        ->update(['token' => null]);

        if(!$timeout){
            $exitsdata = Userdata::select('id','first_name','last_name','password','enrollment_id')
            ->where('token','=', $fetch_token)->first();
        }   
        
        return view('changepwd',compact('exitsdata'));
    }

    public function updatepsw(Request $request){

        if(!$request->enrollid){
            $validator =  Validator::make($request->all(),[
                'password' => 'required|string|min:8',
                'newpsw' => 'required|string|min:8',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput(); 
            }

            $matchpass =  Userdata::select('id','password','token')
                        ->where('id','=',$request->studentid)
                        ->where('role','=',3)
                        ->first();
            
            if(!$matchpass || !Hash::check($request->password, $matchpass->password)){
                $matchpass = null;
            }
            
        }
        //for the getting data from forget password page
        else{

            $validator =  Validator::make($request->all(),[
               'newpsw' => 'required|string|min:8',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput(); 
            }

            $matchpass = Userdata::select('id','password','token')
                      ->where('enrollment_id','=',$request->enrollid)
                      ->where('role','=',3)
                      ->first();
        }
        
        if($matchpass){
            
            Userdata::whereId($matchpass->id)->update([
                'password' => Hash::make($request->input('newpsw')),
                'token' => null,
            ]);

            return response()->json(['message' => 'Password updated successfully!']);
        }else{
            return response()->json(['message' => 'current password is invalid']);
        }
        
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
        'fname' => 'required|string|alpha|max:255',
        'lname' => 'required|string|alpha|max:255',
        'username' => 'required|string|unique:usertb,username|max:255|min:5|alpha_dash',
        'email' => 'required|email|unique:usertb,email|max:255',
        'password' => 'required|string|min:8',
        'reppassword' => 'required|string|same:password',
        'phoneno' => 'required|numeric|digits:10',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                            ->withErrors($validator)
                            ->withInput();
        }
        
        $signup = Userdata::create([
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password), 
            'role' => $request->role ?? '1', 
            'status' => $request->status ?? '1', 
            'phone_no' => $request->phoneno,
        ]);

    
        return redirect('login');
    }

    public function login(Request $request){

        $validator = Validator::make($request->all(), [
            'loginid' => 'required|string|max:255|min:5|alpha_dash',
            'password' => 'required|string|min:8',
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput(); 
        }
            $user = DB::table('usertb')
            ->where('username', $request->loginid)
            ->orwhere('enrollment_id','=',$request->loginid)
            ->first();

            if ($user) {
                $isHashed = preg_match('/^\$2[aby]?\$/', $user->password);
                
                $passwordMatches = $isHashed
                ? Hash::check($request->password, $user->password)
                : $request->password === $user->password;



                if ($passwordMatches  && ($user->role == 1)) {
                    session(['username' => $user->username, 'email' => $user->email,'id' => $user->id,'photo' => $user->photo,'role' =>'admin']);
                    return redirect('home');
                }else if ($passwordMatches  && ($user->role == 2)) {
                    session(['username' => $user->username, 'email' => $user->email,'id' => $user->id,'photo' => $user->photo,'role' =>'Librarian']);
                    return redirect('home');
                }else if ($passwordMatches  && ($user->role == 4)) {
                    session(['username' => $user->username, 'email' => $user->email,'id' => $user->id,'photo' => $user->photo,'role' =>'Staff']);
                    return redirect('home');
                }
                else if( $passwordMatches && ($user->role == 3)){
                    session(['username' => $user->first_name, 'email' => $user->email,'id' => $user->id,'role' => 'student','course'=>$user->course_id]);
                    return redirect('home');
                }
                else {
                    return back()->withErrors(['password' => 'The provided password is incorrect.']);
                }
            } else {
                return back()->withErrors(['loginid' => 'The provided username does not exist.']);
            }
    }

    // public function userlogin(Request $request){

    //     $validator = Validator::make($request->all(), [
    //         'loginid' => 'required|string|max:255|min:5|alpha_dash',
    //         'password' => 'required|string|min:8',
    //     ]);
    
    //     // Check if validation fails
    //     if ($validator->fails()) {
    //         return back()->withErrors($validator)->withInput(); 
    //     }

    //     $stud = DB::table('usertb')
    //             ->select('first_name','email','id','course_id')
    //             ->where('enrollment_id','=',$request->loginid)
    //             ->where('role','=',3)
    //             ->first();

    //     if(!$stud || !Hash::check($request->password, $stud->password)){
    //         $stud = null;
    //     }

    //     if($stud){
    //         session(['username' => $stud->first_name, 'email' => $stud->email,'id' => $stud->id,'role' => 'student','course'=>$stud->course_id]);
    //         return redirect('home');
    //     }else{
            
    //         return back()->withErrors([
    //             'loginid' => 'Invalid user',
    //             'password' => 'Invalid password'
    //         ])->withInput(); 
            
    //     }
    // }

    public function show(Request $request){

        $user = DB::table('usertb')
            ->where('id',$request->session()->get('id'))->first();

        return view('myprofile',compact('user'));

    }

    public function update(Request $request){
        
        $uid = $request->session()->get('id');

        $imageRule = [];
        if ($request->hasFile('image')) {
            $imageRule = ['image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'];
        }

        $baseValidation = array_merge([
            'fname' => 'required|string|alpha|max:255',
            'lname'  => 'required|string|alpha|max:255',
            'email'      => 'required|email|max:255',
        ], $imageRule);
        
        $email = DB::table('usertb')->where('id',$uid)
        ->where('email','=',$request->input('email'))->first();
        
        if(!$email){
            $baseValidation['email'] .= '|unique:usertb,email';
        }

        $validator =  Validator::make($request->all(),$baseValidation);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = DB::table('usertb')->where('id',$uid)->first();
        if(!$user){
            return back()->with('error','user cannot be found');
        } 
            
        if($request->hasFile('image')){
            $otherProjectPath = 'http://127.0.0.1:8000/img/';
            $file_name=$_FILES['image']['name'];
            $tempfile=$_FILES['image']['tmp_name'];
            $folder=$otherProjectPath.$file_name;
            if(move_uploaded_file($tempfile,$folder)){
                $imgpath = $folder;
            }
        }else{
            $imgpath = DB::table('usertb')->select('photo')->where('id',$uid)->first();
            $imgpath = $imgpath->photo;
        }

        Userdata::where('id', $uid)
        ->update([
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'email' => $request->email,
            'photo' => $imgpath
        ]);

        $user = Userdata::select('photo')->where('id',$uid)->first();
        session(['photo' => $user->photo]);

       return back()->with('success', 'Your profile was updated successfully.');
           
    }

}
