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
                           <i class="material-icons">request_page</i>
                        </div>
                        <span>All Requests</span>
                     </h2>
                  </div>
               </div>
            </div>

            <div class="row">
               <div class="col-lg-12">
                  <div class="card">
                     <div class="card-header">
                        <h6>Request List <i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                              data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                              data-bs-title="Displays the Book requests made by the Students">help</i>
                        </h6>
                     </div>
   
                     <div class="card-body">
                        <div class="row">
                           <div class="col-lg-12">
                              @if(session('role') == 'admin')
                              <div class="table-responsive table-verticalScrolled">
                                 <table class="table table-bordered">
                                    <thead>
                                       <tr>
                                          <th>Book Name</th>
                                          <th>Student EnrollmentId/Username</th>
                                          <th>Course</th>
                                          <th>Category</th>
                                          <th class="text-end">Actions</th>
                                       </tr>
                                    </thead>
   
                                    <tbody>
                                       @if(count($data))
                                       @foreach($data as $data)
                                       <tr>
                                          <td>{{$data->book_name}}</td>
                                          <td>{{$data->usrid}}</td>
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
                                          <td  colspan="5" style="text-align: center;">No approval request available</td>
                                       </tr>
                                       @endif
                                    </tbody>
                                 </table>
                              </div>
                              @else
                              <div class="table-responsive table-verticalScrolled">
                                 <table class="table table-bordered">
                                    <thead>
                                       <tr>
                                          <th>Book Name</th>
                                          <th>Course</th>
                                          <th>Category</th>
                                          <th>Requested Date</th>
                                          <th class="text-end">Withdraw</th>
                                       </tr>
                                    </thead>
   
                                    <tbody>
                                       @if(count($data))
                                       @foreach($data as $data)
                                       <tr>
                                          <td>{{$data->book_name}}</td>
                                          <td>{{$data->course_name}}</td>
                                          <td>{{$data->catname}}</td>
                                          <td>{{$data->issue_date}}</td>
                                          <td>
                                             <div class="action-btns">
                                                <button type="button" class="btn btn-danger" onclick="withdrawreq('{{ $data->id }}', '{{ addslashes($data->book_name) }}', '{{ session('id') }}')">
                                                   Withdraw
                                               </button>                                               
                                             </div>
                                          </td>
                                       </tr>
                                       @endforeach
                                       @else
                                       <tr>
                                          <td  colspan="5" style="text-align: center;">No book request available</td>
                                       </tr>
                                       @endif
                                    </tbody>
                                 </table>
                              </div>
                              @endif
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
               <button type="button" class="btn btn-outline-primary" onclick = "cancelreq()">Deny</button>
               <button type="button" class="btn btn-primary" onclick = "approvereq()">Approve</button>
            </div>
         </div>
      </div>
</div>


<script src="{{ asset('js/requestbook.js') }}"></script>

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

    function approvereq(){
         reqid = document.getElementById('reqbookid').value;
         bookid = document.getElementById('bookid').value;
         console.log("approved request id:"+reqid);
         console.log("Book id:"+bookid);
        $.ajax({
            url: '/approvereq', 
            type: 'POST', 
            data: {
               reqbk_id : reqid ,
               bookid :  bookid,
               _token:'{{csrf_token()}}'
            },
            success: function(response) {
               //console.log(response);
                  toastr.success("Approved", "Book Request approved");
                  setTimeout(() => {
                    window.location.reload();
                  }, 2000);
            },
            error: function(xhr, status, error) {
               console.log('Error:', error); 
            }
         });
    }

    function cancelreq(){
      reqid = document.getElementById('reqbookid').value;
      bookid = document.getElementById('bookid').value;
      console.log("approved request id: "+reqid+"book id: "+bookid);
      $.ajax({
            url: '/cancelreq', 
            type: 'POST', 
            data: {
               reqbk_id : reqid ,
               bookid :  bookid,
               _token:'{{csrf_token()}}'
            },
            success: function(response) {
               console.log(response);
               toastr.success("Approval Cancelled", "Book Request cancelled");
               setTimeout(() => {
                  window.location.reload();
               }, 2000);  
            },
            error: function(xhr, status, error) {
               console.log('Error:', error); 
            }
         });
   }

   function withdrawreq(reqbookid,bookname){
      console.log("requested book id:"+reqbookid);
      $.ajax({
            url: '/withdrawreq', 
            type: 'POST', 
            data: {
               reqbk_id : reqbookid ,
               studentid : {{session('id')}},
               bookname :bookname,
               _token:'{{csrf_token()}}'
            },
            success: function(response) {
               console.log(response);
               toastr.success("Request Withdrawed", "Book Request withdrawed");
               setTimeout(() => {
                  window.location.reload();
               }, 2000);  
            },
            error: function(xhr, status, error) {
               console.log('Error:', error); 
            }
         });
   }

   function addcart(bookid,studentid){
   console.log("bookid:"+bookid);
   console.log("studentid:"+studentid);
   $.ajax({
         url: '/addtocart', 
         type: 'POST', 
         data: {
         bookid : bookid ,
         studentid : studentid,
         _token: '{{csrf_token()}}'
         },
         success: function(response) {
            console.log(response);
            if(response.status == "error"){
               toastr.error( "Book cann't be added to cart","Book Unavailable");
            }else{
               $('#cartcount').html(response);
               $(document).ready(function(){
                  toastr.success("Successfully Book added to Cart","Book added", );
               });
               setTimeout(() => {
                  window.location.reload();
               }, 2000);
            } 
         },
         error: function(xhr, status, error) {
            console.log('Error:', error); 
            toastr.error("Book exits", "Book exits in the Cart");
         }
   });
   }

</script> --}}