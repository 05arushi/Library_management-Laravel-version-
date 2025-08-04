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

function getmodel(semid){
    $.ajax({
       url:'/addsemmodel',
       type:"POST",
       data:{
          id : semid,
          //_token : '{{csrf_token()}}'
       },
       success:function(data){
          //console.log(data);
          $('#categorysection').html(data);
             $(".js-example-basic-multiple").select2();
             $("#AddNewStore").modal('show');
       }
    });
  }

 function dynamicdropsem() {
  var selectedCourseId = $('#coursename').val(); 
  console.log("Selected Course ID: ", selectedCourseId); 
  $.ajax({
      url: '/getdynamicsem', 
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


  function inputselect(){
      var limit = $('#totalcat').val();
      $('#catoptions').select2({
          maximumSelectionLength: limit,  
          minimumSelectionLength: 1,
          language: {
              maximumSelectionLength: function (args) {
                  return "You can only select " + args.maximum + " items."; 
              }
          }
      });
  }

  function insertupdate(){
    var fdata = document.getElementById("semesterform");
    var formdata = new FormData(fdata);
    //formdata.append('_token','{{csrf_token()}}');
    $.ajax({
       url:"/addsemesterdata",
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
             toastr.error("Record Not Updated", "Enter details correctly");
             });
       }
        setTimeout(() => {
           window.location.reload();
        }, 2000);
          //window.location.reload();
       },
       error:function(xhr,status,error)
       {
          console.log("error are"+error);
       }
    });
  }

  function deletesem(semid){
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
                               url:"/delsemdata",
                               type:"POST",
                               data:{
                                  id: semid,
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