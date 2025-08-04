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
                           <i class="material-icons">article</i>
                        </div>
                        <span>All Courses</span>
                     </h2>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                  <div class="card">
                     <div class="card-header">
                        <h6>Courses List <i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                              data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                              data-bs-title="Displays courses synchronized to the course database. Update status and edit course database.">help</i>
                        </h6>
                        <div class="btn-box rightItems">
                           <button type="button" class="btn btn-primary" onclick = "getmodel(0)">
                              <i class="material-icons">add</i>
                              Add New
                           </button>
                        </div>
                     </div>
   
                     <div class="card-body">
                        <div class="row">
                           <div class="col-lg-12">
                              <div class="table-responsive table-verticalScrolled">
                                 <table class="table table-bordered">
                                    <thead>
                                       <tr>
                                          <th>Course</th>
                                          <th>Course Abbrevation</th>
                                          <th>Total Semester</th>
                                          <th class="text-end">Actions</th>
                                       </tr>
                                    </thead>
   
                                    <tbody>
                                       @foreach($coursedata as $cdata)
                                       <tr>
                                          <td>{{$cdata->course_name}}</td>
                                          <td>{{$cdata->course_abb}}</td>
                                          <td>{{$cdata->total_sem}}</td>
                                          <td>
                                             <div class="action-btns">
                                                <button type="button" class="btn btn-sm iconBtn btn-primary" onclick = "getmodel({{$cdata->id}})">
                                                   <i class="material-icons">edit</i>
                                                </button>

                                                <button type="button" class="btn btn-sm iconBtn btn-danger" onclick = "deletecourse('{{$cdata->id}}')">
                                                   <i class="material-icons">delete</i>
                                                </button>

                                             </div>
                                          </td>
                                       </tr>
                                       @endforeach
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
    </div>
    @include('masterfiles.footerfiles')
</body>

{{-- Model --}}
<div class="modal fade" id="AddNewStore" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="AddNewStoreLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="AddNewStoreLabel">Add New Course</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="categorysection">
              
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
               <button type="button" class="btn btn-primary" onclick = "insertupdate()">Submit</button>
            </div>
         </div>
      </div>
</div>
<script src="{{ asset('js/addcourse.js') }}"></script>
