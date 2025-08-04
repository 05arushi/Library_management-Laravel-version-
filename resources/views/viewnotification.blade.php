
<link rel="stylesheet" href="{{ asset('css/notification.css') }}">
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
                            <i class="material-icons">notifications_active</i>
                         </div>
                         <span>Notifications</span>
                      </h2>
                   </div>
                </div>
          </div>
    
        <div  class="row">
            <div class="col-lg-12">
               <div class="card">
                  <div class="card-header">
                     <h6>All Notifications</h6>
                  </div>
    
                    <div class="row">
                        @if (session('success'))
                                <span class="alert alert-success alert-dismissible fade show">
                                        {{ session('success') }}
                                </span>
                        @endif
                    </div>
    
                   
                    <div class="card-body">
                        <div class="row">
                         <ul>
                            @foreach($notifys as $notif)
                                <li class = "backcolor" onclick="markread({{$notif->id}});">
                                    @if($notif->is_read == 0)
                                        <i class="material-icons" style="color:  #199a86;">notifications</i>
                                    @else
                                        <i class="material-icons" style="color:  #199a86;">notifications_none</i>
                                    @endif
                                    <div class="details">
                                        <h6>{{$notif->notify_header}}</h6>
                                        <p>{{$notif->notify_body}}&#128233;</p>
                                    </div>
                                    <div type="button" class="iconBox" style="margin-left: auto;" onclick="deletenotif({{ $notif->id }})">
                                        <i class="material-icons">delete</i>
                                    </div>                                
                                </li>
                            @endforeach
                         </ul>
                        </div>
                    </div>
    
               </div>
            </div>
         </div>
        </div>
    </div>
    @include('masterfiles.footerfiles')
</body>

<script src="{{ asset('js/notification.js') }}"></script>
