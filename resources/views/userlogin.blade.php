<!DOCTYPE html>
<html lang="en">
   @include('masterfiles.headerfiles')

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
                     <h4>Welcome!</h4>
                     <h3>For Student Login</h3>
                     <p>Happy to see you!</p>
                  </div>
                  <form method="POST" action="{{url('/')}}/userlogin">
                    @csrf
                  <div class="form-group">
                     <label>Login Id</label>
                     <div class="IconInput">
                        <input type="text" name="loginid" id="loginid" class="form-control" placeholder="Enter Username" value="{{old('username')}}">
                        <i class="material-icons">person</i>
                     </div>
                     <span class="text-danger" id="loginerror">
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
                </form>
                <br>
                <p>Forgot Password? <a href="#" onclick="reqlink()">Click Here!</a></p>
               </div>
            </div>
         </div>
      </div>
   </section>
   @include('masterfiles.footerfiles')
   
</body>
   
<script src="{{ asset('js/userlogin.js') }}"></script>

</html>