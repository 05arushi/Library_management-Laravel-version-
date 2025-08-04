<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login Page</title>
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
                     <h4>Welcome back!</h4>
                     <h3>SignIn</h3>
                     <p>Happy to see you again!</p>
                  </div>
                  <form method="POST" action="{{url('/')}}/login">
                    @csrf
                  <div class="form-group">
                     <label>Enrollment Id / Username</label>
                     <div class="IconInput">
                        <input type="text" name="loginid" id="loginid" class="form-control" placeholder="Enter Username" value="{{old('loginid')}}">
                        <i class="material-icons">person</i>
                     </div>
                     <span class="text-danger">
                        @error('loginid')
                            {{$message}}
                        @enderror
                    </span>
                  </div>

                  <div class="form-group" >
                     <label>Password</label>
                     <div class="IconInput">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password" value="{{old('password')}}">
                        <i class="material-icons pswd-show" onclick="togglePasswordVisibility('password')">visibility</i>
                        <i class="material-icons pswd-hide" onclick="togglePasswordVisibility('password')" style="display:none;">visibility_off</i>
                     </div>
                     <span class="text-danger">
                        @error('password')
                            {{$message}}
                        @enderror
                    </span>
                  </div>

                  <div class="loginBtn">
                    <button type="submit" class="btn btn-primary">LOGIN</button>
                  </div>
                  <p style="padding-top:25px;text-align:center;">For New Admin <a href="{{url('/')}}/signup">Click Here!</a></p>
                  {{-- <p style="text-align:center;">For Student Login <a href="{{url('/')}}/userlogin">Click Here!</a></p> --}}
                </form>
               </div>
            </div>
         </div>
      </div>
   </section>

   <!-- j query -->
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

   <!-- Bootstrap -->
   <script src="{{ asset('js/bootstrap.js') }}"></script>
</body>

</html>

<script>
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
</script>