<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coursedata;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function addcourse(){
        $coursedata = Coursedata::select('id','course_name','course_abb','total_sem')
                    ->get();
        return view('addcourse',compact('coursedata'));
    }

    public function getcoursemodeldata(Request $request){
        $courseid = $request->id;
        if($courseid == 0)
        {
            $coursename = " ";
            $courseabb = " ";
            $tsem = " ";
        }
        else{
            $cdata = Coursedata::select('course_name','course_abb','total_sem')
                     ->where('id','=',$courseid)->first();
            $coursename = $cdata->course_name;
            $courseabb = $cdata->course_abb;
            $tsem = $cdata->total_sem;
        }

        $htmltxt = '<form id = "courseform">
                  <div class="modal-body">
                     <div class="row">
                        <input type="hidden" name="courseid" id="courseid" value = "'.$courseid.'">
                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Course Name</label>
                              <input type="text" name="coursename" id="coursename" class="form-control" placeholder="Enter Course name" value="'.$coursename.'">
                           </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Course Abbrevation</label>
                              <input type="text" name="courseabb" id="courseabb" class="form-control" placeholder="Enter Course abbrevation" value="'.$courseabb.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Total Semester</label>
                              <input type="text" name="totalsem" id="totalsem" class="form-control" placeholder="Enter Total Semster" value="'.$tsem.'">
                           </div>
                        </div>

                        </div>
                     </div>
                  </div>
            </form>';
            
        return response()->json($htmltxt); 
    }

    public function insertdata(Request $request){

        $validator =  Validator::make($request->all(),[
           'coursename' => 'required|string|regex:/^[a-zA-Z\s,]+$/|max:255',
            'courseabb' => 'required|string|alpha|max:255',
            'totalsem' => 'required|integer|max:10'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator); 
        }

        $data = Coursedata::select('course_name','course_abb')
            ->where('course_name','=',$request->input('coursename'))
            ->where('course_abb','=',$request->input('courseabb'))
            ->exists();

        if($request->courseid > 0 && $data){
            $cdata = DB::table('coursetb')
            ->select('id')
            ->whereRaw('course_name = ? AND course_abb = ?',[$request->coursename,$request->courseabb])
            ->first();
            if($cdata->id!=$request->courseid){
                //return back()->with('entry exits');
                session()->flash('error',"Cannot be updated as entry exits");
                $response['status'] = 'error';
                $response['message'] = session('error');
            }else{
                $cdata = Coursedata::whereId($request->courseid)
                ->update([
                    'course_name' => $request->coursename,
                    'course_abb' =>  $request->courseabb,
                    'total_sem' => $request->totalsem,
                ]);
                session()->flash('success',"update successfully");
                $response['status'] = 'success';
                $response['message'] = session('success');
            }
        }else{
            if($data){
                session()->flash('error',"course already exits");
                $response['status'] = 'error';
                $response['message'] = session('error');
            }else{
                $cdata = Coursedata::create([
                    'course_name' => $request->coursename,
                    'course_abb' =>  $request->courseabb,
                    'total_sem' => $request->totalsem,
                ]);
                session()->flash('success',"course inserted successfully");
                $response['status'] = 'success';
                $response['message'] = session('success');
            }
        }
        //return back()->with('success');
        return response()->json($response);
    }

    public function deletedata(Request $request){
        Coursedata::where('id','=',$request->id)->delete();
        return back()->with('success');
    }

}
