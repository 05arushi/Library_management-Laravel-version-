
$(document).ready(function() {
    // Set CSRF token globally for all AJAX requests
    var token = $('meta[name="csrf-token"]').attr('content');
    if (token) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': token
            }
        });
    }

     //jquery till the page is loaded
     $('.circle-container').fadeIn();
     // Once the window is fully loaded, fade out the loader
     $(window).on('load', function() {
         $('.circle-container').fadeOut();
     });
 });



function getmodel(reqbookid){
    $.ajax({
          url:'/reqbookdetails',
          type:'POST',
          data:{
             req_id : reqbookid,
             //_token:'{{csrf_token()}}'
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
       role = document.getElementById('role').value;
       console.log("approved request id:"+reqid);
       console.log("Book id:"+bookid);
       //jquery till the page is loaded
       $('.circle-container').fadeIn();
       // Once the window is fully loaded, fade out the loader
       $(window).on('load', function() {
           $('.circle-container').fadeOut();
       });
   
      $.ajax({
          url: '/approvereq', 
          type: 'POST', 
          data: {
             reqbk_id : reqid ,
             bookid :  bookid,
             role : role,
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
    role = document.getElementById('role').value;
    console.log("approved request id: "+reqid+"book id: "+bookid);
    $.ajax({
          url: '/cancelreq', 
          type: 'POST', 
          data: {
             reqbk_id : reqid ,
             bookid :  bookid,
             role : role,
          },
          success: function(response) {
             //console.log(response);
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

 function withdrawreq(reqbookid,bookname,studentid){
    console.log("requested book id:"+reqbookid);
    $.ajax({
          url: '/withdrawreq', 
          type: 'POST', 
          data: {
             reqbk_id : reqbookid ,
             studentid : studentid,
             bookname :bookname,
             //_token:'{{csrf_token()}}'
          },
          success: function(response) {
             //console.log(response);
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
       //_token: '{{csrf_token()}}'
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
