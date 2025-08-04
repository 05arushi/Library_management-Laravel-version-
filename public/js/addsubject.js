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
        url:'/showsubmodel',
        type:'POST',
        data:{
            id : value,
        },
       success:function(data){
            console.log(data);
            $('#categorysection').html(data);
            $("#AddNewSubject").modal('show');
        },
        error:function(xhr, status, error){
            console.log("Request failed"+error);
        }
    });
}

function insertupdate(){
  var fdata = document.getElementById("subjectform");
  var formdata = new FormData(fdata);
    $.ajax({
        url:'/addsubdata',
        type:'POST',
        data:formdata,
        processData: false,  
        contentType: false,
       success:function(data){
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
        error:function(xhr, status, error){
            console.log("Request failed"+error);
        }
    });
}

function dynamicdropsem() {
   var selectedCourseId = $('#selcourse').val(); 
   console.log("Selected Course ID: ", selectedCourseId); 
   $.ajax({
      url: '/getsemoptions', 
      type: 'GET', 
      data: {
      id : selectedCourseId },
      success: function(response) {
         console.log(response);
         $('#subsem').empty().append('<option value="0" selected>Select Semester</option>');
         $.each(response, function (key, value)  {
               $('#subsem').append('<option value="' + value.id + '">' + value.name + '</option>');
         });
      },
      error: function(xhr, status, error) {
         console.log('Error:', error); 
      }
   });
}

function dynamicdropcat() {
   console.log("inside the dynamiccategory");
   var selectedCourseId = $('#selcourse').val(); 
   var selectedsem = $('#subsem').val(); 
   console.log("Selected sem ID: ", selectedsem); 
   console.log("Selected course ID: ", selectedCourseId); 
   $.ajax({
      url: '/getcatoptions', 
      type: 'GET', 
      data: {
      courseid : selectedCourseId,
      semnum : selectedsem,
      },
      success: function(response) {
         console.log(response);
         if(response.length > 0){
            console.log("inside if statement");
            $('#subcat').empty().append('<option value="0" selected>Select category</option>');
            $.each(response, function (key, value)  {
               $('#subcat').append('<option value="' + value.id + '">' + value.name + '</option>');
            });
         }else{
            console.log('No categories found');
            $('#subcat').empty().append('<option value="0" selected>No category available</option>');
         }
      },
      error: function(xhr, status, error) {
         console.log('Error:', error); 
      }
   });
}

function deletesub(subid){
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
                             url:"/delsubjectdata",
                             type:"POST",
                             data:{
                                id: subid,
                                _token: '{{csrf_token()}}'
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