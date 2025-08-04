<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>SignupPage</title>
   <link rel="icon" href="{{ asset('img/favicon-16x16.png') }}" type="image/png" sizes="16x16">
   <link rel="icon" href="{{ asset('img/favicon-32x32.png') }}" type="image/png" sizes="32x32">

   <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
   <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
   <link rel="stylesheet" href="{{ asset('css/master.css') }}">
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
   <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

</head>

<body>
   <section class="login-wraper" style="background: url('{{ asset('img/lib_bg.jpg') }}') center no-repeat; background-size: cover;">
      <div class="container">
         <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-9 col-12">
               <div class="loginInfo">
                  <div class="brandLogo">
                     <img src="{{ asset('img/books.gif') }}" alt="">
                  </div>

                  <div class="loginTitle">
                     <h4>Welcome !</h4>
                     <p>Your gateway of knowledge and imagination</p>
                  </div>

                  <form method="POST" action="{{url('/')}}/signup">
                     @csrf

                  <div class="row">
                     <div class="form-group col-md-6">

                        <label>First Name</label>
                        <div class="IconInput">
                           <input type="text" name="fname" id="" class="form-control" placeholder="Enter Firstname" value="{{ old('fname') }}">
                           <i class="material-icons">person</i>
                        </div>
                        <span class="text-danger">
                           @error('fname')
                              {{$message}}
                           @enderror
                     </span>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Last Name</label>
                        <div class="IconInput">
                           <input type="text" name="lname" id="" class="form-control" placeholder="Enter Lastname" value="{{old('lname')}}">
                           <i class="material-icons">person</i>
                        </div>
                        <span class="text-danger">
                           @error('lname')
                              {{$message}}
                           @enderror
                     </span>
                     </div>
               </div>

                  <div class="form-group">
                     <label>Username</label>
                     <div class="IconInput">
                        <input type="text" name="username" id="" class="form-control" placeholder="Enter Username" value="{{old('username')}}">
                        <i class="material-icons">person</i>
                     </div>
                     <span class="text-danger">
                        @error('username')
                            {{$message}}
                        @enderror
                    </span>
                  </div>

                  <div class="form-group">
                     <label>Phone no</label>
                     <div class="IconInput">
                        <input type="text" name="phoneno" id="" class="form-control" placeholder="Enter Phone no" value="{{old('phoneno')}}">
                        <i class="material-icons">phone</i>
                     </div>
                     <span class="text-danger">
                        @error('phoneno')
                            {{$message}}
                        @enderror
                    </span>
                  </div>

                  <div class="form-group">
                     <label>Email</label>
                     <div class="IconInput">
                        <input type="email" name="email" id="" class="form-control" placeholder="Enter Email" value="{{old('email')}}">
                        <i class="material-icons">mail</i>
                     </div>
                     <span class="text-danger">
                        @error('email')
                            {{$message}}
                        @enderror
                    </span>
                  </div>

                  <div class="row">
                     <div class="form-group col-md-6">
                        <label>Password</label>
                        <div class="IconInput">
                           <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password" value="{{old('password')}}">
                           <i class="material-icons pswd-show">visibility</i>
                           <!-- <i class="material-icons pswd-hide">visibility_off</i> -->
                        </div>
                        <span class="text-danger">
                           @error('password')
                              {{$message}}
                           @enderror
                     </span>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Repeat Password</label>
                        <div class="IconInput">
                           <input type="password" name="reppassword" id="reppassword" class="form-control" placeholder="Enter Password" value="{{old('reppassword')}}">
                           <i class="material-icons pswd-show">visibility</i>
                           <!-- <i class="material-icons pswd-hide">visibility_off</i> -->
                        </div>
                        <span class="text-danger">
                           @error('reppassword')
                              {{$message}}
                           @enderror
                     </span>
                     </div>
                  </div>

                  <div class="loginBtn">
                     <button class="btn btn-primary" id="submitbtn">Signup</button>
                 </div>
               </form>
               <p style="padding-top:25px;text-align:center;">Already a user? <a href="{{url('/')}}/login">Click Here</a></p>
               </div>
            </div>
         </div>
      </div>
   </section>

  <!-- jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

<!-- Bootstrap -->
<script src="{{ asset('js/bootstrap.js') }}"></script>
<script src="{{ asset('js/signup.js') }}"></script>

{{-- <script>
   $(".pswd-show").click(function() {
       var passwordField = $(this).siblings("input");
       if (passwordField.attr("type") === "password") {
           passwordField.attr("type", "text");
           $(this).text("visibility_off"); // Update icon
       } else {
           passwordField.attr("type", "password");
           $(this).text("visibility"); // Update icon
       }
   });

   document.getElementById("submitbtn").addEventListner('click', function(event) {
      var password = document.getElementById('password').value;
       var reppassword = document.getElementById('reppassword').value;

       document.getElementById('password-error').textContent = '';
       document.getElementById('reppassword-error').textContent = '';

       if (password !== reppassword) {
          
           event.preventDefault();
       
           document.getElementById('reppassword-error').textContent = 'Passwords do not match.';
       } else {
           document.getElementById('password-error').textContent = '';
       }
   });
</script> --}}

</body>

</html>
