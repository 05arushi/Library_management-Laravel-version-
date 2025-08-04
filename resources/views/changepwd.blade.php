<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Change Password</title>
   <<link rel="icon" href="{{ asset('img/books_16x16.png') }}" type="image/png" sizes="16x16">

   <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
   <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
   <link rel="stylesheet" href="{{ asset('css/master.css') }}">
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
   <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
</head>

<body>
   @php
      $user_id = request()->query('user_id');
      //dd($user_id); 
   @endphp

   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
   <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
   
   <section class="login-wraper" style="background: url('{{ asset('img/lib_bg.jpg') }}') center no-repeat; background-size: cover;">
      <div class="container">
         <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-9 col-12">
               <div class="loginInfo">
                  <div class="brandLogo">
                     <img src="{{ asset('img/books.gif') }}" alt="">
                  </div>
                  @if(!$user_id)
                     <div id="PasswordChangeSection">

                     @if ($exitsdata)
                        <div class="loginTitle">
                              <h4>Welcome!</h4>
                              <p><b>{{$exitsdata->first_name}}</b></p>
                              <p>Change your Password!</p>
                        </div>
                           <form method="POST" id="pswchangeform">
                              @csrf
                              <input type="hidden" name="studentid" id="studentid" value = "{{$exitsdata->id}}">

                              <div class="form-group">
                                    <label for="password">Current Password</label>
                                    <div class="IconInput">
                                       <input type="password" name="password" id="password" class="form-control" placeholder="Enter Current Password" value="{{ old('password') }}">
                                       <i class="material-icons pswd-show" onclick="togglePasswordVisibility('newpsw', 'pswd-show')">visibility</i>
                                       <i class="material-icons pswd-hide" onclick="togglePasswordVisibility('newpsw', 'pswd-show')" style="display:none">visibility_off</i>
                                    </div>
                              </div>
                           
                              <div class="form-group">
                                 <label for="newpsw">New Password</label>
                                 <div class="IconInput">
                                    <input type="password" name="newpsw" id="newpsw" class="form-control" placeholder="Enter New Password" value="{{ old('newpsw') }}">
                                    <i class="material-icons pswd-show" onclick="togglePasswordVisibility('newpsw', 'pswd-show')">visibility</i>
                                    <i class="material-icons pswd-hide" onclick="togglePasswordVisibility('newpsw', 'pswd-show')"  style="display:none">visibility_off</i>
                                 </div>
                              </div>
                              <div class="loginBtn">
                                 <button type="button" class="btn btn-primary" onclick="updatepass()">Change</button>
                              </div>   
                           </form>                          
                     @else
                           <div style="text-align: center;">
                              <img src='{{ asset('img/error.png') }}' alt='' style="display: inline-block;">
                              <h4><b>Whoops!that's an expired Link.</b></h4>
                              <p>Made another request to get the link</p>
                           </div><br>
                     @endif
                     </div>
                  @else
                  <div id="PasswordChangeSection">

                     @if ($exitsdata)
                      <div class="loginTitle">
                            <h4>Welcome!</h4>
                            <h3>{{$user_id}}</h3>
                            <p>Change your Password!</p>
                      </div>
                         <form method="POST" id="pswchangeform">
                            @csrf
                            <input type="hidden" name="enrollid" id="enrollid" value = "{{$user_id}}">
                           
                            <div class="form-group">
                               <label for="newpsw">Enter New Password</label>
                               <div class="IconInput">
                                  <input type="password" name="newpsw" id="newpsw" class="form-control" placeholder="Enter New Password" value="{{ old('newpsw') }}">
                                  <i class="material-icons pswd-show" onclick="togglePasswordVisibility('newpsw', 'pswd-show')">visibility</i>
                                  <i class="material-icons pswd-hide" onclick="togglePasswordVisibility('newpsw', 'pswd-show')"  style="display:none">visibility_off</i>
                               </div>
                            </div>
                            <div class="loginBtn">
                               <button type="button" class="btn btn-primary" onclick="updatepass()">Change</button>
                            </div>   
                         </form>                          
                     @else
                         <div style="text-align: center;">
                            <img src='{{ asset('img/error.png') }}' alt='' style="display: inline-block;">
                            <h4><b>Whoops!that's an expired Link.</b></h4>
                            <p>Made another request to get the link</p>
                         </div><br>
                     @endif
                   </div>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </section>

   <!-- j query -->
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

   <!-- Bootstrap -->
   <script src="{{ asset('js/bootstrap.js') }}"></script>
   <script src="{{ asset('js/passwordchange.js') }}"></script>
</body>

</html>
<script>
 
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
      formdata.append('_token', '{{csrf_token()}}');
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
                  window.location.href = '/';  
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

</script>
