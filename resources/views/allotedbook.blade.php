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
                        <i class="material-icons">collections_bookmark</i>
                     </div>
                     <span>Alloted Books</span>
                  </h2>
               </div>
            </div>
         </div>

         <div class="row">
            <div class="col-lg-12">
               <div class="card">
                  <div class="card-header">
                     <h6>Alloted Books List<i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                           data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                           data-bs-title="Displays the Allotted Book to the Students">help</i>
                     </h6>
                  </div>
               
                  <div class="card-body">
                     <div class="row">
                        <div class="col-lg-12">
                           <div class="table-responsive table-verticalScrolled">
                              <table class="table table-bordered">
                                 <thead>
                                    <tr>
                                       <th>Book Name</th>
                                       <th>Student EnrollmentId</th>
                                       <th>Course</th>
                                       <th>Category</th>
                                       <th class="text-end">More Details</th>
                                    </tr>
                                 </thead>

                                 <tbody>
                                    @if(count($data))
                                    @foreach($data as $data)
                                    <tr>
                                       <td>{{$data->book_name}}</td>
                                       <td>{{$data->enrollment_id}}</td>
                                       <td>{{$data->course_name}}</td>
                                       <td>{{$data->catname}}</td>
                                       <td>
                                          <div class="action-btns">

                                             <button type="button" class="btn btn-sm iconBtn btn-primary" onclick = "getmodel({{$data->id}})">
                                                 <i class="material-icons">info</i>
                                             </button>

                                          </div>
                                       </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                       <td  colspan="5" style="text-align: center;">No Alloted Book data available</td>
                                    </tr>
                                    @endif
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


<div class="modal fade" id="AddNewbook" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="AddNewStoreLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="AddNewStoreLabel">Requested Book Info</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" id="bookdetails">
              
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Alloted</button>
               {{-- <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
               <button type="button" class="btn btn-primary" onclick = "approvereq()">Approve</button> --}}
            </div> 
         </div>
      </div>
</div>

<script src="{{ asset('js/allotedbook.js') }}"></script>


{{-- <script>
    function getmodel(reqbookid){
    $.ajax({
          url:'/reqbookdetails',
          type:'POST',
          data:{
              req_id : reqbookid,
              _token:'{{csrf_token()}}'
          },
         success:function(data){
                $('#bookdetails').html(data);
                $("#AddNewbook").modal('show');
          },
          error:function(xhr, status, error){
              console.log("Request failed"+error);
          }
      });
    }

</script> --}}