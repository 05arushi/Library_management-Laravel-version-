@include('masterfiles.headerfiles')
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
                        <i class="material-icons">star</i>
                     </div>
                     <span>Favourite Books</span>
                  </h2>
               </div>
            </div>
      </div>

    <div class="row">
        <div class="col-lg-12">
           <div class="card">
              <div class="card-header">
                 <h6>Favourite Items</h6>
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

                        @if($bookdata)

                            @foreach($bookdata as $data)
                            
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
                                            <i class="material-icons" onclick = "sendrequest([{{ $data->id }}] ,{{session('id')}})">send</i>
                                        </a>

                                        <a tabindex="0" class="iconBox Boxicon2" role="button" id="bk-popover-{{$data->id}}" data-toggle="popover" data-trigger="focus" title="" data-content="">
                                            <i class="material-icons" onclick ="showdetails('{{$data->id}}')">info</i>
                                        </a>

                                        <a tabindex="0" class="iconBox Boxicon2" role="button">
                                            <i class="material-icons" onclick ="deletefavbook({{$data->id}},{{session('id')}});">delete</i>
                                        </a>

                                        <a tabindex="0" class="iconBox Boxicon2" role="button" data-toggle="hover" data-trigger="focus" title="Add to cart">
                                            <i class="material-icons" onclick = "addcart('{{$data->id}}',{{session('id')}});">add_shopping_cart</i>
                                        </a>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                            @endforeach
                        @else

                            <img src="{{ asset('img/unfav.png') }}" alt="" style="width: 50%; height: 300px; display: block; margin: 0 auto;">
                            <h2 style="text-align: center;">Nothing in Favourites</h2>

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

<script src="{{ asset('js/favbook.js') }}"></script>
