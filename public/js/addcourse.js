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

function getmodel(courseid){
    $.ajax({
        url:'/addcoursemodel',
        type:"POST",
        data:{
           id : courseid,
           //_token : '{{csrf_token()}}'
        },
        success:function(data){
           $('#categorysection').html(data);
           $("#AddNewStore").modal('show');
        },
        error:function(xhr,status,error){
            console.log("errors are " + error);
        }
    });
}

function insertupdate(){
  var fdata = document.getElementById("courseform");
  var formdata = new FormData(fdata);
  //formdata.append('_token','{{csrf_token()}}');
  $.ajax({
     url:"/addcoursedata",
     type:"POST",
     data:formdata,
     processData:false,
     contentType:false,
     success:function(data){
        console.log(data);
        if(data.status == "success"){
           $(document).ready(function(){
           toastr.success("Record Updated", "Successfully Updated");
        });
        }else{
           $(document).ready(function(){
           toastr.error("Record Not Updated", "Enter data correctly");
           });
        }
      setTimeout(() => {
         window.location.reload();
      }, 2000);
     },
     error:function(xhr,status,error)
     {
        console.log("error are"+error);
     }
  });
}

function deletecourse(cid){
  Swal.fire({
              title: "Are you sure?",
              text: "You will not be able to recover this record!",
              icon: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Yes, delete it!",
              cancelButtonText: "Cancel",
              reverseButtons: true
              }).then((result) => {
                 if (result.isConfirmed) {
                    $.ajax({
                             url:"/delcoursedata",
                             type:"POST",
                             data:{
                                id: cid,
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