<?php

namespace App\Http\Controllers;

use App\Models\bookdata;
use App\Models\Coursedata;
use App\Models\Categorydata;
use App\Models\Semesterdata;
use App\Models\Subjectdata;
use App\Models\Addtocart;
use App\Models\Favouritebook;
use App\Models\Notification;
use App\Models\IssueRequest;
use App\Models\Messages;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Models\Userdata;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Laravel\Sanctum\PersonalAccessToken;

use Illuminate\Http\Request;

class ApiController extends Controller
{
    //this is the usercontroller functions
    public function showUser(Request $request)
    {
        $user = DB::table('usertb')
            ->where('id', $request->id)->first();
        return response()->json(['user' => $user]);
    }

    public function home(Request $request)
    {
        $uid = $request->query('uid');
        $urole = $request->query('urole');

        if ($urole == 'student') {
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
                ->where('st.id', '=', $uid)
                ->first();
        } else if ($urole == 'Staff') {
            $userdata = DB::table('usertb')->select('id', 'first_name', 'last_name', 'username')
                ->where('id', '=', $uid)->first();
        }
        // fetching admin data
        else if ($urole == 'Admin' || $urole == 'Librarian') {

            $admindata = DB::table('usertb')->select('id', 'first_name', 'last_name')->where('id', '=', $uid)->first();

            // Count total students
            $totalStudents = DB::table('usertb')
                ->where('role', 3)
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
                'name' =>  $admindata->first_name . ' ' . $admindata->last_name,
                'totalstu' => $totalStudents,
                'totalbk' => $totalBooks,
                'issbooks' => $totalIssues,
                'overdue' => $overdue,
            ];
        }

        return response()->json($userdata);
    }

    public function getbooksdet(Request $request)
    {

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

    public function allotedbook()
    {

        $data = DB::table('issuerequest')
            ->where('issuerequest.status', '=', 1)
            ->where('issuerequest.is_return', '==', 0)
            ->join('book', 'book.id', '=', 'issuerequest.book_id')
            ->join('usertb', 'usertb.id', '=', 'issuerequest.student_id')
            ->join('coursetb', 'coursetb.id', '=', 'book.book_course')
            ->join('categorytb', 'categorytb.id', '=', 'book.book_category')
            ->select(
                'issuerequest.id',
                'book.book_name',
                'book.book_quantity',
                'usertb.enrollment_id',
                'coursetb.course_name',
                'categorytb.catname'
            )
            ->get();

        return response()->json(['data' => $data]);
    }

    public function show(Request $request)
    {

        $user = DB::table('usertb')
            ->where('id', $request->get('id'))->first();

        return response()->json(['myprofile' => $user]);
    }

    public function login(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'loginid' => 'required|string|max:255|min:5|alpha_dash',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Userdata::where('username', $request->loginid)
            ->orwhere('enrollment_id', '=', $request->loginid)
            ->first();

        if ($user) {
            $isHashed = preg_match('/^\$2[aby]?\$/', $user->password);

            $passwordMatches = $isHashed
                ? Hash::check($request->password, $user->password)
                : $request->password === $user->password;

            if ($passwordMatches) {
                $token = $user->createToken('react-app')->plainTextToken;
                return response()->json([
                    'access_token' => $token,
                    'user' => $user
                ], 200);
                // return response()->json($user);
            } else {
                return response()->json([
                    'errors' => [
                        'password' => 'The provided password is incorrect.'
                    ]
                ], 400);
            }
        } else {
            return response()->json([
                'errors' => [
                    'loginid' => 'The provided Userid does not exist.'
                ]
            ], 400);
        }
    }

    public function signup(Request $request)
    {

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
            return response()->json([
                'errors' => $validator->errors(),
                'status' => "failed"
            ], 422);
        }

        $request->validate([
            'fname' => 'required|string|alpha|max:255',
            'lname' => 'required|string|alpha|max:255',
            'username' => 'required|string|unique:usertb,username|max:255|min:5|alpha_dash',
            'email' => 'required|email|unique:usertb,email|max:255',
            'password' => 'required|string|min:8',
            'reppassword' => 'required|string|same:password',
            'phoneno' => 'required|numeric|digits:10',
        ]);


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


        return response()->json([
            'status' => "success"
        ]);
    }

    public function requestedbook(Request $request)
    {

        $bkreq = DB::table('issuerequest as ir')
            ->join('usertb as stdata', 'ir.student_id', '=', 'stdata.id')
            ->join('book as bk', 'ir.book_id', '=', 'bk.id')
            ->join('coursetb as course', 'bk.book_course', '=', 'course.id')
            ->join('categorytb as cat', 'bk.book_category', '=', 'cat.id')
            ->join('subject as sub', 'sub.id', '=', 'bk.book_subject')
            ->select(
                'ir.book_id',
                'ir.student_id',
                'stdata.first_name',
                'stdata.last_name',
                'stdata.enrollment_id',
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
                'cat.catname'
            )
            ->where('ir.id', '=', $request->id)
            ->first();

        return response()->json($bkreq);
    }

    public function bookrequests(Request $request)
    {

        //only for admin end
        $data = DB::table('issuerequest')
            ->where('issuerequest.status', '=', 0)
            ->join('book', 'book.id', '=', 'issuerequest.book_id')
            ->join('usertb', 'usertb.id', '=', 'issuerequest.student_id')
            ->join('coursetb', 'coursetb.id', '=', 'book.book_course')
            ->join('categorytb', 'categorytb.id', '=', 'book.book_category')
            ->select(
                'issuerequest.id',
                'book.book_name',
                'book.book_quantity',
                'usertb.enrollment_id',
                'coursetb.course_name',
                'categorytb.catname'
            )
            ->get();

        return response()->json($data);
    }

    public function viewcategory(Request $request)
    {

        $catdata = DB::table('categorytb')
            ->select('id', 'catname', 'catabb')
            ->get();

        return response()->json($catdata);
    }

    public function catmodel(Request $request)
    {

        $cid = $request->id;
        $catdet = [
            'catid' => $cid,
            'catname' => '',
            'catabb' => ''
        ];
        if ($cid != 0) {
            $cdata = DB::table('categorytb')
                ->select('catname', 'catabb')
                ->where('id', '=', $cid)
                ->first();

            $catdet = [
                'catid' => $cid,
                'catname' => $cdata->catname,
                'catabb' => $cdata->catabb
            ];
        }
        return response()->json($catdet);
    }

    public function storecat(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'catname' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:255',
            'catabb'  => 'required|string|regex:/^[A-Z]+$/|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $data = DB::table('categorytb')
            ->where('catname', $request->catname)
            ->orWhere('catabb', $request->catabb)
            ->exists();

        $response = [];

        try {
            if ($request->catid > 0) {
                if ($data) {
                    $catval = DB::table('categorytb')
                        ->select('id')
                        ->where('catname', $request->catname)
                        ->orWhere('catabb', $request->catabb)
                        ->first();
                    if ($catval && $catval->id != $request->catid) {
                        $response['status'] = 'error';
                        $response['message'] = 'Category cannot be updated as it already exists with the same name or abbreviation.';
                    } else {
                        Categorydata::where('id', $request->catid)
                            ->update([
                                'catname' => $request->catname,
                                'catabb'  => $request->catabb,
                            ]);

                        $response['status'] = 'updated';
                        $response['message'] = 'Category updated successfully.';
                    }
                } else {
                    Categorydata::where('id', $request->catid)
                        ->update([
                            'catname' => $request->catname,
                            'catabb'  => $request->catabb,
                        ]);

                    $response['status'] = 'updated';
                    $response['message'] = 'Category updated successfully.';
                }
            } else {
                if ($data) {
                    $response['status'] = 'error';
                    $response['message'] = 'Category already exists with the same name or abbreviation.';
                } else {
                    Categorydata::create([
                        'catname' => $request->catname,
                        'catabb'  => $request->catabb,
                    ]);
                    $response['status'] = 'Inserted';
                }
            }
        } catch (\Exception $e) {
            $response['status'] = 'error';
            $response['message'] = 'An error occurred while processing your request: ' . $e->getMessage();
        }

        return response()->json($response);
    }

    public function delcategorydata(Request $request)
    {
        $deldata = DB::table('categorytb')
            ->where('id', '=', $request->id)
            ->delete();

        return response()->json($deldata);
    }

    public function subjectdata()
    {

        $data = DB::table('categorytb')
            ->select('categorytb.id', 'catname', 'subject.sub_name as subname', 'subject.id as sub_id')
            ->join('subject', 'categorytb.id', '=', 'subject.cat_id')
            ->get();

        return response()->json($data);
    }

    public function getsubjectmodel(Request $request)
    {

        $subid = $request->id;
        $catlist = Categorydata::select('id', 'catname')->get();

        $subdet = [
            'subid' => $subid,
            'subdata' => [],
            'catlist' => $catlist,
            'catdata' => [],
        ];

        if ($subid > 0) {

            $subdata = Subjectdata::select('cat_id', 'sub_name')
                ->where('id', '=', $subid)
                ->first();

            $catdata =  DB::table('categorytb')
                ->select('id', 'catname')
                ->where('id', '=', $subdata->cat_id)->first();

            $subname = $subdata->sub_name;

            $subdet = [
                'subid' => $subid,
                'subdata' => $subdata,
                'catlist' => $catlist,
                'catdata' => $catdata,
            ];
        }
        return response()->json($subdet);
    }

    public function updatesubject(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'subcat' => 'required',
            'subname' => 'required|string|regex:/^[a-zA-Z\s]+$/|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        $response = '';

        if ($request->subid > 0) {
            $data = Subjectdata::whereId($request->subid)->update([
                'cat_id' => $request->subcat,
                'sub_name' => $request->subname,
            ]);
            $response = 'updated';
        } else {
            $data = Subjectdata::create([
                'cat_id' => $request->subcat,
                'sub_name' => $request->subname,
            ]);
            $response = 'inserted';
        }
        return response()->json($response);
    }

    function deletesub(Request $request)
    {
        $subid = $request->id;
        $data =  Subjectdata::whereId($subid)->delete();
        if ($data == 1)
            return response()->json(true);

        return response()->json(false);
    }

    public function coursedata()
    {

        $coursedata = Coursedata::select('id', 'course_name', 'course_abb', 'total_sem')
            ->get();

        return response()->json($coursedata);
    }

    public function getcoursemodel(Request $request)
    {
        $courseid = $request->id;
        $coursedata = [
            'courseid' => $courseid,
            'coursename' => '',
            'courseabb' => '',
            'totalsem' => ''
        ];

        if ($courseid > 0) {
            $cdata = Coursedata::select('course_name', 'course_abb', 'total_sem')
                ->where('id', '=', $courseid)->first();
            $coursename = $cdata->course_name;
            $courseabb = $cdata->course_abb;
            $tsem = $cdata->total_sem;

            $coursedata = [
                'courseid' => $courseid,
                'coursename' => $coursename,
                'courseabb' => $courseabb,
                'totalsem' => $cdata->total_sem
            ];
        }

        return response()->json($coursedata);
    }

    public function updatecoursedata(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'coursename' => 'required|string|regex:/^[a-zA-Z\s,]+$/|max:255',
            'courseabb' => 'required|string|alpha|max:255',
            'totalsem' => 'required|integer|max:10'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        $response = [];

        $data = Coursedata::select('course_name', 'course_abb')
            ->where('course_name', '=', $request->coursename)
            ->where('course_abb', '=', $request->courseabb)
            ->exists();

        if ($request->courseid > 0 && $data) {
            $cdata = DB::table('coursetb')
                ->select('id')
                ->whereRaw('course_name = ? AND course_abb = ?', [$request->coursename, $request->courseabb])
                ->first();

            if ($cdata->id != $request->courseid) {
                $response['status'] = 'error';
                $response['message'] = 'Cannot be updated as entry exits';
            } else {
                $cdata = Coursedata::whereId($request->courseid)
                    ->update([
                        'course_name' => $request->coursename,
                        'course_abb' =>  $request->courseabb,
                        'total_sem' => $request->totalsem,
                    ]);
                $response['status'] = 'success';
                $response['message'] = 'Update Successfull';
            }
        } else {
            if ($data) {
                $response['status'] = 'error';
                $response['message'] = "Course already exits";
            } else {
                $cdata = Coursedata::create([
                    'course_name' => $request->coursename,
                    'course_abb' =>  $request->courseabb,
                    'total_sem' => $request->totalsem,
                ]);
                $response['status'] = 'success';
                $response['message'] = "Course Added Successfully";
            }
        }
        return response()->json($response);
    }

    public function deletecourse(Request $request)
    {

        $data = Coursedata::where('id', '=', $request->id)->delete();
        if ($data == 1)
            return response()->json(true);

        return response()->json(false);
    }

    public function semdata()
    {

        $data = DB::table('coursetb')
            ->select(
                'coursetb.id as course_id',
                'course_abb',
                'semestertb.id as semid',
                'semestertb.semester_num as semnum',
                DB::raw('GROUP_CONCAT(categorytb.catname) as catnames')
            )
            ->join('semestertb', 'semestertb.course_id', '=', 'coursetb.id')
            ->leftJoin('categorytb', function ($join) {
                $join->on(DB::raw('FIND_IN_SET(categorytb.id, semestertb.category_ids)'), '>', DB::raw('0'));
            })
            ->groupBy('coursetb.id', 'course_abb', 'semid', 'semnum')
            ->get();

        return response()->json($data);
    }

    function deletesem(Request $request)
    {

        $semid = $request->id;
        $data =  Semesterdata::whereid($semid)->delete();
        if ($data == 1)
            return response()->json(true);
        return response()->json(false);
    }

    public function getsemmodel(Request $request)
    {

        if ($request->id) $semid = $request->id;
        else $semid = 0;
        $semdata = [
            'semid' => $semid,
            'catdata' => Categorydata::select('id', 'catname')->get(),
            'courselist' => Coursedata::select('id', 'course_abb')->get(),
            'selcourseid' => 0,
            'maxcat' => " ",
            'semnum' => 0,
            'catids' => [],
        ];


        if ($semid > 0) {
            $data = Semesterdata::select('semester_num', 'course_id', 'maxcat', 'category_ids')
                ->where('id', '=', $semid)->first();

            $semnum = $data->semester_num;
            $maxcat = $data->maxcat;
            $catids = array_map('intval', explode(',', $data->category_ids));
            $semdata = [
                'semid' => $semid,
                'catdata' => Categorydata::select('id', 'catname')->get(),
                'courselist' => Coursedata::select('id', 'course_abb')->get(),
                'selcourseid' => $data->course_id,
                'maxcat' => $maxcat,
                'semnum' => $semnum,
                'catids' => $catids,
            ];
        }

        return response()->json($semdata);
    }

    public function dynamicsem(Request $request)
    {

        $courseid = $request->id;

        $semlist = Coursedata::select('id', 'total_sem')
            ->where('id', '=', $courseid)
            ->first();

        if (!$semlist) {
            return response()->json(['total_sem' => []]);
        }

        $semext = Semesterdata::where('course_id', '=', $courseid)
            ->pluck('semester_num');
        $semesters = [];
        for ($i = 1; $i <= $semlist->total_sem; $i++) {
            if (in_array($i, $semext->toArray())) continue;
            $semesters[] = [
                'id' => $i,
                'name' => 'Semester ' . (string) $i
            ];
        }
        return response()->json($semesters);
    }

    public function dynamicdrop(Request $request)
    {

        $catid = $request->id;

        $semlist = Coursedata::select('total_sem')
            ->where('id', '=', $catid)
            ->first();

        if (!$semlist) {
            return response()->json(['total_sem' => []]);
        }

        $semesters = [];
        for ($i = 1; $i <= $semlist->total_sem; $i++) {
            $semesters[] = [
                'id' => $i,
                'name' => 'Semester ' . (string) $i
            ];
        }

        return response()->json($semesters);
    }

    public function insertsemdata(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'coursename' => 'required|integer|min:1',
            'semnum' => 'required|integer|min:1',
            'totalcat' => 'required|integer|max:10',
            'catoptions' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }


        $data = Semesterdata::select('semester_num', 'course_id')
            ->where('course_id', '=', $request->input('coursename'))
            ->where('semester_num', '=', $request->input('semnum'))
            ->exists();

        if ($request->semid > 0 && $data) {
            Semesterdata::whereId($request->semid)->update([
                'maxcat' => $request->totalcat,
                'category_ids' =>  implode(',', $request->catoptions)
            ]);
            $response['status'] = 'update';
        } else {
            if ($data) {
                $response['status'] = 'error';
            } else {
                $sdata = Semesterdata::create([
                    'semester_num' => $request->semnum,
                    'course_id' => $request->coursename,
                    'maxcat' => $request->totalcat,
                    'category_ids' =>  implode(',', $request->catoptions)
                ]);
                $response['status'] = 'success';
            }
        }
        return response()->json($response);
    }

    //student page

    public function getstudentdata(Request $request)
    {

        $studata = DB::table('usertb')
            ->select(
                'usertb.id',
                'first_name',
                'last_name',
                'gender',
                'phone_no',
                'email',
                'status',
                'enrollment_id',
                'coursetb.course_name as course_name'
            )
            ->join('coursetb', 'usertb.course_id', '=', 'coursetb.id')
            ->where('role', '=', 3)
            ->get();

        return response()->json($studata);
    }

    public function showstudentmodel(Request $request)
    {

        $stud_id = $request->id;
        $coursedet = Coursedata::select('id', 'course_abb', 'course_name')->get();
        $Studata = [
            'stud_id' => $stud_id,
            'fname' => '',
            'lname' => '',
            'gender' => '',
            'pno' => '',
            'mail' => '',
            'eid' => '',
            'status' => 1,
            'coursedet' => $coursedet
        ];
        if ($stud_id > 0) {
            $studata = Userdata::select('first_name', 'last_name', 'gender', 'course_id', 'phone_no', 'email', 'status', 'enrollment_id')
                ->whereId($stud_id)->first();
            $Studata = [
                'stud_id' => $stud_id,
                'fname' =>  $studata->first_name,
                'lname' => $studata->last_name,
                'gender' => $studata->gender,
                'pno' => $studata->phone_no,
                'mail' => $studata->email,
                'eid' => $studata->enrollment_id,
                'status' => $studata->status,
                'coursedet' => $coursedet,
                'course_id' => $studata->course_id,
            ];
        }
        return response()->json($Studata);
    }

    public function genpass($loginid)
    {

        //generating password and token
        $password = Str::password(8, true, true, false, false);
        $api_token = Str::random(60);
        //calling the mail controller
        $mailcontroller = new emailController;
        $mailcontroller->sendEmail($loginid, $password, $api_token, 'loginmail');

        return ['password' => $password, 'api_token' => $api_token];
    }

    public function getstudid(Request $request)
    {

        $courseid = $request->id;
        $cdata = Coursedata::select('course_abb')->whereId($courseid)->first();
        $courseabb = $cdata->course_abb;
        $currentYear = now()->year;
        $entries = Userdata::select('id', 'enrollment_id')->where('course_id', '=', $courseid)->where('role', '=', 3)->get();
        $entry = $entries->last();
        if (!$entry) {
            $sequencenum = 1;
            $seqnum = str_pad($sequencenum, 4, '0', STR_PAD_LEFT);
        } else {
            $sequencenum = substr($entry->enrollment_id, -4);
            $seqnum = (int)$sequencenum;
            $seqnum++;
            $seqnum = str_pad($seqnum, 4, '0', STR_PAD_LEFT);
        }
        $enrollid = $courseabb . $currentYear . $seqnum;
        return response()->json($enrollid);
    }

    public function insertupdatestudata(Request $request)
    {

        $stuid = $request->studentid;

        $baseValidation = [
            'firstname' => 'required|string|alpha|max:255',
            'lastname' => 'string|alpha|max:255',
            'gender' => 'required|alpha|max:1',
            'studcourse' => 'required',
            'phoneno' => 'required|integer|min:10',
            'stumail' => 'required|email|max:255',
            'studstatus' => 'required',
            'enrollid' => 'required',
        ];

        if ($stuid == 0) {
            $baseValidation['stumail'] .= '|unique:usertb,email';
        }

        $request->validate($baseValidation);

        $loginid = $request->enrollid;

        if ($stuid > 0) {

            $sdata = Userdata::select('enrollment_id')->whereId($stuid)->first();
            $entereid = $request->enrollid;
            if ($entereid != $sdata->enrollment_id) {

                $result = $this->genpass($loginid);
                $password = $result['password'];
                $api_token = $result['api_token'];

                $studata = Userdata::whereId($stuid)->update([
                    'course_id' => $request->studcourse,
                    'enrollment_id' => $request->enrollid,
                    'password' => Hash::make($password),
                    'token' => $api_token,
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

            return response()->json('Updated');
        } else {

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
                'token' => $api_token,
                'position' => 'student',
                'role' => 3,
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
        return response()->json('Inserted');
    }

    public function deletestudata(Request $request)
    {

        $stud_id = $request->id;
        $deldata = Userdata::whereId($stud_id)->delete();

        return response()->json($deldata);
    }

    //book data
    public function showbook(Request $request)
    {

        if ($request->query('urole') == 'Admin' || $request->query('urole') == 'Librarian') {

            $bookdata = DB::table('book')
                ->select('id', 'book_name', 'book_img')
                ->get();
        } else if ($request->query('urole') == 'Staff') {

            $bookdata = DB::table('book')
                ->leftJoin('issuerequest as issq', function ($join) {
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
        } else {

            $bookdata = DB::table('book')
                ->leftJoin('issuerequest as issq', function ($join) use ($request) {
                    $join->on('issq.book_id', '=', 'book.id')
                        ->where('issq.student_id', '=', $request->query('uid'))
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
                ->where('book.book_course', '=', $request->query('courseid'))
                ->groupBy('book.id', 'book.book_name', 'book.book_img', 'book.book_course', 'book.book_quantity')
                ->get();
        }

        return response()->json($bookdata);
    }

    public function bookdetails(Request $request)
    {

        $bookdet = bookdata::select('book_name', 'book_pub', 'book_author', 'book_quantity')
            ->where('id', '=', $request->id)->first();

        return response()->json(['bookdet', $bookdet]);
    }

    public function deletedata(Request $request)
    {

        $subid = $request->id;
        $data =  bookdata::whereId($subid)->delete();

        return response()->json($data);
    }

    public function dynamicsubject($catid)
    {
        $subnames = [];
        $subjectnames = Subjectdata::select('id', 'sub_name')
            ->where('cat_id', '=', $catid)
            ->get();

        foreach ($subjectnames as $subject) {
            $subnames[] = [
                'id' => $subject->id,
                'name' => $subject->sub_name
            ];
        }

        return $subnames;
    }

    public function dynamiccat($semid, $courseid)
    {

        $semlist = Semesterdata::select('category_ids')
            ->where('semester_num', '=', $semid)
            ->where('course_id', '=', $courseid)
            ->first();

        $categoryid = explode(',', $semlist->category_ids);
        $catname = [];
        foreach ($categoryid as $cid) {

            $category = Categorydata::select('id', 'catname')
                ->where('id', '=', $cid)->first();

            if ($category) {
                $catname[] = [
                    'id' => $category->id,
                    'name' => $category->catname,
                ];
            }
        }
        return $catname;
    }

    public function dynamicsembk($courseid)
    {
        $semlist = Coursedata::select('total_sem')
            ->where('id', '=', $courseid)
            ->first();

        if (!$semlist) {
            return response()->json(['total_sem' => []]);
        }

        $semext = Semesterdata::where('course_id', '=', $courseid)
            ->pluck('semester_num');

        $semesters = [];
        for ($i = 1; $i <= $semlist->total_sem; $i++) {
            if (!in_array($i, $semext->toArray())) continue;
            $semesters[] = [
                'id' => $i,
                'name' => 'Semester ' . (string) $i
            ];
        }
        return $semesters;
    }

    public function getbookmodel(Request $request)
    {
        $bookid = $request->id;
        $courselist = Coursedata::select('id', 'course_abb')->get();

        $bkdata = [
            'bookid' => $bookid,
            'bookname' => "",
            'pubname' => "",
            'auname' => "",
            'bookquant' => "",
            'selcourse' => "",
            'selsem' => "",
            'selcat' => "",
            'selsub' => "",
            'imgpath' => "",
            'courselist' => $courselist,
            'tsem' => "",
            'scat' => "",
            'sub' => "",
        ];

        if ($bookid > 0) {
            $bookdet = bookdata::where('id', '=', $bookid)->first();
            $selcourse = Coursedata::select('id', 'course_abb')->where('id', '=', $bookdet->book_course)->first();
            $selsem = $bookdet->book_sem;
            $selsub = $bookdet->book_category;
            $tsem = $this->dynamicsembk($selcourse->id);
            $scat = $this->dynamiccat($selsem, $selcourse->id);
            $sub = $this->dynamicsubject($selsub);
            $bkdata = [
                'bookid' => $bookid,
                'bookname' => $bookdet->book_name,
                'pubname' => $bookdet->book_pub,
                'auname' => $bookdet->book_author,
                'bookquant' => $bookdet->book_quantity,
                'selcourse' => $selcourse->id,
                'selsem' => $bookdet->book_sem,
                'selcat' => $bookdet->book_category,
                'selsub' => $bookdet->book_subject,
                'imgpath' => $bookdet->book_img,
                'courselist' => $courselist,
                'tsem' => $tsem,
                'scat' => $scat,
                'sub' => $sub,
            ];
        }

        return response()->json($bkdata);
    }

    public function dynamicsem1(Request $request)
    {
        $courseid = $request->id;
        $semlist = Coursedata::select('total_sem')
            ->where('id', '=', $courseid)
            ->first();

        if (!$semlist) {
            return response()->json(['total_sem' => []]);
        }

        $semext = Semesterdata::where('course_id', '=', $courseid)
            ->pluck('semester_num');

        $semesters = [];
        for ($i = 1; $i <= $semlist->total_sem; $i++) {
            if (!in_array($i, $semext->toArray())) continue;
            $semesters[] = [
                'id' => $i,
                'name' => 'Semester ' . (string) $i
            ];
        }
        return response()->json($semesters);
    }

    public function dynamiccat1(Request $request)
    {
        $courseid = $request->courseid;
        $sem_num = $request->semnum;
        $catname = [];
        $semlist = Semesterdata::select('category_ids')
            ->whereRaw('course_id = ? AND semester_num = ?', [$courseid, $sem_num])
            ->first();
        if ($semlist) {
            $categoryid = explode(',', $semlist->category_ids);
            foreach ($categoryid as $cid) {

                $category = Categorydata::select('id', 'catname')
                    ->where('id', '=', $cid)->first();

                if ($category) {
                    $catname[] = [
                        'id' => $category->id,
                        'name' => $category->catname,
                    ];
                }
            }
        }
        return response()->json($catname);
    }

    public function dynamicsubject1(Request $request)
    {
        //dd($request->all());
        if (!isset($request->catid)) {
            return response()->json([]);
        }

        $subjectnames = Subjectdata::select('id', 'sub_name')
            ->where('cat_id', '=', $request->catid)
            ->get();
        $subnames = [];
        foreach ($subjectnames as $subject) {
            $subnames[] = [
                'id' => $subject->id,
                'name' => $subject->sub_name
            ];
        }

        return response()->json($subnames);
    }

    public function reqbookdet(Request $request)
    {

        $bkreq = DB::table('issuerequest as ir')
            ->join('usertb as stdata', 'ir.student_id', '=', 'stdata.id')
            ->join('book as bk', 'ir.book_id', '=', 'bk.id')
            ->join('coursetb as course', 'bk.book_course', '=', 'course.id')
            ->join('categorytb as cat', 'bk.book_category', '=', 'cat.id')
            ->join('subject as sub', 'sub.id', '=', 'bk.book_subject')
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

        if ($bkreq) {
            $bkreq->req_id = $request->req_id;
        }

        return response()->json($bkreq);
    }

    public function approvereq(Request $request)
    {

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

        $reqbkdet =  IssueRequest::select('student_id', 'book_id')
            ->where('id', '=', $request->reqbk_id)
            ->first();

        $bkdet = bookdata::select('book_name', 'book_author', 'book_pub')->where('id', '=', $reqbkdet->book_id)->first();
        $bookname[] = $bkdet->book_name;
        $bk_author[] = $bkdet->book_author;
        $bk_publisher[] = $bkdet->book_pub;

        $stdet = UserData::select('enrollment_id', 'first_name', 'last_name', 'username')->whereId($reqbkdet->student_id)->first();
        $stud_name =  $stdet->first_name . " " . $stdet->last_name;
        if ($request->role == 'student') {
            $stud_id = $stdet->enrollment_id;
        } else {
            $stud_id = $stdet->username;
        }

        // mailing the student when request is accepted by the admin
        $mailcontroller = new emailController;
        $mailcontroller->sendstudentmail($bookname, $bk_author, $bk_publisher, $stud_name, $stud_id, $request->role, null);

        //notification for the admin
        $headertxt = " Book Issued";
        $notifybody1 = $bookname[0] . " check mail";
        $notifybody2 = $bookname[0] . " By you";

        $adminids = Userdata::select('id')->where('role', '=', 1)->orwhere('role', '=', 2)->get();

        foreach ($adminids as $admin) {
            Notification::create([
                'admin_id' => $admin->id,
                'notify_header' => $headertxt,
                'notify_body' => $notifybody2,
            ]);
        }

        //notification for the student
        Notification::create([
            'student_id' => $reqbkdet->student_id,
            'notify_header' => $headertxt,
            'notify_body' => $notifybody1,
        ]);

        return response()->json('success');
    }

    public function cancelreq(Request $request)
    {

        IssueRequest::whereId($request->reqbk_id)
            ->update([
                'status' => -1,
            ]);

        $reqbkdet =  IssueRequest::select('student_id', 'book_id')
            ->where('id', '=', $request->reqbk_id)
            ->first();

        $bkdet = bookdata::select('book_name', 'book_author', 'book_pub')->where('id', '=', $reqbkdet->book_id)->first();
        $bookname[] = $bkdet->book_name;
        $bk_author[] = $bkdet->book_author;
        $bk_publisher[] = $bkdet->book_pub;

        $stdet = UserData::select('enrollment_id', 'first_name', 'last_name', 'username')->whereId($reqbkdet->student_id)->first();
        $stud_name =  $stdet->first_name . " " . $stdet->last_name;
        if ($request->role == 'student') {
            $stud_id = $stdet->enrollment_id;
        } else {
            $stud_id = $stdet->username;
        }

        // mailing the student and admin when request is cancelled by the admin
        $mailcontroller = new emailController;
        $mailcontroller->approvalcancelled($bookname, $bk_author, $bk_publisher, $stud_name, $stud_id, $request->role, null);

        //notification for the admin
        $headertxt = "Cancelled Book Request";
        $notifybody1 = $bookname[0] . " check mail";
        $notifybody2 = $bookname[0] . " By you";

        $adminids = Userdata::select('id')->where('role', '=', 1)->orwhere('role', '=', 2)->get();

        foreach ($adminids as $admin) {
            Notification::create([
                'admin_id' => $admin->id,
                'notify_header' => $headertxt,
                'notify_body' => $notifybody2,
            ]);
        }

        //notification for the student
        Notification::create([
            'student_id' => $reqbkdet->student_id,
            'notify_header' => $headertxt,
            'notify_body' => $notifybody1,
        ]);

        return response()->json('success');
    }


    public function insertbookdata(Request $request)
    {


        if ($request->hasFile('imgpath')) {
            $validator =  Validator::make($request->all(), [
                'imgpath' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }
        }

        $validator = Validator::make($request->all(), [
            'bookname' => 'required|string|regex:/^[a-zA-Z\s:&,]+$/|max:255',
            'selcourse' => 'required',
            'selsem' => 'required',
            'selcat' => 'required',
            'selsub' => 'required',
            'pubname' => 'required|string|regex:/^[a-zA-Z\s-]+$/|max:255',
            'auname' => 'required|string|regex:/^[a-zA-Z\s,&.]+$/|max:255',
            'quant' => 'required|integer|max:255',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->bookid > 0) {
            $imgpath = bookdata::select('book_img')->whereId($request->bookid)->first();
            $imagePath = $imgpath->book_img;
            if ($request->hasFile('imgpath')) {
                $file_name = $_FILES['imgpath']['name'];
                $tempfile = $_FILES['imgpath']['tmp_name'];
                $folder = 'img/' . $file_name;
                if (move_uploaded_file($tempfile, $folder)) {
                    $imagePath = $folder;
                }
            }

            $data = bookdata::whereId($request->bookid)->update([
                'book_name' => $request->bookname,
                'book_subject' => $request->selsub,
                'book_category' => $request->selcat,
                'book_course' => $request->selcourse,
                'book_sem' => $request->selsem,
                'book_pub' => $request->pubname,
                'book_author' => $request->auname,
                'book_quantity' => $request->quant,
                'book_img' => $imagePath,
            ]);
        } else {

            $imagePath = null;

            if ($request->hasFile('imgpath')) {
                $file_name = $_FILES['imgpath']['name'];
                $tempfile = $_FILES['imgpath']['tmp_name'];
                $folder = 'img/' . $file_name;
                if (move_uploaded_file($tempfile, $folder)) {
                    $imagePath = $folder;
                }
            }

            $data = bookdata::create([
                'book_name' => $request->bookname,
                'book_subject' => $request->selsub,
                'book_category' => $request->selcat,
                'book_course' => $request->selcourse,
                'book_sem' => $request->selsem,
                'book_pub' => $request->pubname,
                'book_author' => $request->auname,
                'book_quantity' => $request->quant,
                'book_img' => $imagePath,
            ]);
        }
        return response()->json(['status' => 'success']);
    }

    //staff page
    public function addstaff()
    {
        $stfdata = DB::table('usertb')
            ->select(
                'usertb.id',
                'first_name',
                'last_name',
                'gender',
                'email',
                'status',
                'phone_no',
                'role',
                'position',
                DB::raw("DATE_FORMAT(created_at, '%d-%m-%Y') as date")
            )
            ->whereNotIn('role', ['1', '2', '3'])
            ->get();

        return response()->json($stfdata);
    }

    public function showstaffmodel(Request $request)
    {

        $stf_id = $request->id;

        $position = Role::select('id', 'role_name')->where('id', '!=', 3)->get();

        $Stfdata = [
            'stf_id' => $stf_id,
            'fname' => '',
            'lname' => '',
            'gender' => '',
            'pno' => '',
            'mail' => '',
            'status' => 1,
            'stfpos' => '',
            'stfrole' => '',
            'stfuname' => '',
            'position' => $position
        ];


        if ($stf_id > 0) {

            $stfdata = Userdata::select('first_name', 'last_name', 'gender', 'phone_no', 'email', 'status', 'position', 'username', 'role')
                ->whereId($stf_id)->first();

            $Stfdata = [
                'stf_id' => $stf_id,
                'fname' => $stfdata->first_name,
                'lname' => $stfdata->last_name,
                'gender' => $stfdata->gender,
                'pno' => $stfdata->phone_no,
                'mail' => $stfdata->email,
                'status' => $stfdata->status,
                'stfpos' => $stfdata->position,
                'stfrole' => $stfdata->role,
                'stfuname' => $stfdata->username,
                'position' => $position
            ];
        }

        return response()->json($Stfdata);
    }

    public function insertupdatestfdata(Request $request)
    {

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

        if ($stfid == 0) {
            $baseValidation['username'] .= '|unique:usertb,username';
            $baseValidation['stfmail'] .= '|unique:usertb,email';
        }

        $request->validate($baseValidation);

        $loginid = $request->input('username');
        $roleid =  $request->input('position');
        $pos = Role::whereId($roleid)->first();

        if ($stfid > 0) {

            $email = $request->stfmail;
            $uname = $request->username;

            $exstfdata = Userdata::where('Id', '=', $stfid)->where('username', '=', $uname)->where('email', '=', $email)->first();

            if (!$exstfdata) {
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
                    'role' => $roleid,
                ]);

            return response()->json('Updated');
        } else {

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
        return response()->json('Inserted');
    }

    public function deletestfdata(Request $request)
    {

        $stf_id = $request->id;
        $deldata = Userdata::whereId($stf_id)->delete();

        return response()->json($deldata);
    }

    //book data for student
    public function issuerequest(Request $request)
    {


        if (count($request->book_id) == 1) {
            $bkavl = bookdata::select('book_quantity')->where('id', '=', $request->book_id[0])->first();
            if ($request->role == 'student') {
                $isbkcount =  IssueRequest::select('id')->where('student_id', '=', $request->stu_id)->where('is_return', '!=', 1)->count();
                if ($bkavl && $bkavl->book_quantity <= 0 || $isbkcount == 2) {
                    return response()->json(['status' => 'issued']);
                }
            } else {
                if ($bkavl && $bkavl->book_quantity <= 0) {
                    return response()->json(['status' => 'error']);
                }
            }
        }

        $bookname = $bk_author = $bk_publisher = [];
        $bkcount = count($request->book_id);

        foreach ($request->book_id as $bookids) {

            $isbkcount =  IssueRequest::select('id')->where('student_id', '=', $request->stu_id)->where('book_id', '=', $bookids)
                ->where('is_return', '!=', 1)
                ->count();

            if ($isbkcount == 2) continue;
            IssueRequest::create([
                'student_id' => $request->stu_id,
                'book_id' => $bookids,
                'status' => 0,
                'days' => 15,
                'issue_date' => now(),
            ]);

            $bkdet = bookdata::select('book_name', 'book_author', 'book_pub')->where('id', '=', $bookids)->first();
            $bookname[] = $bkdet->book_name;
            $bk_author[] = $bkdet->book_author;
            $bk_publisher[] = $bkdet->book_pub;

            Addtocart::where('student_id', '=', $request->stu_id)
                ->where('book_id', '=', $bookids)->delete();
        }

        if ($request->role == 'student') {
            //mailing the admin for the request made by the student
            $usr_det = UserData::select('enrollment_id', 'first_name', 'last_name')->whereId($request->stu_id)->first();
            $usr_name =  $usr_det->first_name . " " . $usr_det->last_name;
            $mailcontroller = new emailController;
            $mailcontroller->sendadminmail($bookname, $bk_author, $bk_publisher, $usr_name, $usr_det->enrollment_id, $request->role, null, $request->tech);
        } else {
            $usr_det = UserData::select('username', 'first_name', 'last_name')->whereId($request->stu_id)->first();
            $usr_name =  $usr_det->first_name . " " . $usr_det->last_name;
            $mailcontroller = new emailController;
            $mailcontroller->sendadminmail($bookname, $bk_author, $bk_publisher, $usr_name, $usr_det->username, $request->role, null, $request->tech);
        }

        //notification for the admin
        $headertxt = $usr_name . " Requested for approval";
        $notifybody = $bkcount . " books are requested check mail";

        $adminid = Userdata::select('id')->where('role', '=', 1)->orwhere('role', '=', 2)->get();


        // Notify admin users
        foreach ($adminid as $admin) {
            $notifymsg = Notification::create([
                'admin_id' => $admin->id,
                'notify_header' => $headertxt,
                'notify_body' => $notifybody,
            ]);
        }

        return response()->json(['status' => 'success']);
    }

    public function addtofav(Request $request)
    {

        $favbookext = Favouritebook::select('student_id', 'book_id')
            ->where('student_id', '=', $request->studentid)
            ->where('book_id', '=', $request->bookid)->exists();

        $cartbook = Addtocart::select([
            'student_id',
            'book_id'
        ])->where('student_id', '=', $request->studentid)
            ->where('book_id', '=', $request->bookid)->exists();

        if ($favbookext && $cartbook) {
            return response()->json(['error']);
        } else {
            $favbook = Favouritebook::create([
                'student_id' => $request->studentid,
                'book_id' => $request->bookid,
            ]);
        }
        return response()->json('success');
    }

    public function addtocart(Request $request)
    {

        // dd($request->all());

        $bkdata = bookdata::select('book_quantity')->where('id', '=', $request->bookid)->first();
        $bookext = Addtocart::select(['student_id', 'book_id'])
            ->where('student_id', '=', $request->studentid)
            ->where('book_id', '=', $request->bookid)->exists();

        if ($bookext || $bkdata->book_quantity <= 0) {
            // dd("$bookext",$bookext,"$bkdata->book_quantity",$bkdata->book_quantity);
            return response()->json(['status' => 'error', 'cartcount' => 0]);
        }

        $cartdata = Addtocart::create([
            'student_id' => $request->studentid,
            'book_id' => $request->bookid,
        ]);

        $cartcount = Addtocart::select([
            'student_id',
            'book_id'
        ])->where('student_id', $request->studentid)->get()->count();

        //return response()->json($cartcount);
        return response()->json(['status' => 'success', 'cartcount' => $cartcount]);
    }

    public function favbooks(Request $request)
    {

        $bookdata = "";

        $favdata = DB::table('favourite')
            ->select('id', 'book_id', 'student_id')
            ->where('student_id', '=', $request->id)
            ->get();

        $bookIds = $favdata->pluck('book_id')->unique();

        $bookdata = DB::table('book')
            ->select('id', 'book_name', 'book_img', 'book_course', 'book_quantity')
            ->whereIn('id', $bookIds)
            ->get();

        return response()->json($bookdata);
    }

    public function removefromfav(Request $request)
    {

        $favbookext = Favouritebook::select('student_id', 'book_id')
            ->where('student_id', '=', $request->studentid)
            ->where('book_id', '=', $request->bookid)->exists();

        if ($favbookext) {

            $favbkdel = Favouritebook::where('student_id', '=', $request->studentid)
                ->where('book_id', '=', $request->bookid)->delete();

            return response()->json('success');
        } else {

            return response()->json('error');
        }
    }

    public function issueedbook(Request $request)
    {

        $bookdata = DB::table('issuerequest as ir')
            ->join('book as bk', 'bk.id', '=', 'ir.book_id')
            ->select(
                'ir.id as req_id',
                'ir.book_id',
                'bk.id',
                'bk.book_name',
                'bk.book_course',
                'bk.book_pub',
                'bk.book_author',
                'ir.status',
                'ir.issue_date'
            )
            ->where('ir.student_id', '=', $request->uid)
            ->where('ir.status', '=', 1)
            ->where('ir.is_return', '=', 0)
            ->get();

        return response()->json([
            'columns' => ['Book', 'Book Name', 'Book Author', 'Issue Date', 'Status'],
            'data' => $bookdata
        ]);
    }

    public function studentbook(Request $request)
    {

        $options = $request->selectopt;
        switch ($options) {
            case 'returnbk':
                $bookdata = DB::table('issuerequest as ir')
                    ->join('book as bk', 'bk.id', '=', 'ir.book_id')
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
                    ->where('ir.student_id', '=', $request->uid)
                    ->where('ir.status', '=', 1)
                    ->where('ir.is_return', '=', 1)
                    ->get();
                break;
            case 'rejectedbk':
                $bookdata = DB::table('issuerequest as ir')
                    ->join('book as bk', 'bk.id', '=', 'ir.book_id')
                    ->select(
                        'ir.id as req_id',
                        'ir.book_id',
                        'bk.id',
                        'bk.book_name',
                        'bk.book_course',
                        'bk.book_pub',
                        'bk.book_author',
                    )
                    ->where('ir.student_id', '=', $request->uid)
                    ->where('ir.status', '=', -1)
                    ->get();
                break;
            default:
                $bookdata = DB::table('issuerequest as ir')
                    ->join('book as bk', 'bk.id', '=', 'ir.book_id')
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
                    ->where('ir.student_id', '=', $request->uid)
                    ->where('ir.status', '=', 1)
                    ->where('ir.is_return', '=', 0)
                    ->get();
                break;
        }
        $columns = ['Book Name', 'Book Publisher', 'Book Author'];

        $first = $bookdata->first();

        if ($first) {
            if (property_exists($first, 'issue_date') && $first->issue_date) {
                $columns[] = 'Issue Date';
            }
            if (property_exists($first, 'status') && $first->status) {
                $columns[] = 'Status';
            }
            if (property_exists($first, 'return_date') && $first->return_date) {
                $columns[] = 'Return Date';
            }
        }

        // Prepare data rows
        $rows = $bookdata->map(function ($bkdata) {
            $row = [
                'book_name'    => $bkdata->book_name,
                'book_pub'     => $bkdata->book_pub,
                'book_author'  => $bkdata->book_author,
            ];

            if (property_exists($bkdata, 'issue_date') && $bkdata->issue_date) {
                $row['issue_date'] = $bkdata->issue_date;
            }

            if (property_exists($bkdata, 'status') && $bkdata->status) {
                $row['status'] = $bkdata->status;
                $row['req_id'] = $bkdata->req_id; // for return button
            }

            if (property_exists($bkdata, 'return_date') && $bkdata->return_date) {
                $row['return_date'] = $bkdata->return_date;
            }

            return $row;
        });

        return response()->json([
            'columns' => $columns,
            'data'    => $rows,
        ]);
    }


    public function getsuggestion(Request $request)
    {

        $option = $request->selectdata;
        $studentid = $request->studentid;
        $data = $request->indata;
        $studcourse = Userdata::select('course_id')->where('id', '=', $studentid)->first();
        $bookdata = "";

        switch ($option) {
            case 'book':
                $bookdata = bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
                    ->where('book_course', '=', $studcourse->course_id)
                    ->where('book_name', 'LIKE', $data . '%')
                    ->get();
                if (!$bookdata) {
                    return response()->json(['status' => 'error']);
                }
                break;

            case 'author':
                $bookdata = bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
                    ->where('book_course', '=', $studcourse->course_id)
                    ->where('book_author', 'LIKE', $data . '%')
                    ->get();
                if (!$bookdata) {
                    return response()->json(['status' => 'error']);
                }
                break;

            case 'publisher':
                $bookdata = bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
                    ->where('book_course', '=', $studcourse->course_id)
                    ->where('book_pub', 'LIKE', $data . '%')
                    ->get();
                if (!$bookdata) {
                    return response()->json(['status' => 'error']);
                }
                break;

            case 'subject':
                $bksubj =  Subjectdata::select('id')
                    ->where('sub_name', 'LIKE', $data . '%')->get();
                if (!$bksubj) {
                    return response()->json(['status' => 'error']);
                }
                $bookdata = $bksubj->map(function ($sub) {
                    return Bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
                        ->where('book_subject', '=', $sub->id)
                        ->get();
                })->flatten();
                if (!$bookdata) {
                    return response()->json(['status' => 'error']);
                }
                break;

            case 'favourite':
                $favbook = Favouritebook::select('book_id')->where('student_id', '=', $studentid)->get();
                if (!$favbook) {
                    return response()->json(['status' => 'error']);
                }
                $bookdata = $favbook->map(function ($fav) {
                    return Bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
                        ->where('id', '=', $fav->book_id)
                        ->get();
                })->flatten();
                if (!$bookdata) {
                    return response()->json(['status' => 'error']);
                }
                break;

            default:
                return response()->json(['status' => 'invalid selection']);
                break;
        }

        return response()->json($bookdata);
    }

    //function is use to view request made by student
    public function stdbookrequest(Request $request)
    {

        $data = DB::table('issuerequest')
            ->where('issuerequest.status', '=', 0)
            ->where('issuerequest.student_id', '=', $request->id)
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

        return response()->json($data);
    }


    public function withdrawreq(Request $request)
    {

        $req = IssueRequest::whereId($request->reqbk_id)
            ->delete();

        //notification for the admin
        $headertxt = "Withdrawed Request";
        $notifybody = $request->bookname . " By you";


        //notification for the student
        Notification::create([
            'student_id' => $request->studentid,
            'notify_header' => $headertxt,
            'notify_body' => $notifybody,
        ]);

        return response()->json($req);
    }

    //for the header
    public function cartcount(Request $request)
    {

        $cartcount = Addtocart::select([
            'student_id',
            'book_id'
        ])->where('student_id', $request->studentid)->get()->count();

        return response()->json($cartcount);
    }

    public function notifycount(Request $request)
    {

        if ($request->role == 'Admin' || $request->role == 'Librarian') {

            $notifys = notification::select([
                'id',
                'notify_header',
                'notify_body'
            ])->where('student_id', '=', null)
                ->where('is_read', '=', 0)->get();
        } else {

            $notifys = notification::select([
                'id',
                'notify_header',
                'notify_body'
            ])->where('admin_id', '=', null)
                ->where('student_id', '=', $request->id)
                ->where('is_read', '=', 0)->get();
        }

        if ($notifys->isEmpty()) {
            return response()->json([
                'notifycount' => 0,
                'notifications' => $notifys
            ]);
        }

        $notifycount =  $notifys->count();

        return response()->json([
            'notifycount' => $notifycount,
            'notifications' => $notifys
        ]);
    }

    public function markread(Request $request)
    {

        $status = Notification::where('id', '=', $request->notifyid)
            ->update(['is_read' => 1]);

        return response()->json($status);
    }

    public function deletenotif(Request $request)
    {

        $delnot = notification::whereId($request->id)->delete();
        return response()->json($delnot);
    }

    //cart page
    public function viewcartpage(Request $request)
    {

        $bookdata = "";

        $cartdata =  Addtocart::select([
            'student_id',
            'book_id'
        ])->where('student_id', '=', $request->id)->get();

        $bookdata = $cartdata->map(function ($cart) {
            return Bookdata::select('id', 'book_name', 'book_img', 'book_course', 'book_author', 'book_pub', 'book_quantity')
                ->where('id', '=', $cart->book_id)
                ->get();
        })->flatten();

        return response()->json($bookdata);
    }

    public function removefromcart(Request $request)
    {

        $delcart = Addtocart::where('student_id', '=', $request->studentid)
            ->where('book_id', '=', $request->bookid)->delete();

        return response()->json($delcart);
    }

    //to store the message 
    public function storemsg(Request $request)
    {

        $data = $request->validate([
            'sender_id' => 'required|integer',
            'receiver_id' => 'required|integer',
            'sender_type' => 'required|string',
            'message' => 'required|string',
        ]);

        $message = Messages::create($data);

        return response()->json($message);
    }

    public function returnbook(Request $request)
    {

        $fine = 0;
        $tdate =  Carbon::today()->toDateString();

        $getdata = IssueRequest::select('return_date', 'book_id', 'student_id')->where('id', '=', $request->req_id)->first();

        if (!$getdata) {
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

        bookdata::where('id', '=', $getdata->book_id)->update(
            ['book_quantity' => DB::raw('book_quantity + 1')]
        );

        $bkdata = bookdata::select('book_name', 'book_author', 'book_pub')->first();
        $studata = Userdata::select('id', 'first_name', 'last_name', 'enrollment_id', 'role', 'username')->where('id', '=', $getdata->student_id)->first();
        $stud_name = $studata->first_name . " " . $studata->last_name;

        if ($studata->role == 3) {
            $usr_id = $studata->enrollment_id;
        } else {
            $usr_id = $studata->username;
        }


        $mailcontroller = new emailController;
        $mailcontroller->bookreturned($bkdata->book_name, $bkdata->book_author, $bkdata->book_pub, $stud_name, $usr_id, $studata->role, null);

        //notification for the admin
        $headertxt = "Book Returned";
        $notifybody1 = $bkdata->book_name . " by " . $stud_name;
        $notifybody2 = $bkdata->book_name . " By you";

        $adminids = Userdata::select('id')->where('role', '=', 1)->orwhere('role', '=', 2)->get();

        foreach ($adminids as $admin) {
            Notification::create([
                'admin_id' => $admin->id,
                'notify_header' => $headertxt,
                'notify_body' => $notifybody1,
            ]);
        }

        //notification for the student
        Notification::create([
            'student_id' => $studata->id,
            'notify_header' => $headertxt,
            'notify_body' => $notifybody2,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function requestlink(Request $request)
    {

        if (!$request->studentid) {
            $sid = Userdata::select('id')->where('enrollment_id', '=', $request->eid)->first();
            if (!$sid) return response()->json(['error' => 'Student not found'], 404);

            $studid = $sid->id;
            if (!$studid) {
                return response()->json(['error' => 'Student not found'], 404);
            }
        } else {
            $studid = $request->studentid;
        }

        $studata = Userdata::where('id', '=', $studid)->first();

        if ($studata) {
            $api_token = Str::random(60);
            $studata->update(['token' => $api_token]);
            $short_token = md5($api_token);

            // Write the SQL query to schedule the deletion event directly here
            // $sql = "CREATE EVENT `delete_{$studata->getTable()}_token_{$short_token}` 
            //         ON SCHEDULE AT CURRENT_TIMESTAMP + INTERVAL 1 HOUR
            //         DO UPDATE `{$studata->getTable()}` SET `token` = NULL WHERE `token` = ?";

            // DB::statement($sql, [$studata->token]);

            $mailcontroller = new emailController;

            if (!$request->studentid) {
                $mailcontroller->sendEmail($request->eid, null, $api_token, 'loginmail', $request->tech);
            } else {
                $mailcontroller->sendEmail(null, null, $api_token, 'loginmail', $request->tech);
            }

            return response()->json(['success' => 'request sent'], 200);
        } else {
            return response()->json(['error' => 'Student not found'], 404);
        }
    }

    public function pwdchange(Request $request)
    {

        $fetch_token = $request->input('token');

        $timeout = Userdata::where('token', $fetch_token)
            ->where('updated_at', '<', now()->subHour())
            ->update(['token' => null]);

        if (!$timeout) {
            $exitsdata = Userdata::select('id', 'first_name', 'last_name', 'password', 'enrollment_id')
                ->where('token', '=', $fetch_token)->first();

            return response()->json(['exitsdata' => $exitsdata]);
        }

        return response()->json(['exitsdata' => null]);
    }

    public function updatepsw(Request $request)
    {

        if (!$request->enrollid) {
            $validator =  Validator::make($request->all(), [
                'password' => 'required|string|min:8',
                'newpsw' => 'required|string|min:8',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }

            $matchpass =  Userdata::select('id', 'password', 'token')
                ->where('id', '=', $request->studentid)
                ->where('role', '=', 3)
                ->first();

            if (!$matchpass || !Hash::check($request->password, $matchpass->password)) {
                $matchpass = null;
            }
        }
        //for the getting data from forget password page
        else {

            $validator =  Validator::make($request->all(), [
                'newpsw' => 'required|string|min:8',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'errors' => $validator->errors()
                ], 422);
            }

            $matchpass = Userdata::select('id', 'password', 'token')
                ->where('enrollment_id', '=', $request->enrollid)
                ->whereIn('role', [3, 4])
                ->first();
        }

        if ($matchpass) {

            Userdata::whereId($matchpass->id)->update([
                'password' => Hash::make($request->newpsw),
                'token' => null,
            ]);

            return response()->json(['sucess' => 'Password updated successfully!']);
        } else {
            return response()->json(['error' => 'current password is invalid']);
        }
    }

    public function updateprofile(Request $request)
    {

        $uid = $request->id;

        $imageRule = [];
        if ($request->hasFile('image')) {
            $imageRule = ['image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'];
        }

        $baseValidation = array_merge([
            'fname' => 'required|string|alpha|max:255',
            'lname'  => 'required|string|alpha|max:255',
            'email'      => 'required|email|max:255',
        ], $imageRule);

        $email = DB::table('usertb')->where('id', $uid)
            ->where('email', '=', $request->input('email'))->first();

        if (!$email) {
            $baseValidation['email'] .= '|unique:usertb,email';
        }

        $validator =  Validator::make($request->all(), $baseValidation);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user = DB::table('usertb')->where('id', $uid)->first();
        if (!$user) {
            return response()->json([
                'errors' => 'user cannot be found'
            ], 422);
        }

        if ($request->hasFile('image')) {
            //$otherProjectPath =  'http://127.0.0.1:8000/img/';
            $otherProjectPath =  $_SERVER['DOCUMENT_ROOT'] . '/img/';

            $file_name = $_FILES['image']['name'];
            $tempfile = $_FILES['image']['tmp_name'];
            $folder = $otherProjectPath . $file_name;

            if (move_uploaded_file($tempfile, $folder)) {
                $imgpath = $file_name;
            }
        } else {
            $imgpath = DB::table('usertb')->select('photo')->where('id', $uid)->first();
            $imgpath = $imgpath->photo;
        }

        Userdata::where('id', $uid)
            ->update([
                'first_name' => $request->fname,
                'last_name' => $request->lname,
                'email' => $request->email,
                'photo' => $imgpath
            ]);

        //select only the field values that are required in the slice
        $user =  Userdata::where('id', $uid)->first();

        return response()->json([
            'success',
            'user' => $user
        ], 200);
    }

    public function selectLib(Request $request)
    {
        $Libdata  = Userdata::select('id', 'first_name', 'last_name', 'role')
            ->where('role', '=', 2)->get();
        return response()->json($Libdata);
    }
}
