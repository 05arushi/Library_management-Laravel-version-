@include('masterfiles.headerfiles')

<link rel="stylesheet" href="{{ asset('css/student.css') }}">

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
                     <span>All Staff</span>
                  </h2>
               </div>
            </div>
         </div>

         <div class="row">
            <div class="col-lg-12">
               <div class="card">
                  <div class="card-header">
                     <h6>Staff List <i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                           data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                           data-bs-title="Displays the Staff of the Library. Update status and edit Staff of the Library.">help</i>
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
                                       <th>Staff Desgnation</th>
                                       <th>Start Date</th>
                                       <th>First Name</th>
                                       <th>Last Name</th>
                                       <th>Gender</th>
                                       <th>Phone no</th>
                                       <th>Staff Mail</th>
                                       <th>Status</th>
                                       <th class="text-end">Actions</th>
                                    </tr>
                                 </thead>

                                 <tbody>
                                    @if(count($stfdata))
                                    @foreach($stfdata as $sdata)
                                       <tr>
                                          <td>{{$sdata->position}}</td>
                                          <td>{{$sdata->date}}</td>
                                          <td>{{$sdata->first_name}}</td>
                                          <td>{{$sdata->last_name}}</td>
                                          <td>
                                             @if($sdata->gender == 'F')
                                                Female
                                             @elseif($sdata->gender == 'M')
                                                Male
                                             @else
                                                Others
                                             @endif
                                             </td>
                                          <td>{{$sdata->phone_no}}</td>
                                          <td>{{$sdata->email}}</td>
                                          <td>
                                             @if($sdata->status)
                                                <span class="badge badge">Active</span>
                                             @else
                                                <span class="badge badge">Inactive</span>
                                             @endif
                                          </td>
                                          <td>
                                             <div class="action-btns">
                                                <button type="button" class="btn btn-sm iconBtn btn-primary" onclick = "getmodel('{{$sdata->id}}')">
                                                   <i class="material-icons">edit</i>
                                                </button>
   
                                                <button type="button" class="btn btn-sm iconBtn btn-danger" onclick = "deletestaff('{{$sdata->id}}')">
                                                   <i class="material-icons">delete</i>
                                                </button>
                                             </div>
                                          </td>
                                       </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                       <td  colspan="9" style="text-align: center;">No Staff data available</td>
                                    </tr>
                                    @endif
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
<div class="modal fade" id="AddNewStaff" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="AddNewStoreLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="AddNewStoreLabel">Staff Details</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="Staffsection">
              
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
               <button type="button" class="btn btn-primary" onclick = "insertupdate()">Submit</button>
            </div>
         </div>
      </div>
</div>


<script src="{{ asset('js/addstaff.js') }}"></script>