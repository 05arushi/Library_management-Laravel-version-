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
            toastr.success("Book added", "Successfully Book added to favourites");
          }else{
            toastr.error("Book cannot be added", "Book  exists in favourites or in cart");
          } 
      },
      error: function(xhr, status, error) {
          console.log('Error:', error); 
      }
  });
  }
}

//delete from favourite
   function deletefromcart(bookid,studentid){
      console.log("inside the delete book from cart");
      $.ajax({
      url: '/deletefromcart', 
      type: 'POST', 
      data: {
        bookid : bookid ,
        studentid : studentid,
       //_token: '{{csrf_token()}}'
       },
      success: function(response) {
          console.log(response);
          toastr.success("Book Removed", "Book removed from Cart");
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

   function sendrequest(bookids,studentid){
      console.log("send request to admin");
      //toastr.success("request successfully send","Request send");
      console.log(bookids);
      $.ajax({
            url:"/issuerequest",
            type:"POST",
            data:{
                book_id:bookids,
                stu_id:studentid,
                //_token: '{{csrf_token()}}'
            },
            success:function(data){
                console.log(data);
                Swal.fire({
                    title: "request submited!",
                    text: "status!",
                    icon: "success"
                });
            },
            error:function(xhr,status,error){
                console.error("request failed:"+error);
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