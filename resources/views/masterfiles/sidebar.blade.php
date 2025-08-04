<div class="sidebar">
    <div class="sidebar-header">
        @php
            $urlFile = Route::current()->getActionName();
            $fileName = explode('@', $urlFile)[1];
           
        @endphp
        <a href="" class="sidebar-brandLogo">
            <img src="{{ asset('img/books.gif') }}" alt="Logo">
        </a>
    </div>

    
    <ul class="sidebar-menus" id="sidebarMenu">
        <li class="accordion-item {{ $fileName == 'home' ? 'active' : '' }}">
            <a href="{{ url('home') }}">
                <i class="material-icons">grid_view</i>
                <span>Dashboard</span>
            </a>
        </li>

        @if(session('role') == 'admin' || session('role') == 'Librarian')

            <li class="accordion-item {{ in_array($fileName, ['addcategory','addbook','allotedbook','bookrequest','addcategory']) ? 'active' : '' }}">
                <a href="#menu0" data-bs-toggle="collapse" data-bs-target="#menu0" aria-expanded="false" aria-controls="menu0" class="collapse-menu">
                    <i class="material-icons">local_library</i>
                    <span>Library Resources</span>
                </a>

                <div id="menu0" class="accordion-collapse collapse {{ in_array($fileName, ['allotedbook','addcategory','addbook','addsubject','bookrequest']) ? 'show' : '' }}" data-bs-parent="#sidebarMenu">

                    <a href="{{ url('') }}/allotedbook" class="submenu {{ $fileName == 'allotedbook' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Allotted books</span>
                    </a>

                    <a href="{{ url('') }}/requestbook" class="submenu {{ $fileName == 'bookrequest' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Approval Request</span>
                    </a>

                    <a href="{{ url('/') }}/addbook" class="submenu {{ $fileName == 'addbook' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Books</span>
                    </a>


                    <a href="{{ url('/') }}/addcategory" class="submenu {{ $fileName == 'addcategory' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Category</span>
                    </a>

                    <a href="{{ url('/') }}/addsubject" class="submenu {{ $fileName == 'addsubject' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Subjects</span>
                    </a>

                </div>
            </li>

            <li class="accordion-item {{ in_array($fileName, ['addcourse', 'addsem']) ? 'active' : '' }}">
                <a href="#menu1" data-bs-toggle="collapse" data-bs-target="#menu1" aria-expanded="false" aria-controls="menu1" class="collapse-menu">
                    <i class="material-icons">school</i>
                    <span>Academic Details</span>
                </a>

                <div id="menu1" class="accordion-collapse collapse {{ in_array($fileName, ['addcourse', 'addsem']) ? 'show' : '' }}" data-bs-parent="#sidebarMenu">

                    <a href="{{ url('') }}/addcourse" class="submenu {{ $fileName == 'addcourse' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Course</span>
                    </a>

                    <a href="{{ url('') }}/addsem" class="submenu {{ $fileName == 'addsem' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Semester</span>
                    </a>
                </div>
            </li>

            <li class="accordion-item {{ in_array($fileName, ['addstudent','addstaff']) ? 'active' : '' }}">
                <a href="#menu2" data-bs-toggle="collapse" data-bs-target="#menu2" aria-expanded="false" aria-controls="menu2" class="collapse-menu">
                    <i class="material-icons">manage_accounts</i>
                    <span>Manage Users</span>
                </a>

                <div id="menu2" class="accordion-collapse collapse" data-bs-parent="#sidebarMenu">
                    <a href="{{ url('') }}/addstudent" class="submenu {{ $fileName == 'addstudent' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Student</span>
                    </a>
                    
                    {{-- this appear for adim only and not for staff/librarian--}}
                    @if(session('role') == 'admin')
                    <a href="{{ url('') }}/addstaff" class="submenu {{ $fileName == 'addstaff' ? 'active-submenu' : '' }}">
                        <i class="material-icons">fiber_manual_record</i>
                        <span>Staff</span>
                    </a>
                    @endif
                    
                </div>
            </li>
    
        </ul>

        {{-- sidebar for student --}}
    @else

    <li class="accordion-item  {{ in_array($fileName, ['addbook','favbooks','issueedbook']) ? 'active' : '' }}">
        <a href="#menu4" data-bs-toggle="collapse" data-bs-target="#menu4" aria-expanded="false" aria-controls="menu4" class="collapse-menu">
            <i class="material-icons">library_books</i>
            <span>Books</span>
        </a>

        <div id="menu4" class="accordion-collapse collapse" data-bs-parent="#sidebarMenu">
            <a href="{{ url('/') }}/addbook" class="submenu {{ $fileName == 'addbook' ? 'active-submenu' : '' }}">
                <i class="material-icons">fiber_manual_record</i>
                <span>Search Book</span>
            </a>

            <a href="{{ url('/') }}/favouritebooks" class="submenu {{ $fileName == 'favbooks' ? 'active-submenu' : '' }}">
                <i class="material-icons">fiber_manual_record</i>
                <span>Favourite Book</span>
            </a>

            <a href="{{ url('/') }}/issuedbook" class="submenu {{ $fileName == 'issueedbook' ? 'active-submenu' : '' }}">
                <i class="material-icons">fiber_manual_record</i>
                <span>Issued Books History</span>
            </a>
        </div>
    </li>

    <li class="accordion-item  {{ in_array($fileName, ['bookrequest']) ? 'active' : '' }}">
        <a href="#menu5" data-bs-toggle="collapse" data-bs-target="#menu5" aria-expanded="false" aria-controls="menu5" class="collapse-menu">
            <i class="material-icons">send</i>
            <span>Requests</span>
        </a>

        <div id="menu5" class="accordion-collapse collapse" data-bs-parent="#sidebarMenu">
            <a href="{{ url('') }}/requestbook" class="submenu {{ $fileName == 'bookrequest' ? 'active-submenu' : '' }}">
                <i class="material-icons">fiber_manual_record</i>
                <span>View requests</span>
            </a>

        </div>
    </li>

    @endif
</div>
