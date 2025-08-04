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


function deletenotif(notifid){
    console.log("notification id:"+notifid);
    $.ajax({
    url: '/deletenotif', 
    type: 'POST', 
    data: {
      id : notifid,
     //_token: '{{csrf_token()}}'
     },
    success: function(response) {
        console.log(response);
        if(response.status == 'success'){
            toastr.success('notification deleted successfully','Notification deleted');
            setTimeout(() => {
            window.location.reload();
        }, 2000);
        }else{
            toastr.success('there is some error','Error occured');
        }
    },
    error: function(xhr, status, error) {
        console.log('Error:', error); 
    }
});
}

function markread(notifyid){
    console.log("notificationid: "+notifyid);
    $.ajax({
    url: '/markread', 
    type: 'POST', 
    data: {
        notifyid : notifyid,
     //_token: '{{csrf_token()}}'
     },
    success: function(response) {
        console.log(response);
        setTimeout(() => {
            window.location.reload();
        }, 2000);
    },
    error: function(xhr, status, error) {
        console.log('Error:', error); 
    }
});
}