<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categorydata;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showmodel(Request $request){
        $cid = $request->input('id');
        if($cid == 0){
            $cname = "";
            $cabb = "";
        }else{
            $cdata = DB::table('categorytb')
            ->select('catname','catabb')
            ->where('id','=',$cid)
            ->first();
            $cname = $cdata->catname;
            $cabb = $cdata->catabb;
        }
        $htmlcontent = '<form id = "categoryform">
                  <div class="modal-body">
                     <div class="row">
                        <input type="hidden" name="categoryid" id="categoryid" value = "'.$cid.'">
                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Category Name</label>
                              <input type="text" name="catname" id="catname" class="form-control" placeholder="Enter Category name" value="'.$cname.'">
                           </div>
                        </div>


                        <div class="col-lg-6 col-md-6 col-12">
                           <div class="form-group">
                              <label>Category Abbrevation</label>
                              <input type="text" name="catabb" id="catabb" class="form-control" placeholder="Enter Category abbrevation" value="'.$cabb.'">
                           </div>
                        </div>

                     </div>
                  </div>
            </form>';

            return response()->json($htmlcontent);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator =  Validator::make($request->all(),[
            'catname' => 'required|string|regex:/^[a-zA-Z\s&]+$/|max:255',
            'catabb' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:255',
         ]);
 
         if ($validator->fails()) {
            return back()->withErrors($validator); 
         }

        $data = DB::table('categorytb')
            ->select('catname','catabb')
            ->whereRaw('catname = ? OR catabb = ?',[$request->catname,$request->catabb])
            ->exists();

        $response = [];
        if($request->input('categoryid') > 0)
        {
            if($data){
                $catval = DB::table('categorytb')
                ->select('id')
                ->whereRaw('catname = ? OR catabb = ?',[$request->catname, $request->catabb])
                ->first();
                if($catval->id != $request->input('categoryid'))
                {
                    session()->flash('error',"category cannot be updated");
                    $response['status'] = 'error';
                    $response['message'] = session('error');
                }
                else{
                    $updata = Categorydata::where('id',$catval->id)
                    ->update([
                        'catname' => $request->catname,
                        'catabb' => $request->catabb
                    ]);
                    session()->flash('success',"category updated successfully");
                    $response['status'] = 'success';
                    $response['message'] = session('success');
                }
            }
        }
        else{
            if($data)
            {
                session()->flash('error',"category already exits");
                $response['status'] = 'error';
                $response['message'] = session('error');
            }else{
                $cat = Categorydata::create([
                    'catname' => $request->catname,
                    'catabb' => $request->catabb,
                ]);
                session()->flash('success',"category inserted successfully");
                $response['status'] = 'success';
                $response['message'] = session('success');
            }
        }
        return response()->json($response);
    }

    /**
     * Display the specified resource.
    */
    public function addcategory(Request $request)
    {
        $catdata = DB::table('categorytb')
        ->select('id','catname','catabb')
        ->get();
        return view('addcategory',compact('catdata'));
    }

    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delcategorydata(Request $request)
    {
        $deldata = DB::table('categorytb')
        ->where('id','=',$request->id)
        ->delete();
        return back();
    }
}
