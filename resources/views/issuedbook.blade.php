
{{-- <script src="https://kit.fontawesome.com/b99e675b6e.js"></script> --}}

<link rel="stylesheet" href="{{ asset('css/issuebook.css') }}">
@include('masterfiles.headerfiles')
<link rel="stylesheet" href="{{ asset('css/searchbar.css') }}">
<link rel="stylesheet" href="{{ asset('css/bookoverlay.css') }}">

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
                     <span>Books History</span>
                  </h2>
               </div>
            </div>
         </div>


         <div class="row">
            <div class="col-lg-12">
               <div class="card">
                  <div class="card-header">
                     <h6>Books List </h6>

                     {{-- adding dropdown --}}
                     <div class="btn-box rightItems">
                        <div class="custom-select">
                           <select class="form-control" id="showbooks" name="status" onchange="suggestions();">
                              <option value="issuebk" selected="selected">Issued Books</option>
                              <option value="returnbk">Returned Books</option>
                              <option value="rejectedbk">Rejected Requests</option>
                           </select>
                        </div>
                     </div>

                  </div>

                  <div class="card-body">
                     <div class="row" id="studentFilterBooks">
                        <div class="col-lg-12">
                           <div class="table-responsive table-verticalScrolled">
                              <table class="table table-bordered">
                                 <thead>
                                    <tr>
                                       <th>Book Name</th>
                                       <th>Book Publisher</th>
                                       <th>Book Author</th>
                                       <th>Issue date</th>
                                       <th>Status</th>
                                    </tr>
                                 </thead>

                                 <tbody>
                                 @if(count($bookdata))
                                 @foreach($bookdata as $bkdata)
                                    <tr>
                                       <td>{{$bkdata->book_name}}</td>
                                       <td>{{$bkdata->book_pub}}</td>
                                       <td>{{$bkdata->book_author}}</td>
                                       <td>{{$bkdata->issue_date}}</td>
                                       <td>
                                          <div class='action-btns'>
                                             <button type='button' class='btn btn-danger' onclick='returnbbok({{$bkdata->req_id}})'>
                                                Return
                                            </button>                                               
                                          </div>
                                    </td>
                                    </tr>
                                 @endforeach
                                 @else
                                    <tr>
                                       <td  colspan="5" style="text-align: center;">No issued book data available</td>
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

<script src="{{ asset('js/issuebook.js') }}"></script>

{{-- <script>

    function returnbbok(requestid,bookid){
        console.log("requestid: "+requestid+" bookid:"+bookid);
        $.ajax({
        url: '/returnbook', 
        type: 'POST', 
        data: {
            req_id : requestid,
            _token: '{{csrf_token()}}'
         },
        success: function(response) {
            console.log(response);
            if(response.status == 'success'){
                toastr.success('Book returned succesfully','Book Returned');
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            }else{
               toastr.error("book cann't be returned","ERROR");
            }
        },
        error: function(xhr, status, error) {
            console.log('Error:', error); 
        }
    });
    }

function suggestions(){
   var selectElement = document.querySelector('#showbooks').value;
   console.log(" selected value: "+selectElement);
 $.ajax({
      url: '/studentbk', 
      type: 'POST', 
      data: {
         selectopt:selectElement,
         _token: '{{csrf_token()}}'
       },
      success: function(response) {
         console.log(response);
          $("#studentFilterBooks").html(response.htmltxt);
      },
      error: function(xhr, status, error) {
          console.log('Error:', error); 
      }
  });
}

    function showdetails(bookid){
    console.log(bookid);
    $.ajax({
       url:'/showbookdetails',
       type:'POST',
       data:{
          id : bookid,
          _token:'{{csrf_token()}}'
       },
      success: function(data) {
       var bookname = data.book_name;
       var author = data.book_author;
       var publisher = data.book_pub;
       
       // Set the title of the popover
       $('#bk-popover-' + bookid).attr('title', author);
       
       // Prepare content for the popover
       var content = `
          <div>
                <p><strong>Author:</strong> ${author}</p>
                <p><strong>Publisher:</strong> ${publisher}</p>
          </div>
       `;
       var title = `<i class="material-icons">import_contacts</i> ${bookname}`
       // Dispose of the previous popover and set the new content
       $('#bk-popover-' + bookid).popover('dispose');
       $('#bk-popover-' + bookid).attr('data-content', content);
       
       // Reinitialize the popover with new content
       $('#bk-popover-' + bookid).popover({
          title: title,
          trigger: 'focus',
          content: content,
          placement: "top",
          html: true,
       }).popover('show'); 
    },
       error:function(xhr,status,error){
          console.log("request failed"+error);
       }
    });
 }
</script> --}}
