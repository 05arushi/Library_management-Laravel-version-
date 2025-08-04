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

function getmodel(value){
    $.ajax({
              url: "/categorydata",
              type: "POST",
              data: {
                      id: value,
                      //_token : '{{csrf_token()}}'
              },
              success: function(data) {
                   $('#categorysection').html(data);
                   $("#AddNewStore").modal('show');
              },
              error: function(xhr, status, error) {
                      console.error("Request failed: " + error);
              }
      });

 }

 function deletecategory(catid){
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
                               url:"/delcategorydata",
                               type:"POST",
                               data:{
                                  id: catid,
                                 // _token: '{{csrf_token()}}'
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
 
 function insertupdate(){
  var form = document.getElementById('categoryform');
  var formdata = new FormData(form);
  //formdata.append('_token', '{{csrf_token()}}');
  $.ajax({
     url:"/altercategorydata",
     type:"POST",
     data:formdata,
     processData: false,  
     contentType: false,
     success:function(data){
       console.log(data.status);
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
       console.error("Request failed" + error);
     }
  });
 }