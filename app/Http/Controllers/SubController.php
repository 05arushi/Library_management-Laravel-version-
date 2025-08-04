<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coursedata;
use App\Models\Semesterdata;
use App\Models\Categorydata;
use App\Models\Subjectdata;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SubController extends Controller
{

   public function addsubject(){

      $data = DB::table('categorytb')
      ->select('categorytb.id', 'catname', 'subject.sub_name','subject.id as sub_id')
      ->join('subject', 'categorytb.id', '=', 'subject.cat_id')
      ->get();

      return view('addsubject',compact('data'));
   }

   public function dynamicsem1(Request $request){
      $courseid = $request->id;
      $semlist = Coursedata::select('total_sem')
                  ->where('id','=',$courseid)
                  ->first();

      if (!$semlist) {
          return response()->json(['total_sem' => []]);  
      }

      $semext = Semesterdata::where('course_id', '=', $courseid)
        ->pluck('semester_num');
      
      $semesters = [];
      for ($i = 1; $i <= $semlist->total_sem; $i++) {
         if(!in_array($i,$semext->toArray())) continue;
          $semesters[] = [
              'id' => $i,
              'name' => 'Semester ' .(string) $i 
          ];
      }
      return response()->json($semesters);
  }

  public function dynamiccat1(Request $request){
   $courseid = $request->courseid;
   $sem_num = $request->semnum;
   $catname = [];
   $semlist = Semesterdata::select('category_ids')
               ->whereRaw('course_id = ? AND semester_num = ?',[$courseid,$sem_num])
               ->first();
   if($semlist){
      $categoryid = explode(',',$semlist->category_ids);
      foreach($categoryid as $cid){

         $category = Categorydata::select('id','catabb')
         ->where('id','=',$cid)->first();

         if ($category) {
            $catname[] = [
               'id' => $category->id,
               'name'=>$category->catabb,
            ];
      }
      }
   }
   return response()->json($catname);
  }

   public function dynamicsem($catid){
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
    
   public function getsubjectmodel(Request $request){

        $subid = $request->id;
        $subname = "";

        if($subid > 0){
            $subdata = Subjectdata::select('cat_id','sub_name')
            ->where('id','=',$subid)
            ->first();
            $catdata =  DB::table('categorytb')
                        ->select('id','catname')
                        ->where('id','=',$subdata->cat_id)->first();
            //dump($catdata->id);
            $subname = $subdata->sub_name;
        }
        
        $catlist = Categorydata::select('id','catname')->get();
        $htmltxt ='<form id = "subjectform">
        <div class="modal-body">
           <div class="row">
              <input type="hidden" name="subid" id="subid" value = "'.$subid.'">

              <div class="col-lg-6 col-md-6 col-12">
                 <div class="form-group">
                                 <label>Select Category</label>
                                 <div class="custom-select">
                                    <select class="form-control form-control-sm" name="subcat" id="subcat">
                                       <option value="0" selected>Select category</option>';
                                       if($subid > 0){
                                          foreach($catlist as $clist){
                                              $selected = ($clist->id == $catdata->id) ? 'selected' : '';
                                              $htmltxt .= '<option value="' . $clist->id . '" ' . $selected . '>' . $clist->catname. '</option>';
                                          }
                                         }else{
                                          foreach($catlist as $clist){
                                              $htmltxt .= '<option value="'.$clist->id.'">'.$clist->catname.'</option>';
                                          }
                                         }
                                    $htmltxt .='</select>
                                 </div>
                        </div>
              </div>

              <div class="col-lg-6 col-md-6 col-12">
                 <div class="form-group">
                    <label>Enter Subject</label>
                    <input type="text" name="subname" id="subname" class="form-control" placeholder="Enter Subject Name" value="'.$subname.'">
                 </div>
              </div>

              </div>
           </div>
        </div>
      </form>';
      return response()->json($htmltxt);
}

   public function insertupdate(Request $request){

      $validator =  Validator::make($request->all(),[
         'subcat' => 'required',
         'subname'=> 'required|string|regex:/^[a-zA-Z\s]+$/|max:255',
      ]);

      if ($validator->fails()) {
          return back()->withErrors($validator); 
      }
     
      if($request->subid > 0){
         $data = Subjectdata::whereId($request->subid)->update([
            'cat_id' => $request ->input('subcat'),
            'sub_name' => $request ->input('subname'),
         ]);
      }else{
         $data = Subjectdata::create([
            'cat_id' => $request ->input('subcat'),
            'sub_name' => $request ->input('subname'),
         ]);
      }
      return back()->with('success');
   }

   function deletedata(Request $request){
      $subid = $request->id;
      $data =  Subjectdata::whereId($subid)->delete();
      return back()->with('success');
  }
}
