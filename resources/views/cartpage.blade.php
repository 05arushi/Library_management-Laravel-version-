@include('masterfiles.headerfiles')
<link rel="stylesheet" href="{{ asset('css/bookoverlay.css') }}">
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
                        <i class="material-icons">shopping_cart</i>
                     </div>
                     <span>Cart</span>
                  </h2>
               </div>
            </div>
      </div>
      @php
         $bookids = [];
      @endphp

    <div class="row">
        <div class="col-lg-12">
           <div class="card">
              <div class="card-header">
                 <h6>Cart Items</h6>
              </div>

                <div class="row">
                    @if (session('success'))
                            <span class="alert alert-success alert-dismissible fade show">
                                    {{ session('success') }}
                            </span>
                    @endif
                </div>

               
                <div class="card-body">
                    <div class="row" id="studentFilterBooks">
                     @if(count($bookdata) > 0)
                        @foreach($bookdata as $data)
                           @php
                              $bookids[] = $data->id;
                           @endphp

                           <div class="col-lg-3 col-md-4 col-6 mb-4">
                              <div class="logoBooks">
                                 <div class="card-container">
                                 <div class="icon-container">
                                    <i class="material-icons">
                                       counter_7
                                    </i>
                                    <span class="number" id="icon-number">{{$data->book_quantity}}</span>
                                 </div>

                                 @if($data->book_img)
                                    <img src="{{$data->book_img}}">
                                 @else
                                    <img src="img/nobook.jpg">
                                 @endif

                                 <p class="bk-auth">
                                    <b>{{$data->book_name}}</b>
                                 </p>

                                 {{-- on card hover show  --}}
                                 <div class="overlay">
                                    <div class="action-btn btn-pass1">
                                    
                                    <a tabindex="0" class="iconBox Boxicon2" role="button">
                                       <i class="material-icons" onclick = "sendrequest( json_encode($bookids) ,{{session('id')}})">shopping_cart_checkout</i>
                                    </a>

                                    <a tabindex="0" class="iconBox Boxicon2" role="button">
                                       <i class="material-icons" onclick ="favbook(this,{{$data->id}},{{session('id')}});">star</i>
                                    </a>

                                    <a tabindex="0" class="iconBox Boxicon2" role="button" id="bk-popover-{{$data->id}}" data-toggle="popover" data-trigger="focus" title="" data-content="">
                                       <i class="material-icons" onclick ="showdetails('{{$data->id}}')">info</i>
                                    </a>

                                    <a tabindex="0" class="iconBox Boxicon2" role="button">
                                       <i class="material-icons" onclick = "deletefromcart('{{$data->id}}',{{session('id')}});">delete</i>
                                    </a>

                                    </div>
                                 </div>
                              </div>
                              </div>
                           </div>
                        @endforeach

                        <div class="card-header">
                           <div class="btn-box rightItems">
                              <button type="button" class="btn btn-primary" onclick = "sendrequest({{ json_encode($bookids) }},{{session('id')}})">
                                 <i class="material-icons">send</i>
                                 Send Issue Request
                              </button>
                           </div>
                        </div>
                        
                     @else

                        <img src="{{ asset('img/emptycart.png') }}" alt="" style="width: 75%; height: 200px; display: block; margin: 0 auto;">
                        <h2 style="text-align: center;">Nothing in Cart</h2>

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

<script src="{{ asset('js/cart.js') }}"></script>
