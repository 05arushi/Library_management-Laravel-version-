@include('masterfiles.headerfiles')
{{-- add semester file --}}
<body>
    <div id="mainLayout">
        @include('masterfiles.sidebar')
        @include('masterfiles.header')
        @include('masterfiles.loader')
        <div class="mainBody">
            <div class="row">
               <div class="col-lg-12">
                  <div class="pageTitle">
                     <h2>
                        <div class="TitleIcon">
                           <i class="material-icons">article</i>
                        </div>
                        <span>All Semesters</span>
                     </h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                  <div class="card">
                     <div class="card-header">
                        <h6>Semester List <i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                              data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                              data-bs-title="Displays semester synchronized to the semester store. Update status and edit subjects in semester.">help</i>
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
                                          <th>Semester</th>
                                          <th>Course</th>
                                          <th>Categories</th>
                                          <th class="text-end">Actions</th>
                                       </tr>
                                    </thead>
   
                                    <tbody>
                                       @foreach($data as $data)
                                       <tr>
                                          <td>{{$data->semnum}}</td>
                                          <td>{{$data->course_abb}}</td>
                                          <td><ul>
                                             @foreach(explode(',', $data->catnames) as $cnames)
                                             <span class="badge badge">{{$cnames}}</span>
                                             @endforeach
                                          </ul>
                                          </td>
                                          <td>
                                             <div class="action-btns">
                                                <button type="button" class="btn btn-sm iconBtn btn-primary" onclick = "getmodel({{$data->semid}})">
                                                   <i class="material-icons">edit</i>
                                                </button>

                                                <button type="button" class="btn btn-sm iconBtn btn-danger" onclick = "deletesem('{{$data->semid}}')">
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
<div class="modal fade" id="AddNewStore" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="AddNewStoreLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="AddNewStoreLabel">Semester Info</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="categorysection">
              
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
               <button type="button" class="btn btn-primary" onclick = "insertupdate()">Submit</button>
            </div>
         </div>
      </div>
</div>

<script src="{{ asset('js/addsemester.js') }}"></script>

{{-- 
<script>
   function getmodel(semid){
    $.ajax({
       url:'/addsemmodel',
       type:"POST",
       data:{
          id : semid,
          _token : '{{csrf_token()}}'
       },
       success:function(data){
          //console.log(data);
          $('#categorysection').html(data);
             $(".js-example-basic-multiple").select2();
             $("#AddNewStore").modal('show');
       }
    });
  }

 function dynamicdropsem() {
  var selectedCourseId = $('#coursename').val(); 
  console.log("Selected Course ID: ", selectedCourseId); 
  $.ajax({
      url: '/getdynamicsem', 
      type: 'GET', 
      data: {
       id : selectedCourseId },
      success: function(response) {
          console.log(response);
          $('#semnum').empty().append('<option value="0" selected>Select Semester</option>');
          $.each(response, function (key, value)  {
              $('#semnum').append('<option value="' + value.id + '">' + value.name + '</option>');
          });
      },
      error: function(xhr, status, error) {
          console.log('Error:', error); 
      }
   });
   }


  function inputselect(){
      var limit = $('#totalcat').val();
      $('#catoptions').select2({
          maximumSelectionLength: limit,  
          minimumSelectionLength: 1,
          language: {
              maximumSelectionLength: function (args) {
                  return "You can only select " + args.maximum + " items."; 
              }
          }
      });
  }

  function insertupdate(){
    var fdata = document.getElementById("semesterform");
    var formdata = new FormData(fdata);
    formdata.append('_token','{{csrf_token()}}');
    $.ajax({
       url:"/addsemesterdata",
       type:"POST",
       data:formdata,
       processData:false,
       contentType:false,
       success:function(data){
          console.log(data);
          if(data.status == "success"){
             $(document).ready(function(){
             toastr.success("Record Updated", "Successfully Updated");
          });
          }else{
             $(document).ready(function(){
             toastr.error("Record Not Updated", "Updated UnSuccessfull");
             });
       }
        setTimeout(() => {
           window.location.reload();
        }, 2000);
          //window.location.reload();
       },
       error:function(xhr,status,error)
       {
          console.log("error are"+error);
       }
    });
  }

  function deletesem(semid){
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
                               url:"/delsemdata",
                               type:"POST",
                               data:{
                                  id: semid,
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