@include('masterfiles.headerfiles')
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
                        <span>All Subjects</span>
                     </h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                  <div class="card">
                     <div class="card-header">
                        <h6>Subject List <i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                              data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                              data-bs-title="Displays Subjects synchronized to the Subjescts database. Update status and edit Subjects list.">help</i>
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
                                          <th>Category</th>
                                          <th>Subjects</th>
                                          <th class="text-end">Actions</th>
                                       </tr>
                                    </thead>
   
                                    <tbody>
                                       
                                       @foreach($data as $subdata)
                                       <tr>
                                          <td>{{$subdata->catname}}</td>
                                          <td>{{$subdata->sub_name}}</td>
                                          <td>
                                             <div class="action-btns">
                                                <button type="button" class="btn btn-sm iconBtn btn-primary" onclick = "getmodel('{{$subdata->sub_id}}')">
                                                   <i class="material-icons">edit</i>
                                                </button>
   
                                                <button type="button" class="btn btn-sm iconBtn btn-danger" onclick = "deletesub('{{$subdata->sub_id}}')">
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
<div class="modal fade" id="AddNewSubject" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="AddNewStoreLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="AddNewStoreLabel">Subject Info</h5>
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

<script src="{{ asset('js/addsubject.js') }}"></script>

{{-- <script>
   function getmodel(value){
    //console.log("inside function");
    $.ajax({
        url:'/showsubmodel',
        type:'POST',
        data:{
            id : value,
            _token:'{{csrf_token()}}'
        },
       success:function(data){
            console.log(data);
            $('#categorysection').html(data);
            $("#AddNewSubject").modal('show');
        },
        error:function(xhr, status, error){
            console.log("Request failed"+error);
        }
    });
}

function insertupdate(){
  var fdata = document.getElementById("subjectform");
  var formdata = new FormData(fdata);
  formdata.append('_token', '{{csrf_token()}}');
    $.ajax({
        url:'/addsubdata',
        type:'POST',
        data:formdata,
        processData: false,  
        contentType: false,
       success:function(data){
           $(document).ready(function(){
              toastr.success("Record Updated", "Successfully Updated");
              });
           setTimeout(() => {
              window.location.reload();
           }, 2000);
        },
        error:function(xhr, status, error){
            console.log("Request failed"+error);
        }
    });
}

function dynamicdropsem() {
   var selectedCourseId = $('#selcourse').val(); 
   console.log("Selected Course ID: ", selectedCourseId); 
   $.ajax({
      url: '/getsemoptions', 
      type: 'GET', 
      data: {
      id : selectedCourseId },
      success: function(response) {
         console.log(response);
         $('#subsem').empty().append('<option value="0" selected>Select Semester</option>');
         $.each(response, function (key, value)  {
               $('#subsem').append('<option value="' + value.id + '">' + value.name + '</option>');
         });
      },
      error: function(xhr, status, error) {
         console.log('Error:', error); 
      }
   });
}

function dynamicdropcat() {
   console.log("inside the dynamiccategory");
   var selectedCourseId = $('#selcourse').val(); 
   var selectedsem = $('#subsem').val(); 
   console.log("Selected sem ID: ", selectedsem); 
   console.log("Selected course ID: ", selectedCourseId); 
   $.ajax({
      url: '/getcatoptions', 
      type: 'GET', 
      data: {
      courseid : selectedCourseId,
      semnum : selectedsem,
      },
      success: function(response) {
         console.log(response);
         if(response.length > 0){
            console.log("inside if statement");
            $('#subcat').empty().append('<option value="0" selected>Select category</option>');
            $.each(response, function (key, value)  {
               $('#subcat').append('<option value="' + value.id + '">' + value.name + '</option>');
            });
         }else{
            console.log('No categories found');
            $('#subcat').empty().append('<option value="0" selected>No category available</option>');
         }
      },
      error: function(xhr, status, error) {
         console.log('Error:', error); 
      }
   });
}

function deletesub(subid){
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
                             url:"/delsubjectdata",
                             type:"POST",
                             data:{
                                id: subid,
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
