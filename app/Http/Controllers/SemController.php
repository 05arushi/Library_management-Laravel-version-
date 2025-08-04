<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coursedata;
use App\Models\Categorydata;
use App\Models\Semesterdata;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

// add semester controller
class SemController extends Controller
{
    public function addsem(){
        $data = DB::table('coursetb')
            ->select('coursetb.id as course_id', 'course_abb','semestertb.id as semid','semestertb.semester_num as semnum',
                DB::raw('GROUP_CONCAT(categorytb.catname) as catnames')
            )
            ->join('semestertb', 'semestertb.course_id', '=', 'coursetb.id')
            ->leftJoin('categorytb', function ($join) {
                $join->on(DB::raw('FIND_IN_SET(categorytb.id, semestertb.category_ids)'), '>', DB::raw('0'));
            })
            ->groupBy('coursetb.id', 'course_abb','semid','semnum')  // Ensure you're grouping by existing fields.
            ->get();
            //dd($data);
        return view('addsemester',compact('data'));
        
    }

    public function dynamicsem(Request $request){
        $courseid = $request->id;
        //dump($courseid);
        $semlist = Coursedata::select('id','total_sem')
                    ->where('id','=',$courseid)
                    ->first();
        //dd($semlist);

        if (!$semlist) {
            return response()->json(['total_sem' => []]);  
        }

        $semext = Semesterdata::where('course_id', '=', $courseid)
        ->pluck('semester_num');
        //dd($semext);
        
        $semesters = [];
        for ($i = 1; $i <= $semlist->total_sem; $i++) {
            if(in_array($i,$semext->toArray())) continue;
            $semesters[] = [
                'id' => $i,
                'name' => 'Semester ' .(string) $i 
            ];
        }
        //dd($semesters);
        return response()->json($semesters);
    }

    public function dynamicdrop($catid){
        $semlist = Coursedata::select('total_sem')
                    ->where('id','=',$catid)
                    ->first();

        if (!$semlist) {
            return response()->json(['total_sem' => []]);  
        }
        
        $semesters = [];
        for ($i = 1; $i <= $semlist->total_sem; $i++) {
            $semesters[] = [
                'id' => $i,
                'name' => 'Semester ' .(string) $i 
            ];
        }
        return $semesters;
    }

    public function getsemmodel(Request $request){
        if($request->id) $semid = $request->id;
        else $semid = 0;
        $catdata = Categorydata::select('id','catname')->get();
        $courselist = Coursedata::select('id','course_abb')->get();
        $selcoursid = $request->course_id;
        //dump($selcoursid);
        if($semid == 0)
        {
            $maxcat = " ";
            $semnum = 0;
        }
        else{
            $data = Semesterdata::select('semester_num','course_id','maxcat','category_ids')
                    ->where('id','=',$semid)->first();
            $semnum = $data->semester_num;
            $maxcat = $data->maxcat;
            $catids = explode(',',$data->category_ids);
        }
        $htmltxt = '<form id = "semesterform">
                  <div class="modal-body">
                     <div class="row">
                        <input type="hidden" name="semid" id="semid" value = "'.$semid.'">
                        
                        <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                                 <label>Select Course</label>
                                 <div class="custom-select">
                                    <select class="form-control form-control-sm" name="coursename" id="coursename" onchange = "dynamicdropsem()">
                                       <option value="0" selected>Select Store</option>';
                                       if($semid > 0){
                                        foreach($courselist as $clist){
                                            $selected = ($clist->id == $data->course_id) ? 'selected' : '';
                                            $htmltxt .= '<option value="' . $clist->id . '" ' . $selected . '>' . $clist->course_abb . '</option>';
                                            $selcId = $data->course_id;
                                        }
                                       }else{
                                        foreach($courselist as $clist){
                                            $htmltxt .= '<option value="'.$clist->id.'">'.$clist->course_abb.'</option>';
                                        }
                                       }
                                    $htmltxt .='</select>
                                 </div>
                        </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                                 <label>Select Semester</label>
                                 <div class="custom-select">
                                    <select class="form-control form-control-sm" name="semnum" id="semnum">';
                                    $htmltxt .='<option value="0" selected>Select Semester</option>';
                                    if($semid > 0)
                                    {
                                        $tsem = $this->dynamicdrop($data->course_id);
                                        foreach ($tsem as $key => $value) {
                                            $selected = ($value['id'] == $semnum) ? 'selected' : '';
                                            $htmltxt .= '<option value="' . $value['id'] . '" ' . $selected . '>' . $value['name'] . '</option>';
                                        }
                                    }
                                    $htmltxt .='</select>
                                 </div>
                        </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Maximum Category</label>
                              <input type="text" name="totalcat" id="totalcat" class="form-control" placeholder="Enter maximum category" value="'.$maxcat.'" oninput="inputselect();">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Category </label>
                              <div class="addData">
                                    <select class="js-example-basic-multiple form-control form-control-sm" id ="catoptions" name = "catoptions[]" multiple="multiple">';
                                    if($semid == 0){
                                        foreach($catdata as $cat){
                                            $htmltxt .= '<option value = "'.$cat->id.'">'.$cat->catname.'</option>';
                                        }
                                    }else{
                                        foreach($catdata as $cat){
                                            $selected = in_array($cat->id, $catids) ? 'selected' : '';
                                            $htmltxt .= '<option value = "'.$cat->id.'" ' . $selected . '>'.$cat->catname.'</option>';
                                        }
                                    }
                                    $htmltxt .='</select>
                                    <a href="/addcategory" target="_blank" class ="adjustplus"><i class="fa fa-plus-circle" aria-hidden="true"></i></a>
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
            'coursename' => 'required',
            'semnum' => 'required',
            'totalcat' => 'required|integer|max:10',
            'catoptions' => 'required|array',
         ]);
 
         if ($validator->fails()) {
            return back()->withErrors($validator); 
         }

        $data = Semesterdata::select('semester_num','course_id')
            ->where('course_id','=',$request->input('coursename'))
            ->where('semester_num','=',$request->input('semnum'))
            ->exists();

        if($request->semid > 0 && $data){
            Semesterdata::whereId($request->semid)->update([
                'maxcat'=>$request->totalcat,
                'category_ids' =>  implode(',',$request->catoptions)
            ]);
                session()->flash('success',"update successfully");
                $response['status'] = 'success';
                $response['message'] = session('success');
        }else{
            if($data){
                session()->flash('error',"semester already exits");
                $response['status'] = 'error';
                $response['message'] = session('error');
                //return back()->with('semester of this course exits');
            }else{
                $sdata = Semesterdata::create([
                    'semester_num' =>$request->semnum,
                    'course_id'=> $request->coursename,
                    'maxcat'=>$request->totalcat,
                    'category_ids' =>  implode(',',$request->catoptions)
                ]);
                session()->flash('success',"Semester inserted successfully");
                $response['status'] = 'success';
                $response['message'] = session('success');
            }
        }
        return response()->json($response);
    }

    function deletedata(Request $request){
        $semid = $request->id;
        $data =  Semesterdata::whereid($semid)->delete();
        return back()->with('success');
    }
}
