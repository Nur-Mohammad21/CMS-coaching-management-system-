<div class="navbar-custom bg-dark navbar-dark" style="border-bottom: 4px solid var(--bs-secondary)">
    <ul class="list-unstyled topbar-menu float-end mb-0">

        <li class="dropdown notification-list d-none d-sm-inline-block">
            <a class="nav-link dropdown-toggle arrow-none text-white" href="{{ route('admin.dashboard') }}">
                <i class="dripicons-home noti-icon"></i>
            </a>
        </li>

        <li class="dropdown notification-list d-none d-sm-inline-block">
            <a class="nav-link dropdown-toggle arrow-none text-white" href="{{ route('frontend.home') }}" target="_blank">
                <i class="dripicons-web noti-icon"></i>
            </a>
        </li>



        <li class="dropdown notification-list nav-item">
            <a class="nav-link dropdown-toggle nav-user arrow-none me-0" data-bs-toggle="dropdown" href="#"
               role="button" aria-haspopup="false" aria-expanded="false">
                <span class="account-user-avatar">
                    <img src="{{ Auth::user()->image ? asset(Auth::user()->image) : asset('frontend/images/Ensiner_Admin_logo.png') }}" 
                    class="rounded-circle" style="border: 1px solid gray;">
                </span>
                <span>
                    <span class="account-user-name">{{Auth::user()->name}}</span>
                    <span class="account-position text-uppercase">{{Auth::user()->type}}</span>
                </span>
            </a>



            <ul class="dropdown-menu" aria-labelledby="navbarDropdown" style="width: 30% !important;">
                <li><a class="dropdown-item" href="#">Welcome</a></li><br>

                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"> <i class="mdi mdi-account-edit me-1"></i><span>Dashboard</span></a></li><br>

                <li><a class="dropdown-item" href="{{ route('admin.setting.profile') }}">  <i class="mdi mdi-account-circle me-1"></i> <span>My Account</span></a></li><br>
              
                <li><a class="dropdown-item" href="javascript:void(0);" onclick="event.preventDefault();document.getElementById('logoutFormAdmin').submit();"> <i class="mdi mdi-logout me-1"></i>
                    <span>Logout</span></a></li><br>
              </ul>

              <form action="{{route('logout')}}" method="post" id="logoutFormAdmin">@csrf</form>

            <!-- As a link -->

        </li>
        
    </ul>
    <a href="{{ route('admin.dashboard') }}">
        <img style="width: 120px;height: 100%;margin-top: 5px;" src="{{ asset('frontend/images/ensiner_logo.png') }}" alt="">
    </a>
</div>


