$("form").on("submit", function(event) {
    console.log("Form is being submitted!");
   });

   function reqlink(){
      var eid = document.getElementById('loginid').value;
      console.log( "eid is :"+eid);
      if(!eid){
         const loginerror = document.getElementById('loginerror');
         loginerror.textContent = 'Enter login Id';
         loginerror.style.display = 'block'; 
         return false;
      }
      $.ajax({
         url: '/reqpswlink', 
         type: 'POST', 
         data: {
            eid : eid,
            //_token: '{{csrf_token()}}'
            },
         success: function(response) {
               console.log(response);
               toastr.success("Check mail", "Link send");
         },
         error: function(xhr, status, error) {
               toastr.error("user not exits","Invalid user");
               console.log('Error:', error); 
         }
         });
   }

   function togglePasswordVisibility(inputId) {
      var input = document.getElementById(inputId);  
      var iconShow = input.nextElementSibling;  
      var iconHide = iconShow.nextElementSibling;  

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