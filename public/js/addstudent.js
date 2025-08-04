$(document).ready(function() {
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

function getmodel(studid){
    console.log(studid);
    $.ajax({
          url:'/addstudentmodel',
          type:"POST",
          data:{
             id : studid,
          },
          success:function(data){
             $('#Studentsection').html(data);
             $("#AddNewStudent").modal('show');
          },
          error:function(xhr,status,error){
              console.log("errors are " + error);
          }
      });
 }

 function getenrollid(){
    courseid = $('#studcourse').val();
    console.log(courseid);
    $.ajax({
       url:'/addstudentid',
          type:"POST",
          data:{
             id : courseid,
          },
          success:function(data){
             console.log(data);
             $('#enrollid').val(data);
          },
          error:function(xhr,status,error){
              console.log("errors are " + error);
          }
    });
 }

 function getstatus(){

    var status = $('#studstatus').val();
     if (status == 0){
       $('#studstatus').val(1);
       $('#studstatus').prop('checked', true);
     }else if (status == 1){
       $('#studstatus').val(0);
       $('#studstatus').prop('checked', false);
     }

 }

 function insertupdate(){
    var fdata = document.getElementById('studentform');
    var formdata = new FormData(fdata);
    console.log(studentid);
    console.log(studstatus.value);
    $.ajax({
       url:'/addstudentdata',
          type:"POST",
          data:formdata,
          processData: false,  
          contentType: false,
          success:function(data){
             console.log(data);
             $(document).ready(function(){
             toastr.success("Record Updated", "Successfully Updated");
                });
             setTimeout(() => {
                window.location.reload();
             }, 2000);
          },
          error:function(xhr,status,error){
              console.log("errors are " + error);
          }
    });
 }

 function deletestudent(stud_id){
    console.log(stud_id);
    Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                reverseButtons: true
                }).then((result) => {
                   if (result.isConfirmed) {
                      $.ajax({
                               url:"/delstudata",
                               type:"POST",
                               data:{
                                  id: stud_id,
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