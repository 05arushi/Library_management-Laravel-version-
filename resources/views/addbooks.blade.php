
{{-- <script src="https://kit.fontawesome.com/b99e675b6e.js"></script> --}}
@include('masterfiles.headerfiles')
<link rel="stylesheet" href="{{ asset('css/searchbar.css') }}">
<link rel="stylesheet" href="{{ asset('css/bookoverlay.css') }}">

<body>
   <div id="mainLayout">
      @include('masterfiles.sidebar')
      @include('masterfiles.header')
      <div class="mainBody">
         <div class="row">
            <div class="col-lg-12">
               <div class="pageTitle">
                  <h2>
                     <div class="TitleIcon">
                        <i class="material-icons">article</i>
                     </div>
                     <span>All Books</span>
                  </h2>
               </div>
            </div>
         </div>


         <div class="row">
            <div class="col-lg-12">
               <div class="card">
                  <div class="card-header">
                     <h6>Books List 
                        @if(session('role') == 'admin' || session('role') == 'Librarian')
                        <i class="material-icons custom-tooltip" data-bs-toggle="tooltip"
                           data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                           data-bs-title="Displays Books synchronized to the books database. Update status and edit books list.">help</i>
                        @endif
                     </h6>

                     {{-- search box with select  --}}
                     @if(session('role') == 'student' || session('role') == 'Staff')
                        <div class="wrapper">
                           <div class="search_box">
                              <div class="search_field">
                                 <select id="selectoption" class="dropdown filterDropdownForSearch">
                                    <option value="book">Book name</option>
                                    <option value="author">Author</option>
                                    <option value="publisher">Publisher</option>
                                    <option value="subject">Subject</option>
                                    <option value="favourite">Favourites</option>
                                 </select>
                              </div>
                              <div class="search_field">
                                 <input type="text" class="input" id="getdata" placeholder="Search" onkeyup ="suggestions({{session('id')}})">
                                 <i class="fas fa-search" onclick = ""></i>
                              </div>
                           </div>
                        </div>
                     @endif

                     {{-- search box till here  --}}
                     @if(session('role') == 'admin' || session('role') == 'Librarian')
                        <div class="btn-box rightItems">
                           <button type="button" class="btn btn-primary" onclick = "getmodel(0)">
                              <i class="material-icons">add</i>
                              Add Book
                           </button>
                        </div>
                     @endif
                  </div>
                  <div class="card-body">
                     <div class="row" id="studentFilterBooks">
                        @if(session('role') == 'admin' || session('role') == 'Librarian')
                        @foreach($bookdata as $data)
                        <div class="col-lg-3 col-md-4 col-6 mb-4">
                           <div class="logoBooks">
                              <div class="card-container">
                                 <div class="form-check form-switch dashboard-form-switch">
                                    <a href="javascript:;" data-toggle="tooltip">
                                       <i class="material-icons pswrd-img">link</i>
                                    </a>
                                    
                                    <input class="form-check-input" type="checkbox" role="switch">
                                 </div>
                                 @if($data->book_img)
                                    <img src="{{$data->book_img}}">
                                 @else
                                    <img src="img/nobook.jpg">
                                 @endif
                                 <p class="bk-auth">
                                    <b>{{$data->book_name}}</b>
                                    {{-- <br>BY<br>
                                    <b>{{$data->book_author}}</b> --}}
                                 </p>

                                 <div class="overlay">
                                    <div class="action-btn btn-pass1">
                                    
                                       <a href="javascript:;" class="iconBox Boxicon2" data-toggle="tooltip" data-bs-original-title="edit book" onclick = "getmodel('{{$data->id}}')">
                                          <i class="material-icons">edit</i>
                                       </a>	
                                       
                                       <a tabindex="0" class="iconBox Boxicon2" role="button" id="bk-popover-{{$data->id}}" data-toggle="popover" data-trigger="focus" title="" data-content="">
                                          <i class="material-icons" onclick ="showdetails('{{$data->id}}')">info</i>
                                       </a>
      
                                       <a tabindex="0" class="iconBox Boxicon2" role="button">
                                          <i class="material-icons" onclick = "deletebook('{{$data->id}}')">delete</i>
                                       </a>

                                    </div>
                                 </div>

                              </div>
                           </div>
                        </div>
                        @endforeach
                        @else
                           @foreach($bookdata as $data)
                           <div class="col-lg-3 col-md-4 col-6 mb-4">
                              <div class="logoBooks">
                                 <div class="card-container">
                                    <div class="icon-container">
                                       <i class="material-icons">
                                          counter_7
                                       </i>
                                       <span class="number" id="icon-number">{{$data->avl_book}}</span>
                                    </div>

                                    @if($data->book_img)
                                       <img src="{{$data->book_img}}">
                                    @else
                                       <img src="img/nobook.jpg">
                                    @endif

                                    <p class="bk-auth">
                                       <b>{{$data->book_name}}</b>
                                    </p>

                                    {{-- on card hover show  buttons--}}
                                    <div class="overlay">
                                       <div class="action-btn btn-pass1">
                                          @if($data->book_count < 2)
                                          <a tabindex="0" class="iconBox Boxicon2" role="button" data-toggle="hover" data-trigger="focus" title="Send request">
                                             <i class="material-icons" onclick = "sendrequest([{{ $data->id }}],{{session('id')}},'{{session('role')}}')">send</i>
                                          </a>
                                          @endif

                                          <a tabindex="0" class="iconBox Boxicon2" role="button" data-toggle="hover" data-trigger="focus" title="Mark favourite book">
                                             <i class="material-icons" onclick ="favbook(this,{{$data->id}},{{session('id')}});">star</i>
                                          </a>

                                          <a tabindex="0" class="iconBox Boxicon2" role="button" id="bk-popover-{{$data->id}}" data-toggle="popover" data-trigger="focus" title="" data-content="">
                                             <i class="material-icons" onclick ="showdetails('{{$data->id}}')">info</i>
                                          </a>

                                          @if($data->book_count < 2)
                                          <a tabindex="0" class="iconBox Boxicon2" role="button" data-toggle="hover" data-trigger="focus" title="Add to cart">
                                             <i class="material-icons" onclick = "addcart('{{$data->id}}',{{session('id')}});">add_shopping_cart</i>
                                          </a>
                                          @endif

                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           @endforeach
                        @endif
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
<div class="modal fade" id="AddNewbook" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="AddNewStoreLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="AddNewStoreLabel">Book Info</h5>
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

<script src="{{ asset('js/book.js') }}"></script>
