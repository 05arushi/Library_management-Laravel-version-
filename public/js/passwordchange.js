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
});

function togglePasswordVisibility(inputId, iconClass) {
    var input = document.getElementById(inputId);
    var iconShow = document.querySelector(`#${inputId} ~ .pswd-show`);
    var iconHide = document.querySelector(`#${inputId} ~ .pswd-hide`);

    if (input.type === "password") {
        input.type = "text";
        iconShow.style.display = "none";
        iconHide.style.display = "inline-block";
    } else {
        input.type = "password";
        iconShow.style.display = "inline-block";
        iconHide.style.display = "none";
    }
}

function updatepass(){
 var formdata = new FormData($('#pswchangeform')[0]);
 //formdata.append('_token', '{{csrf_token()}}');
 
 // Logging the FormData contents
 for (var pair of formdata.entries()) {
     console.log(pair[0]+ ': ' + pair[1]);
 }
 $.ajax({
     url:'/verifypsw',
     type:"POST",
     data:formdata,
     processData: false,  
     contentType: false,
     success:function(data){
         console.log(data);
         if (data.message === 'Password updated successfully!') {
             toastr.success(data.message); 
             setTimeout(function() {
                 window.location.href = '/userlogin';  
             }, 2000); 
         } else {
             toastr.error(data.message);
         }
     },
     error:function(xhr,status,error){
         console.log("errors are " + error);
     }
 });
}