<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Dashboard</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('admin-end/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-end/assets/vendors/css/vendor.bundle.base.css') }}">
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('admin-end/assets/vendors/jvectormap/jquery-jvectormap.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-end/assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-end/assets/vendors/owl-carousel-2/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-end/assets/vendors/owl-carousel-2/owl.theme.default.min.css') }}">
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('admin-end/assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('admin-end/assets/images/favicon.png') }}" />
</head>
<body>
<div class="container-scroller">

    <!-- Sidebar -->
    <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
            <a class="sidebar-brand brand-logo" href="{{route('index')}}"><img src="{{asset('proj_img\doctor-svgrepo-com.svg')}}" style="width:80px; height:80px; background-color:white; margin-top:30px;  " alt="notfound"></a>
</svg>

            <a class="sidebar-brand brand-logo-mini" href="{{ url('/') }}"><img src="{{ asset('admin-end/assets/images/logo-mini.svg') }}" alt="logo" /></a>
        </div>
        <ul class="nav">
            <li class="nav-item nav-category"><span class="nav-link">Home</span></li>
            <li class="nav-item menu-items">
                <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
                    <span class="menu-icon"><i class="mdi mdi-security"></i></span>
                    <span class="menu-title">Doctor Manage</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse" id="auth">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="{{ route('add_doctor') }}">Add Doctor</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('view_doctor') }}">View Doctors</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('view_appointments') }}">View Appointments</a></li>
                    </ul>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Navbar -->
    <div class="container-fluid page-body-wrapper">
        <nav class="navbar p-0 fixed-top d-flex flex-row">
            <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
                <ul class="navbar-nav navbar-nav-right">
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="#" id="profileDropdown" data-toggle="dropdown">
                            <div class="navbar-profile">
                                <p class="mb-0 d-none d-sm-block navbar-profile-name">{{Auth()->user()->name;}}</p>
                                <i class="mdi mdi-menu-down d-none d-sm-block"></i>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                 onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="mdi mdi-logout text-danger"></i> Log Out
                                </x-dropdown-link>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <div class="main-panel">
            @yield('body')
            @yield('viewtable')
        </div>
    </div>
</div>

<!-- JS -->
<script src="{{ asset('admin-end/assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('admin-end/assets/vendors/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('admin-end/assets/vendors/progressbar.js/progressbar.min.js') }}"></script>
<script src="{{ asset('admin-end/assets/vendors/jvectormap/jquery-jvectormap.min.js') }}"></script>
<script src="{{ asset('admin-end/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
<script src="{{ asset('admin-end/assets/vendors/owl-carousel-2/owl.carousel.min.js') }}"></script>
<script src="{{ asset('admin-end/assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('admin-end/assets/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('admin-end/assets/js/misc.js') }}"></script>
<script src="{{ asset('admin-end/assets/js/settings.js') }}"></script>
<script src="{{ asset('admin-end/assets/js/todolist.js') }}"></script>
<script src="{{ asset('admin-end/assets/js/dashboard.js') }}"></script>
</body>
</html>
