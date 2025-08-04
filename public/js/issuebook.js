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


function returnbbok(requestid){
    $.ajax({
    url: '/returnbook', 
    type: 'POST', 
    data: {
        req_id : requestid,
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
     //_token: '{{csrf_token()}}'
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
      //_token:'{{csrf_token()}}'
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