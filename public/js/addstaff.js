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
 
 function getmodel(stfid){
     console.log(stfid);
     $.ajax({
           url:'/addstaffmodel',
           type:"POST",
           data:{
              id : stfid,
           },
           success:function(data){
              $('#Staffsection').html(data);
              $("#AddNewStaff").modal('show');
           },
           error:function(xhr,status,error){
               console.log("errors are " + error);
           }
       });
  }
 

function getstatus(){
 
     var status = $('#stfstatus').val();
      if (status == 0){
        $('#stfstatus').val(1);
        $('#stfstatus').prop('checked', true);
      }else if (status == 1){
        $('#stfstatus').val(0);
        $('#stfstatus').prop('checked', false);
      }
}
 
  function insertupdate(){
     var fdata = document.getElementById('staffform');
     var formdata = new FormData(fdata);
     console.log(staffid);
     console.log(stfstatus.value);
     $.ajax({
        url:'/addstaffdata',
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
 
function deletestaff(stf_id){
    console.log(stf_id);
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
                            url:"/delstfdata",
                            type:"POST",
                            data:{
                                id: stf_id,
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