@include('masterfiles.headerfiles')
<body>
    <div id="mainLayout">
        @include('masterfiles.sidebar')
        @include('masterfiles.header')
        <div class="mainBody">
            <div class="row">
               <div class="col-lg-12">
                  <div class="pageTitle">
                     <h2>
                        <div class="TitleIcon">
                           <i class="material-icons">article</i>
                        </div>
                        <span>All Categories</span>
                     </h2>
                  </div>
               </div>
            </div>
            
            <div class="row">
               <div class="col-lg-12">
                  <div class="card">
                     <div class="card-header">
                        <h6>Category List <i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                              data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                              data-bs-title="Displays categories to which a Book belongs. Update status and edit categories of the books.">help</i>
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
                                          <th>Category Abbrevation</th>
                                          <th class="text-end">Actions</th>
                                       </tr>
                                    </thead>
   
                                    <tbody>
                                    @foreach($catdata as $catdata)
                                       <tr>
                                          <td>{{$catdata->catname}}</td>
                                          <td>{{$catdata->catabb}}</td>
                                          <td>
                                             <div class="action-btns">
                                                <button type="button" class="btn btn-sm iconBtn btn-primary" onclick = "getmodel('{{$catdata->id}}')">
                                                   <i class="material-icons">edit</i>
                                                </button>
   
                                                <button type="button" class="btn btn-sm iconBtn btn-danger" onclick = "deletecategory('{{$catdata->id}}')">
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
               <h5 class="modal-title" id="AddNewStoreLabel">Add New Category</h5>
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
<script src="{{ asset('js/category.js') }}"></script>
{{-- <script>
   function getmodel(value){
    $.ajax({
              url: "/categorydata",
              type: "POST",
              data: {
                      id: value,
                      _token : '{{csrf_token()}}'
              },
              success: function(data) {
                   $('#categorysection').html(data);
                   $("#AddNewStore").modal('show');
              },
              error: function(xhr, status, error) {
                      console.error("Request failed: " + error);
              }
      });

 }

 function deletecategory(catid){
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
                               url:"/delcategorydata",
                               type:"POST",
                               data:{
                                  id: catid,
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
 
 function insertupdate(){
  var form = document.getElementById('categoryform');
  var formdata = new FormData(form);
  formdata.append('_token', '{{csrf_token()}}');
  $.ajax({
     url:"/altercategorydata",
     type:"POST",
     data:formdata,
     processData: false,  
     contentType: false,
     success:function(data){
       console.log(data.status);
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
     },
     error:function(xhr,status,error){
       console.error("Request failed" + error);
     }
  });
 }
</script> --}}