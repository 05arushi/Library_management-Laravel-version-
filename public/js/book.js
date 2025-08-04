$(document).ready(function(){   
   $(".default_option").click(function(){
      $(".dropdown ul").addClass("active");
   });

   $(".dropdown ul li").click(function(){
      var text = $(this).text();
      $(".default_option").text(text);
      $(".dropdown ul").removeClass("active");
   });

   var token = $('meta[name="csrf-token"]').attr('content');
   if (token) {
       $.ajaxSetup({
           headers: {
               'X-CSRF-TOKEN': token
           }
       });
   }
    
    $('.circle-container').fadeIn();
    
    $(window).on('load', function() {
        $('.circle-container').fadeOut();
    });

});

   function showdetails(bookid){
      console.log(bookid);
      $.ajax({
         url:'/showbookdetails',
         type:'POST',
         data:{
            id : bookid,
            //_token:'{{csrf_token()}}'
         },
        success: function(data) {
         var bookname = data.book_name;
         var author = data.book_author;
         var publisher = data.book_pub;
         var quantity = data.book_quantity;
         
         // Set the title of the popover
         $('#bk-popover-' + bookid).attr('title', author);
         
         // Prepare content for the popover
         var content = `
            <div>
                  <p><strong>Author:</strong> ${author}</p>
                  <p><strong>Publisher:</strong> ${publisher}</p>
                  <p><strong>Quantity:</strong> ${quantity}</p>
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

function getmodel(value){
   $.ajax({
         url:'/showbookmodel',
         type:'POST',
         data:{
             id : value,
         },
        success:function(data){
             $('#categorysection').html(data);
             $("#AddNewbook").modal('show');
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
        url: '/booksemoptions', 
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

  function dynamicdropcat() {
     //console.log("inside the dynamiccategory");
     var selectedCourseId = $('#selcourse').val(); 
  var selectedsem = $('#semnum').val(); 
  console.log("Selected sem ID: ", selectedsem); 
  console.log("Selected course ID: ", selectedCourseId); 
  $.ajax({
        url: '/bookcatoptions', 
        type: 'GET', 
        data: {
        courseid : selectedCourseId,
        semnum : selectedsem,
        },
        success: function(response) {
           console.log(response);
           if(response.length > 0){
              $('#catname').empty().append('<option value="0" selected>Select category</option>');
              $.each(response, function (key, value)  {
                 $('#catname').append('<option value="' + value.id + '">' + value.name + '</option>');
              });
           }else{
              console.log('No categories found');
              $('#catname').empty().append('<option value="0" selected>No category available</option>');
           }
        },
        error: function(xhr, status, error) {
           console.log('Error:', error); 
        }
        });
   }

  function dynamicdropsub(){
     var cid = $('#catname').val();
     console.log("category id is:"+cid);
     $.ajax({
           url: '/booksuboptions', 
           type: 'GET', 
           data: {
            catid : cid,
           },
           success: function(response) {
              console.log(response);
              if(response.length > 0){
                 $('#subject').empty().append('<option value="0" selected>Select Subject</option>');
                 $.each(response, function (key, value)  {
                    $('#subject').append('<option value="' + value.id + '">' + value.name + '</option>');
                 });
              }else{
                 console.log('No subjects found');
                 $('#subject').empty().append('<option value="0" selected>No Subjects available</option>');
              }
           },
           error: function(xhr, status, error) {
              console.log('Error:', error); 
           }
     });
  }


function insertupdate(){
   var fdata = document.getElementById('bookform');
   var formdata = new FormData(fdata);
   //formdata.append('_token', '{{csrf_token()}}');
   $.ajax({
      url:'/addbookdata',
      type:'POST',
      data:formdata,
      processData: false,  
      contentType: false,
      success:function(data){
         if(data.status == "success"){
            $(document).ready(function(){
            toastr.success("Record Updated", "Successfully Updated");
         });
         }else{
            $(document).ready(function(){
            toastr.error("Record Not Updated", "Enter details correctly");
            });
      }
       setTimeout(() => {
          window.location.reload();
       }, 2000);
      },
      error:function(xhr,status,error){
         console.log("Request failed: "+error);
      }
   });
}

function deletebook(bookid){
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
                              url:"/delbookdata",
                              type:"POST",
                              data:{
                                 id: bookid,
                                 //_token: '{{csrf_token()}}'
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

  function deletefavbook(bookid,studentid){
     $.ajax({
        url: '/removefromfav', 
        type: 'POST', 
        data: {
        bookid : bookid ,
        studentid : studentid,
        //_token: '{{csrf_token()}}'
        },
        success: function(response) {
           console.log(response);
           if(response.status == 'success'){
              toastr.success("Book removed", "Book removed from favourites");
              window.location.reload();
           }else{
              toastr.error("Error", "Book doesnot exists in favourites");
           } 
        },
        error: function(xhr, status, error) {
           console.log('Error:', error); 
        }
     });
  }

  function favbook(star,bookid,studentid) {
  if (star.style.color === 'rgb(255, 40, 40)') {  
        star.style.color = ''; 
        this.deletefavbook(bookid,studentid);
  } else {
        star.style.color = '#ff2828';  
        $.ajax({
        url: '/addtofav', 
        type: 'POST', 
        data: {
        bookid : bookid ,
        studentid : studentid,
        //_token: '{{csrf_token()}}'
        },
        success: function(response) {
           console.log(response);
           if(response.status == 'success'){
              $(document).ready(function(){
              toastr.success("Book added", "Successfully Book added to favourites");
           }); 
           }else{
              $(document).ready(function(){
              toastr.error("Book cannot be added", "Book  exists in favourites or in cart");
           }); 
           } 
        },
        error: function(xhr, status, error) {
           console.log('Error:', error); 
        }
  });
  }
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

  function suggestions(studentid){
  var selectElement = document.querySelector('#selectoption').value;
  var getdata = document.getElementById('getdata').value;
  console.log(selectElement +" "+getdata);
  $.ajax({
        url: '/datasuggestion', 
        type: 'POST', 
        data: {
        selectdata :selectElement,
        studentid :studentid,
        indata : getdata,
        },
        success: function(response) {
           if(response.status == 'error'){
              toastr.error("NO BOOK FOUND", "Book doesnot exists");
           }else{
           $("#studentFilterBooks").html(response.html);
           }
        },
        error: function(xhr, status, error) {
           console.log('Error:', error); 
        }
  });
  }

  function sendrequest(bookids,userid,role){
        console.log("role",role);
        console.log(bookids);
        $.ajax({
              url:"/issuerequest",
              type:"POST",
              data:{
                 book_id:bookids,
                 stu_id:userid,
                 role:role,
              },
              success:function(data){
                 console.log(data.status);
                 if(data.status == 'success'){
                    Swal.fire({
                    title: "request submited!",
                    text: "status!",
                    icon: "success"
                    });
                 }else{
                    toastr.error( "Request cann't be send","Book Unavailable");
                 }
              },
              error:function(xhr,status,error){
                 console.error("request failed:"+error);
              }
        });
  }
