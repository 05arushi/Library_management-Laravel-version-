@include('masterfiles.headerfiles')
<body>
    <div id="mainLayout">
        @include('masterfiles.sidebar') 
        @include('masterfiles.header')
        {{-- @include('masterfiles.loader') --}}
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
                <form action="{{url('/')}}/studprofile" method="POST" enctype="multipart/form-data">
                  @csrf
                 <div class="row">
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                           <label>First Name</label>
                           <input type="text" name="fname" id="fname" placeholder="Enter first name" class="form-control" value="{{ old('fname',$stud_det->first_name) }}" readonly>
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
                           <input type="text" name="lname" id="lname" placeholder="Enter Last name" class="form-control" value="{{old('lname',$stud_det->last_name)}}" readonly>
                        </div>
                        <span class="text-danger">
                            @error('lname')
                                {{$message}}
                            @enderror
                        </span>
                     </div>

                    @if($stud_det->role == 3)

                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                           <label>Enrollment Id</label>
                           <input type="text" name="enrollid" id="enrollid" class="form-control" value="{{old('enrollid',$stud_det->enrollment_id)}}" readonly>
                        </div>
                        <span class="text-danger">
                            @error('enrollid')
                                {{$message}}
                            @enderror
                        </span>
                    </div>

                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                           <label>Course</label>
                           <input type="text" name="coursename" id="coursename" class="form-control" value="{{old('coursename',$stud_det->course_name)}}" readonly>
                        </div>
                        <span class="text-danger">
                             @error('coursename')
                                 {{$message}}
                             @enderror
                         </span>
                     </div>

                    @else
                     
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                           <label>Usernames</label>
                           <input type="text" name="username" id="usernameid" class="form-control" value="{{old('username',$stud_det->username)}}" readonly>
                        </div>
                        <span class="text-danger">
                            @error('username')
                                {{$message}}
                            @enderror
                        </span>
                    </div>
                     @endif

                    <div class="col-lg-6 col-md-6 col-12">
                       <div class="form-group">
                          <label>Email</label>
                          <input type="email" name="email" id="email" placeholder="Enter email" class="form-control" value="{{old('email',$stud_det->email)}}" readonly>
                       </div>
                       <span class="text-danger">
                            @error('email')
                                {{$message}}
                            @enderror
                        </span>
                    </div>

                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="form-group">
                           <label>Phone No.</label>
                           <input type="text" name="studphoneno" id="studphoneno" class="form-control" value="{{old('studphoneno',$stud_det->phone_no)}}" readonly>
                        </div>
                        <span class="text-danger">
                             @error('studphoneno')
                                 {{$message}}
                             @enderror
                         </span>
                    </div>

                {{-- <div class="col-lg-6 col-md-6 col-12">
                       <div class="form-group">
                          <label>Upload Image</label>
                          <input type="file" name="image" id="image" class="form-control" accept="image/*" value="">
                       </div>
                       <span class="text-danger">
                            @error('image')
                                {{$message}}
                            @enderror
                        </span>
                    </div> --}}
        
                    <br>
                </div>
            </form>
            @if(session('role') == "student")
                <div class="col-lg-12">
                <div class="btn-box">
                    <button type="submit" class="btn btn-primary" onclick ="reqlink({{session('id')}})">Change Password</button>
                </div>
                </div>
            @endif
              </div>
           </div>
        </div>
     </div>
    </div>
</div>
    @include('masterfiles.footerfiles')
</body>

<script src="{{ asset('js/studprofile.js') }}"></script>
