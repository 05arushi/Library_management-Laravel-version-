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

function reqlink(studentid){
    console.log("password change request by student = "+studentid);
    $.ajax({
    url: '/reqpswlink', 
    type: 'POST', 
    data: {
     studentid : studentid,
     //_token: '{{csrf_token()}}'
     },
    success: function(response) {
        console.log(response);
        toastr.success("Check mail", "Link send");
        window.locatio.reload();
    },
    error: function(xhr, status, error) {
        console.log('Error:', error); 
    }
    });
}