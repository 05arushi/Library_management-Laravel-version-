@include('masterfiles.headerfiles')
<body>
    <div id="mainLayout">
        @include('masterfiles.sidebar')
        @include('masterfiles.header')
        @include('masterfiles.loader')
      <div class="mainBody">
         <div class="row">
               <div class="col-lg-12">
                  <div class="pageTitle">
                     <h2>
                        <div class="TitleIcon">
                           <i class="material-icons">manage_accounts</i>
                        </div>
                        <span>Profile Setting</span>
                     </h2>
                  </div>
               </div>
         </div>

            <div class="row">
               <div class="col-lg-12">
                  <div class="card">
                     <div class="card-header">
                        <h6>Account Settings</h6>
                     </div>

                     <div class="row">
                        @if (session('success'))
                              <span class="alert alert-success alert-dismissible fade show">
                                    {{ session('success') }}
                              </span>
                        @endif
                        </div>

                     <div class="card-body">
                        <form action="{{url('/')}}/myprofile" method="POST" enctype="multipart/form-data">
                           @csrf
                        <div class="row">
                           <div class="col-lg-6 col-md-6 col-12">
                                 <div class="form-group">
                                    <label>First Name</label>
                                    <input type="text" name="fname" id="fname" placeholder="Enter first name" class="form-control" value="{{ old('fname',$user->first_name) }}" required>
                                 </div>
                                 <span class="text-danger">
                                    @error('fname')
                                       {{$message}}
                                    @enderror
                                 </span>
                              </div>
                           
                              <div class="col-lg-6 col-md-6 col-12">
                                 <div class="form-group">
                                    <label>Last Name</label>
                                    <input type="text" name="lname" id="lname" placeholder="Enter Last name" class="form-control" value="{{old('lname',$user->last_name)}}" required>
                                 </div>
                                 <span class="text-danger">
                                    @error('lname')
                                       {{$message}}
                                    @enderror
                                 </span>
                              </div>

                           <div class="col-lg-6 col-md-6 col-12">
                              <div class="form-group">
                                 <label>Email</label>
                                 <input type="email" name="email" id="email" placeholder="Enter email" class="form-control" value="{{old('email',$user->email)}}" required>
                              </div>
                              <span class="text-danger">
                                    @error('email')
                                       {{$message}}
                                    @enderror
                                 </span>
                           </div>

                           <div class="col-lg-6 col-md-6 col-12">
                              <div class="form-group">
                                 <label>Upload Image</label>
                                 <input type="file" name="image" id="image" class="form-control" accept="image/*" value="">
                              </div>
                              <span class="text-danger">
                                    @error('image')
                                       {{$message}}
                                    @enderror
                                 </span>
                           </div>

                           <div class="col-lg-12">
                              <div class="btn-box">
                                 <button type="submit" class="btn btn-primary">Save</button>
                                 <button type="button" class="btn btn-outline-primary">Cancel</button>
                              </div>
                           </div>
                           <br>
                        </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
   </div>
    @include('masterfiles.footerfiles')
</body>

<script src="{{ asset('js/studprofile.js') }}"></script>