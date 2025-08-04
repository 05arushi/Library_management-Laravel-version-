<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\bookdata;
use App\Models\Coursedata;
use App\Models\Categorydata;
use App\Models\Semesterdata;
use App\Models\Subjectdata;
use App\Models\Addtocart;
use App\Models\Favouritebook;
use App\Models\Userdata;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function addbook(Request $request){
      
      if($request->session()->get('role') =='admin' || $request->session()->get('role') =='Librarian'){
         $bookdata = DB::table('book')
                     ->select('id','book_name','book_img')
                     ->get();
      }
      else if( $request->session()->get('role') =='Staff'){

         $bookdata = DB::table('book')
            ->leftJoin('issuerequest as issq', function($join) {
               $join->on('issq.book_id', '=', 'book.id')
                     ->where('issq.status', '=', 0); 
            })
            ->select(
               'book.id',
               'book.book_name',
               'book.book_img',
               'book.book_course',
               'book.book_quantity',
               DB::raw('COUNT(issq.book_id) as book_count'),
               DB::raw('
                     CASE 
                        WHEN (book.book_quantity - COUNT(issq.book_id)) < 0 
                        THEN 0 
                        ELSE (book.book_quantity - COUNT(issq.book_id)) 
                     END as avl_book
               ')
            )
            ->groupBy('book.id', 'book.book_name', 'book.book_img', 'book.book_course', 'book.book_quantity')
            ->get();
     
      }
      else{

         $bookdata = DB::table('book')
            ->leftJoin('issuerequest as issq', function($join) use ($request) {
               $join->on('issq.book_id', '=', 'book.id')
                     ->where('issq.student_id', '=', $request->session()->get('id'))
                     ->where('issq.is_return', '=', 0);
            })
            ->select(
               'book.id',
               'book.book_name',
               'book.book_img',
               'book.book_course',
               'book.book_quantity',
               DB::raw('COUNT(issq.book_id) as book_count'),
               DB::raw('
               CASE 
                   WHEN (book.book_quantity - COUNT(issq.book_id)) < 0 
                   THEN 0 
                   ELSE (book.book_quantity - COUNT(issq.book_id)) 
               END as avl_book
               ')
            )
            ->where('book.book_course', '=', $request->session()->get('course'))
            ->groupBy('book.id', 'book.book_name', 'book.book_img', 'book.book_course', 'book.book_quantity')
            ->get();

      }

      return view('addbooks',compact('bookdata'));
    }

    public function bookdetails(Request $request){
      //dd($request->id);
      $bookdet = bookdata::select('book_name','book_pub','book_author','book_quantity')
                  ->where('id','=',$request->id)->first();

      return response()->json($bookdet);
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

    public function dynamicsubject1(Request $request) {
        //dd($request->catid);
        $catid = $request->catid;
        $subnames = []; 

        $subjectnames = Subjectdata::select('id', 'sub_name')
                                   ->where('cat_id', '=', $catid)
                                   ->get();

        //dd($subjectnames->sub_name);

        foreach($subjectnames as $subject) {
            $subnames[] = [
                'id' => $subject->id,
                'name' => $subject->sub_name
            ];
        }
    
        return response()->json($subnames);
    }
    
    public function dynamicsubject($catid) {

      $subnames = []; 
      $subjectnames = Subjectdata::select('id', 'sub_name')
                                 ->where('cat_id', '=', $catid)
                                 ->get();
      //dd($subjectnames->sub_name);

      foreach($subjectnames as $subject) {
          $subnames[] = [
              'id' => $subject->id,
              'name' => $subject->sub_name
          ];
      }
  
      return $subnames;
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
       
    public function dynamiccat($semid,$courseid){


      $semlist = Semesterdata::select('category_ids')
                  ->where('semester_num','=',$semid)
                  ->where('course_id','=',$courseid)
                  ->first();
   
      $categoryid = explode(',',$semlist->category_ids);
      $catname = [];

      foreach($categoryid as $cid){
   
         $category = Categorydata::select('id','catname')
         ->where('id','=',$cid)->first();
   
         if ($category) {
            $catname[] = [
               'id' => $category->id,
               'name'=>$category->catname,
            ];
         }
      }
        
      return $catname;
    }
    
    public function dynamicsem($courseid){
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
      return $semesters;
    }

    public function getbookmodel(Request $request){

        $bookid = $request->id;
        $bookname=$pubname=$auname=$bookquant=$selcourse=$selsem=$selcat=$selsub="";

        if($bookid > 0)
        {
            $bookdet = bookdata::where('id','=',$bookid)->first();
            $bookname = $bookdet->book_name;
            $pubname = $bookdet->book_pub;
            $auname = $bookdet->book_author;
            $bookquant = $bookdet->book_quantity;
            $selcourse = Coursedata::select('id','course_abb')->where('id','=',$bookdet->book_course)->first();
            $selsem =  $bookdet->book_sem;
            $selcat = $bookdet->book_category;
            $selsub = $bookdet->book_subject;
        }

        $courselist = Coursedata::select('id','course_abb')->get();
        $htmltxt = '<form id = "bookform" enctype="multipart/form-data">
                  <div class="modal-body">
                     <div class="row">
                        <input type="hidden" name="bookid" id="bookid" value = "'.$bookid.'">

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Book Name</label>
                              <input type="text" name="bookname" id="bookname" class="form-control" placeholder="Enter book name" value="'.$bookname.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                                 <label>Select Course</label>
                                 <div class="custom-select">
                                 <div class="addData">
                                    <select class="form-control form-control-sm" name="selcourse" id="selcourse" onchange ="dynamicdropsem();">
                                       <option value="0" selected>Select course</option>';
                                       if($bookid > 0){
                                        foreach($courselist as $clist){
                                            $selected = ($clist->id == $selcourse->id) ? 'selected' : '';
                                            $htmltxt .= '<option value="' . $clist->id . '" ' . $selected . '>' . $clist->course_abb . '</option>';
                                        }
                                       }else{
                                        foreach($courselist as $clist){
                                            $htmltxt .= '<option value="'.$clist->id.'">'.$clist->course_abb.'</option>';
                                        }
                                       }
                                    $htmltxt .='</select>
                                    <a href="/addcourse" target="_blank" class ="adjustplus"><i class="fa fa-plus-circle" aria-hidden="true"></i></a>
                                 </div>
                                </div>
                        </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                                 <label>Select Semester</label>
                                 <div class="custom-select">
                                 <div class="addData">
                                    <select class="form-control form-control-sm" name="semnum" id="semnum" onchange="dynamicdropcat()">
                                     <option value="0" selected>Select semester</option>';
                                     if($bookid > 0)
                                     {
                                       $tsem = $this->dynamicsem($selcourse->id);
                                       foreach ($tsem as $key => $value) {
                                          $selected = ($value['id'] == $selsem) ? 'selected' : '';
                                          $htmltxt .= '<option value="' . $value['id'] . '"'.$selected.'>' . $value['name'] . '</option>';
                                       }
                                     }
                                    $htmltxt .='</select>
                                    <a href="/addsem" target="_blank" class ="adjustplus"><i class="fa fa-plus-circle" aria-hidden="true"></i></a>
                                 </div>
                                 </div>
                        </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                                 <label>Select Category</label>
                                 <div class="custom-select">
                                  <div class="addData">
                                    <select class="form-control form-control-sm" name="catname" id="catname" onchange ="dynamicdropsub()">
                                       <option value="0" selected>Select category</option>';
                                       if($bookid > 0)
                                       {
                                          $scat = $this->dynamiccat($selsem,$selcourse->id);
                                          foreach ($scat as $key => $value) {
                                             $selected = ($value['id'] == $selcat) ? 'selected' : '';
                                             $htmltxt .= '<option value="' . $value['id'] . '"'.$selected.'>' . $value['name'] . '</option>';
                                          }
                                       }
                                    $htmltxt .='</select>
                                    <a href="/addcategory" target="_blank" class ="adjustplus"><i class="fa fa-plus-circle" aria-hidden="true"></i></a>
                                 </div>
                                 </div>
                        </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Select Subject</label>
                              <div class="custom-select">
                              <div class="addData">
                              <select class="form-control form-control-sm" name="subject" id="subject">
                                       <option value="0" selected>Select Subject</option>';
                                       if($bookid > 0){
                                          $sub = $this->dynamicsubject($selcat);
                                          foreach ($sub as $key => $value) {
                                             $selected = ($value['id'] == $selsub) ? 'selected' : '';
                                             $htmltxt .= '<option value="' . $value['id'] . '"'.$selected.'>' . $value['name'] . '</option>';
                                          }
                                       }
                                    $htmltxt .='</select>
                                    <a href="/addsubject" target="_blank" class ="adjustplus"><i class="fa fa-plus-circle" aria-hidden="true"></i></a>
                                 </div>
                                 </div>
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Publisher</label>
                              <input type="text" name="pubname" id="pubname" class="form-control" placeholder="Enter publisher name" value="'.$pubname.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Author</label>
                              <input type="text" name="authname" id="authname" class="form-control" placeholder="Enter author name" value="'.$auname.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Quantity</label>
                              <input type="text" name="quant" id="quant" class="form-control" placeholder="Enter total numer of books" value="'.$bookquant.'">
                           </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group">
                                <label>Upload Book Image</label>
                                  <input type="file" name="bkimage" id="bkimage" class="form-control" accept="image/*">
                            </div>
                        </div>

                     </div>
                  </div>
        </form>';
            
        return response()->json($htmltxt);
    }

   public function insertbookdata(Request $request){

         if($request->hasFile('bkimage')){
             $validator =  Validator::make($request->all(),[
               'bkimage'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
             ]);
               if ($validator->fails()) {
                  return back()->withErrors($validator); 
               }
         }
         
         $validator =  Validator::make($request->all(),[
            'bookname' => 'required|string|regex:/^[a-zA-Z\s:&,]+$/|max:255',
            'selcourse' => 'required',
            'semnum'=> 'required',
            'catname' => 'required',
            'subject' => 'required',
            'pubname'=> 'required|string|regex:/^[a-zA-Z\s-]+$/|max:255',
            'authname'=> 'required|string|regex:/^[a-zA-Z\s,&.]+$/|max:255',
            'quant'=> 'required|integer|max:255'
         ]);
         
         if ($validator->fails()) {
            return back()->withErrors($validator); 
         }
         
         if($request->bookid > 0)
         {
            
            if ($request->hasFile('bkimage')) {
               $file_name=$_FILES['bkimage']['name'];
               $tempfile=$_FILES['bkimage']['tmp_name'];
               $folder='img/'.$file_name;
               if(move_uploaded_file($tempfile,$folder))
               {
                  $imagePath = $folder;
               }
            }else{
               $imgpath = bookdata::select('book_img')->whereId($request->bookid)->first();
               $imagePath = $imgpath->book_img;
            }
            
            $data = bookdata::whereId($request->bookid)->update([
               'book_name' => $request->input('bookname'),
               'book_subject' => $request ->input('subject'),
               'book_category'=> $request ->input('catname'),
               'book_course' => $request ->input('selcourse'),
               'book_sem' => $request ->input('semnum'),
               'book_pub'=> $request ->input('pubname'),
               'book_author'=> $request ->input('authname'),
               'book_quantity'=> $request ->input('quant'),
               'book_img' => $imagePath,
            ]);
            
        }else{
         
         $imagePath = null;
    
            if ($request->hasFile('bkimage')) {
                  $file_name=$_FILES['bkimage']['name'];
                  $tempfile=$_FILES['bkimage']['tmp_name'];
                  $folder='img/'.$file_name;
                  if(move_uploaded_file($tempfile,$folder))
                  {
                     $imagePath = $folder;
                  }
            }

               $data = bookdata::create([
                  'book_name' => $request->input('bookname'),
                  'book_subject' => $request ->input('subject'),
                  'book_category'=> $request ->input('catname'),
                  'book_course' => $request ->input('selcourse'),
                  'book_sem' => $request ->input('semnum'),
                  'book_pub'=> $request ->input('pubname'),
                  'book_author'=> $request ->input('authname'),
                  'book_quantity'=> $request ->input('quant'),
                  'book_img' => $imagePath,
            ]);
        }
      return response()->json(['status'=>'success']);

   }

   public function deletedata(Request $request){

      $subid = $request->id;
      $data =  bookdata::whereId($subid)->delete();

      return back()->with('success');
  }

  public function addtocart(Request $request){
      
      $bkdata = bookdata::select('book_quantity')->where('id','=',$request->bookid)->first();
      //dd($bkdata->book_quantity);
      $bookext = Addtocart::select(['student_id','book_id'])
         ->where('student_id','=',$request->studentid)
         ->where('book_id','=',$request->bookid)->exists();

      if($bookext || $bkdata->book_quantity <= 0){
         return response()->json(['status'=>'error']);
      }

      $cartdata = Addtocart::create([
         'student_id' => $request->studentid,
         'book_id'=>$request->bookid,
      ]);

      $cartcount = Addtocart::select([
         'student_id','book_id'
      ])->where('student_id', $request->studentid)->get()->count();

      return response()->json($cartcount);

  }

  //for the header
  public function cartcount(Request $request){

   $cartcount = Addtocart::select([
      'student_id','book_id'
   ])->where('student_id', $request->studentid)->get()->count();

   return response()->json($cartcount);
  }

  public function getsuggestion(Request $request){

      $option = $request->selectdata;
      $studentid = $request->studentid;
      $studcourse = Userdata::select('course_id')->where('id','=',$studentid)->first();
      $data = $request->indata;
      $bookdata ="";

      switch($option){
         case 'book':
            $bookdata=bookdata::select('id','book_name','book_img','book_course','book_author','book_pub','book_quantity')
            ->where('book_course','=', $studcourse->course_id)
            ->where('book_name','LIKE', $data.'%')
            ->get();
            if(!$bookdata){
               return response()->json(['status'=>'error']);
            }
            break;

         case 'author':
            $bookdata=bookdata::select('id','book_name','book_img','book_course','book_author','book_pub','book_quantity')
            ->where('book_course','=', $studcourse->course_id)
            ->where('book_author','LIKE', $data.'%')
            ->get();
            if(!$bookdata){
               return response()->json(['status'=>'error']);
            }
            break;

         case 'publisher':
            $bookdata=bookdata::select('id','book_name','book_img','book_course','book_author','book_pub','book_quantity')
            ->where('book_course','=', $studcourse->course_id)
            ->where('book_pub','LIKE', $data.'%')
            ->get();
            if(!$bookdata){
               return response()->json(['status'=>'error']);
            }
            break;

         case 'subject':
            $bksubj =  Subjectdata::select('id')
                     ->where('sub_name','LIKE',$data.'%')->get();
            if(!$bksubj){
               return response()->json(['status'=>'error']);
            }
            $bookdata = $bksubj->map(function ($sub){
               return Bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
               ->where('book_subject', '=', $sub->id)
               ->get();
            })->flatten();
            if(!$bookdata){
               return response()->json(['status'=>'error']);
            }
            break;

         case 'favourite':
            $favbook = Favouritebook::select('book_id')->where('student_id','=',$studentid)->get();
            if(!$favbook){
               return response()->json(['status'=>'error']);
            }
            $bookdata = $favbook->map(function ($fav) {
               return Bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
                  ->where('id', '=', $fav->book_id)
                  ->get();
            })->flatten();
            if(!$bookdata){
               return response()->json(['status'=>'error']);
               }
               break;

            default:
               return response()->json(['status'=>'invalid selection']);
               break;
      }
      //displaying the fetched book cards
      $html = '';
      if($bookdata->count()){
      foreach ($bookdata as $data) {
         $html .= '<div class="col-lg-3 col-md-4 col-6 mb-4 bookCard" id="book-'.$data->id.'">
                     <div class="logoBooks">
                        <div class="card-container">
                           <div class="icon-container">
                              <i class="material-icons">counter_7</i>
                              <span class="number" id="icon-number">'.$data->book_quantity.'</span>
                           </div>';

         if ($data->book_img) {
            $html .= '<img src="'.$data->book_img.'">';
         } else {
            $html .= '<img src="img/nobook.jpg">';
         }

         $html .= '<p class="bk-auth">
                  <b>'.$data->book_name.'</b></p>

                  <div class="overlay">
                     <div class="action-btn btn-pass1">
                     
                        <a tabindex="0" class="iconBox Boxicon2" role="button">
                           <i class="material-icons" onclick = "sendrequest(['.$data->id .'],'.session('id').')">send</i>
                        </a>

                        <a tabindex="0" class="iconBox Boxicon2" role="button">
                           <i class="material-icons" onclick ="favbook(this,'.$data->id.','.session('id').');">star</i>
                        </a>

                        <a tabindex="0" class="iconBox Boxicon2" role="button" id="bk-popover-{{$data->id}}" data-toggle="popover" data-trigger="focus" title="" data-content="">
                           <i class="material-icons" onclick ="showdetails('.$data->id.')">info</i>
                        </a>

                        <a tabindex="0" class="iconBox Boxicon2" role="button">
                           <i class="material-icons" onclick = "addcart('.$data->id.','.session('id').');">add_shopping_cart</i>
                        </a>

                     </div>
                  </div>

                  </div>
               </div>
            </div>';
         }
      }
      else{
         $html .= '<p style="text-align:center;"> No Book Found </p>';
      }
      return compact('html');
  }  

  public function addtofav(Request $request){

      $favbookext = Favouritebook::select('student_id','book_id')
                  ->where('student_id','=',$request->studentid)
                  ->where('book_id','=',$request->bookid)->exists();

      $cartbook = Addtocart::select([
         'student_id','book_id'
      ]) ->where('student_id','=',$request->studentid)
      ->where('book_id','=',$request->bookid)->exists();

      if($favbookext && $cartbook){
         return response()->json([
            'status' => 'error',
            'message' => 'Book already exists in favourites'
      ]);
      }else{
         $favbook = Favouritebook::create([
            'student_id' => $request->studentid,
            'book_id'=>$request->bookid,
         ]);
      }
      return response()->json(['status' => 'success', 'message' => 'added to favourites']);
  }

  public function removefromfav(Request $request){

      $favbookext = Favouritebook::select('student_id','book_id')
                  ->where('student_id','=',$request->studentid)
                  ->where('book_id','=',$request->bookid)->exists();

      if($favbookext){

         $favbkdel =Favouritebook::where('student_id','=',$request->studentid)
         ->where('book_id','=',$request->bookid)->delete();

         return response()->json(['status' => 'success']);
      }else{
         
         return response()->json(['status' => 'error']);
      }
  }

  public function viewcartpage(Request $request){

   $bookdata = "";

   //dd($request->session()->get('id'));
      $cartdata =  Addtocart::select([
         'student_id','book_id'
      ]) ->where('student_id','=',$request->session()->get('id'))->get();

      $bookdata = $cartdata->map(function ($cart){
         return Bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
         ->where('id', '=', $cart->book_id)
         ->get();
      })->flatten();

      // dd($bookdata);

   return view('cartpage',compact('bookdata'));

  }

  public function removefromcart(Request $request){
      $delcart = Addtocart::where('student_id','=',$request->studentid)
                     ->where('book_id','=',$request->bookid)->delete();

      return back();
  }

  public function favbooks(Request $request){

   $bookdata ="";

   $favdata = DB::table('favourite')
   ->select('id','book_id','student_id')
   ->where('student_id','=',$request->session()->get('id'))
   ->get();

   foreach($favdata as $favbook){
      $bookdata = DB::table('book')
      ->select('id','book_name','book_img','book_course','book_quantity')
      ->where('id','=',$favbook->book_id )
      ->get()->flatten();
   }

   // dd($bookdata);
   return view('favouritebooks',compact('bookdata'));
  }
}
