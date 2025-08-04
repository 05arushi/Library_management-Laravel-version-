@include('masterfiles.headerfiles')

<link rel="stylesheet" href="{{ asset('css/student.css') }}">

<body>
    <div id="mainLayout">
        @include('masterfiles.sidebar')
        @include('masterfiles.header')
        {{-- @include('masterfiles.loader') --}}
        <div class="mainBody">
            <div class="row">
               <div class="col-lg-12">
                  <div class="pageTitle">
                     <h2>
                        <div class="TitleIcon">
                           <i class="material-icons">article</i>
                        </div>
                        <span>All Students</span>
                     </h2>
                  </div>
               </div>
            </div>

            <div class="row">
               <div class="col-lg-12">
                  <div class="card">
                     <div class="card-header">
                        <h6>Student List <i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                              data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                              data-bs-title="Displays the details of the student.">help</i>
                        </h6>
                        <div class="btn-box rightItems">
                           <button type="button" class="btn btn-primary" onclick = "getmodel(0)">
                              <i class="material-icons">add</i>
                              Add New
                           </button>
                        </div>
                     </div>
   
                     <div class="card-body">
                        <div class="row">
                           <div class="col-lg-12">
                              <div class="table-responsive table-verticalScrolled">
                                 <table class="table table-bordered">
                                    <thead>
                                       <tr>
                                          <th>Enrollment id</th>
                                          <th>Course</th>
                                          <th>First Name</th>
                                          <th>Last Name</th>
                                          <th>Gender</th>
                                          <th>Phone no</th>
                                          <th>Student Mail</th>
                                          <th>Status</th>
                                          <th class="text-end">Actions</th>
                                       </tr>
                                    </thead>
   
                                    <tbody>
                                    @foreach($studata as $sdata)
                                       <tr>
                                          <td>{{$sdata->enrollment_id}}</td>
                                          <td>{{$sdata->course_name}}</td>
                                          <td>{{$sdata->first_name}}</td>
                                          <td>{{$sdata->last_name}}</td>
                                          <td>
                                             @if($sdata->gender == 'F')
                                                Female
                                             @elseif($sdata->gender == 'M')
                                                Male
                                             @else
                                                Others
                                             @endif
                                             </td>
                                          <td>{{$sdata->phone_no}}</td>
                                          <td>{{$sdata->email}}</td>
                                          <td>
                                             @if($sdata->status)
                                                <span class="badge badge">Active</span>
                                             @else
                                                <span class="badge badge">Inactive</span>
                                             @endif
                                          </td>
                                          <td>
                                             <div class="action-btns">
                                                <button type="button" class="btn btn-sm iconBtn btn-primary" onclick = "getmodel('{{$sdata->id}}')">
                                                   <i class="material-icons">edit</i>
                                                </button>
   
                                                <button type="button" class="btn btn-sm iconBtn btn-danger" onclick = "deletestudent('{{$sdata->id}}')">
                                                   <i class="material-icons">delete</i>
                                                </button>
                                             </div>
                                          </td>
                                       </tr>
                                    @endforeach
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
            
         </div>
    </div>
    @include('masterfiles.footerfiles')
</body>


{{-- Model --}}
<div class="modal fade" id="AddNewStudent" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="AddNewStoreLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="AddNewStoreLabel">Student details</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="Studentsection">
              
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
               <button type="button" class="btn btn-primary" onclick = "insertupdate()">Submit</button>
            </div>
         </div>
      </div>
</div>

<script src="{{ asset('js/addstudent.js') }}"></script>

{{-- <script>
   function getmodel(studid){
    console.log(studid);
    $.ajax({
          url:'/addstudentmodel',
          type:"POST",
          data:{
             id : studid,
             _token : '{{csrf_token()}}'
          },
          success:function(data){
             $('#Studentsection').html(data);
             $("#AddNewStudent").modal('show');
          },
          error:function(xhr,status,error){
              console.log("errors are " + error);
          }
      });
 }

 function getenrollid(){
    courseid = $('#studcourse').val();
    console.log(courseid);
    $.ajax({
       url:'/addstudentid',
          type:"POST",
          data:{
             id : courseid,
             _token : '{{csrf_token()}}'
          },
          success:function(data){
             console.log(data);
             $('#enrollid').val(data);
          },
          error:function(xhr,status,error){
              console.log("errors are " + error);
          }
    });
 }

 function getstatus(){

    var status = $('#studstatus').val();
     if (status == 0){
       $('#studstatus').val(1);
       $('#studstatus').prop('checked', true);
     }else if (status == 1){
       $('#studstatus').val(0);
       $('#studstatus').prop('checked', false);
     }

 }

 function insertupdate(){
    var fdata = document.getElementById('studentform');
    var formdata = new FormData(fdata);
    formdata.append('_token', '{{csrf_token()}}');
    console.log(studentid);
    $.ajax({
       url:'/addstudentdata',
          type:"POST",
          data:formdata,
          processData: false,  
          contentType: false,
          success:function(data){
             console.log(data);
             $(document).ready(function(){
             toastr.success("Record Updated", "Successfully Updated");
                });
             setTimeout(() => {
                window.location.reload();
             }, 2000);
          },
          error:function(xhr,status,error){
              console.log("errors are " + error);
          }
    });
 }

 function deletestudent(stud_id){
    console.log(stud_id);
    Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this imaginary file!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                reverseButtons: true
                }).then((result) => {
                   if (result.isConfirmed) {
                      $.ajax({
                               url:"/delstudata",
                               type:"POST",
                               data:{
                                  id: stud_id,
                                  _token: '{{csrf_token()}}'
                               },
                               success:function(data){
                                  console.log("deleted successfull");
                                  window.location.reload();
                               },
                               error:function(xhr,status,error){
                                  console.error("Request failed"+error);
                               }
                         });
                     }
                   })
 }
</script> --}}