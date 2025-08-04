<div onclick="removeMenu()" class="sideOverlay"></div>

<header>
    <div class="header-navigation">
        <div class="brandLogo d-lg-none">
            <a href="{{ url('dashboard') }}">
                <img src="{{ asset('img/books.gif') }}" alt="">
            </a>
        </div>

        <div class="menu-navigation">
            <button type="button" class="toggleSwitch" onclick="sidebarSwitch()">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="menu-items">

                {{-- notification dropdown --}}
                <li class="dropdown">

                        {{-- notification for admin/librarian --}}
                        @if(session('role') == 'admin' || session('role') == 'Librarian')

                        <button class="iconBox dropdown-toggle d-none d-md-flex" data-bs-toggle="dropdown" aria-expanded="false"
                            data-bs-auto-close="outside">
                            <i class="material-icons">notifications</i>
                            <span class="noty-counter" id="notificationcount"></span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="Notifications">
                            <li class="title">Notifications</li>

                            <li>
                                    <div id= "notifydata" class="overflow-auto" style="max-height: 200px;"></div>
                            </li>

                            <li class="footer" type = "button" style="display: flex; align-items: center;"  onclick="window.location.href='viewnotify';">
                                See All Notifications
                                <div class="icon-btn" style="margin-left: 8px;">
                                    <i class="material-icons" style="font-size: 20px;">east</i>
                                </div>
                            </li>
                        

                        {{-- notification for student --}}
                        @else

                        <button class="iconBox dropdown-toggle d-none d-md-flex" data-bs-toggle="dropdown" aria-expanded="false"
                            data-bs-auto-close="outside">
                                <i class="material-icons">notifications</i>
                                <span class="noty-counter" id="notificationcount"></span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="Notifications">
                            <li class="title">Notifications</li>

                            <li>
                                <div id= "notifydata" class="overflow-auto" style="max-height: 200px;"></div>
                            </li>

                            <li type="button" class="footer" style="display: flex; align-items: center;"  onclick="window.location.href='viewnotify';">
                                See All Notifications
                                <div class="icon-btn" style="margin-left: 8px;">
                                    <i class="material-icons" style="font-size: 20px;">east</i>
                                </div>
                            </li>

                        @endif

                    </ul>
                </li>

                @if(session('role') == 'student')
                <li class="dropdown">
                    <a href="{{url('/')}}/viewcartpage" class="iconBox" type="button">
                        <i class="material-icons">shopping_cart</i>
                        <span class="noty-counter" id="cartcount"></span>
                    </a>
                </li>
                @endif

                <li class="dropdown profile-dropdown">
                    <button class="profileMenu-box dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"
                        data-bs-auto-close="outside">
                        <div class="profile-menu">
                            @if(session()->has('photo'))
                                <img src="{{ asset(session()->get('photo')) }}" alt="">
                            @else
                                <img src="{{ asset('img/profile.png') }}" alt="">
                            @endif
                        </div>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="ProfileInfo">
                        <li class="title">{{ session('username') }} <span>{{ session('email') }}</span></li>
                        @if(session('role') == 'admin' || session('role') == 'Librarian')
                        <li>
                            <a class="dropdown-item" href="{{url('/')}}/myprofile">
                                <div class="icon-btn green-icon">
                                    <i class="material-icons">person</i>
                                </div>
                                <div class="details">
                                    <h6>My Profile</h6>
                                </div>
                            </a>
                        </li>
                        @else 
                        <li>
                            <a class="dropdown-item" href="{{url('/')}}/studprofile">
                                <div class="icon-btn green-icon">
                                    <i class="material-icons">person</i>
                                </div>
                                <div class="details">
                                    <h6>My Profile</h6>
                                </div>
                            </a>
                        </li>
                        @endif
                        <li>
                            <a class="dropdown-item" href="{{ url('/') }}/logout">
                                <div class="icon-btn red-icon">
                                    <i class="material-icons">power_settings_new</i>
                                </div>
                                <div class="details">
                                    <h6>Sign out</h6>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</header>

<script>

    window.onload = function() {
        fetchbook({{ session('id') }});
        fetchnotify({{ session('id') }},@json(session('role')));
    };

    function fetchbook(studentid){
        $.ajax({
        url: '/showcartcount', 
        type: 'POST', 
        data: {
         studentid : studentid,
         _token: '{{csrf_token()}}'
         },
        success: function(response) {
            console.log(response);
            $('#cartcount').html(response);
        },
        error: function(xhr, status, error) {
            console.log('Error:', error); 
        }
        });
    }

    function fetchnotify(id,role){
        $.ajax({
        url: '/shownotifycount', 
        type: 'POST', 
        data: {
          id : id,
          role : role,
         _token: '{{csrf_token()}}'
         },
        success: function(response) {
            //console.log(response);
            $('#notificationcount').html(response.notifycount);
            $('#notifydata').html(response.notifications);
            
        },
        error: function(xhr, status, error) {
            console.log('Error:', error); 
        }
    });
    }

    function markread(notifyid){
        console.log("notificationid: "+notifyid);
        $.ajax({
        url: '/markread', 
        type: 'POST', 
        data: {
            notifyid : notifyid,
         _token: '{{csrf_token()}}'
         },
        success: function(response) {
            console.log(response);
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        },
        error: function(xhr, status, error) {
            console.log('Error:', error); 
        }
    });
    }
</script>