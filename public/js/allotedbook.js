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
