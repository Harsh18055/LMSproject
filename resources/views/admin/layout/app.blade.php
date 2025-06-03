<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- Page Title -->
    <title>Edukon</title>

    <!-- Meta Data -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/x-icon.png') }}" type="image/x-icon">

    <!-- Web Fonts -->
    <link href="https://fonts.googleapis.com/css?family=PT+Sans:400,400i,700,700i&display=swap" rel="stylesheet">


    <!-- ======= BEGIN GLOBAL MANDATORY STYLES ======= -->
    <link rel="stylesheet" href="{{ asset('demo/assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('demo/assets/fonts/icofont/icofont.min.css') }}">
    <link rel="stylesheet" href="{{ asset('demo/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.css') }}">
    <!-- ======= END BEGIN GLOBAL MANDATORY STYLES ======= -->

    <!-- ======= BEGIN PAGE LEVEL PLUGINS STYLES ======= -->
    <link rel="stylesheet" href="{{ asset('demo/assets/plugins/apex/apexcharts.css') }}">
    <!-- ======= END BEGIN PAGE LEVEL PLUGINS STYLES ======= -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- ======= MAIN STYLES ======= -->
    <link rel="stylesheet" href="{{ asset('demo/assets/css/style.css') }}">


    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- ======= END MAIN STYLES ======= -->

</head>

<body>

    <!-- Offcanval Overlay -->
    <div class="offcanvas-overlay"></div>
    <!-- Offcanval Overlay -->

    <!-- Wrapper -->
    <div class="wrapper">

        <!-- Header -->
        <header class="header white-bg fixed-top d-flex align-content-center flex-wrap">
            <!-- Logo -->
            <div class="logo">
                <p style="margin-top: 20px;text-align: center;font-size: 20px;color: #6045E2;">SYOTECH</p>

            </div>
            <!-- End Logo -->

            <!-- Main Header -->
            <div class="main-header">
                <div class="container-fluid">
                    <div class="row justify-content-between">
                        <div class="col-3 col-lg-1 col-xl-4">
                            <!-- Header Left -->
                            <div class="main-header-left h-100 d-flex align-items-center">
                                <!-- Main Header User -->
                                <div class="main-header-user">
                                    <a href="#" class="d-flex align-items-center" data-toggle="dropdown">
                                        <div class="menu-icon">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                        </div>

                                        <div class="user-profile d-xl-flex align-items-center d-none">
                                            <!-- User Avatar -->
                                            @php
                                            $admin = \App\Models\EduAdmin::find(session('admin_id'));
                                            @endphp
                                            <div class="user-avatar">
                                                @if(!empty($admin) && !empty($admin->photo))
                                                <img src="{{ asset('storage/' . $admin->photo) }}" alt="Admin Photo">
                                                @else
                                                <img src="{{ asset('demo/assets/img/avatar/user.png') }}" alt="Default Photo">
                                                @endif
                                            </div>
                                            <!-- End User Avatar -->

                                            <!-- User Info -->
                                            <div class="user-info">
                                                <h4 class="user-name">{{ $admin->name }}</h4>
                                                <p class="user-email">{{$admin->email}}</p>
                                            </div>
                                            <!-- End User Info -->
                                        </div>
                                    </a>
                                    <div class="dropdown-menu">
                                        <a href="{{route('admin.addadmin.profile')}}">My Profile</a>
                                        <a href="#">task</a>
                                        <a href="#">Settings</a>
                                        <a href="{{ route('admin.logout') }}">Log Out</a>

                                    </div>
                                </div>
                                <!-- End Main Header User -->

                                <!-- Main Header Menu -->
                                <div class="main-header-menu d-block d-lg-none">
                                    <div class="header-toogle-menu">
                                        <!-- <i class="icofont-navigation-menu"></i> -->
                                        <img src="{{ asset('demo/assets/img/menu.png') }}" alt="">
                                    </div>
                                </div>
                                <!-- End Main Header Menu -->
                            </div>
                            <!-- End Header Left -->
                        </div>
                        <div class="col-9 col-lg-11 col-xl-8">
                            <!-- Header Right -->
                            <div class="main-header-right d-flex justify-content-end">
                                <ul class="nav">


                                    <li class="d-none d-lg-flex">
                                        <!-- Main Header Time -->
                                        <div class="main-header-date-time text-right">
                                            <h3 class="time">
                                                <span id="hours">21</span>
                                                <span id="point">:</span>
                                                <span id="min">06</span>
                                            </h3>
                                            <span class="date"><span id="date">Tue, 12 October 2019</span></span>
                                        </div>
                                        <!-- End Main Header Time -->
                                    </li>
                                </ul>
                            </div>
                            <!-- End Header Right -->
                        </div>

                    </div>
                </div>
            </div>
            <!-- End Main Header -->
        </header>

        <!-- Main Wrapper -->
        <div class="main-wrapper">
            <!-- Sidebar -->
            <nav class="sidebar" data-trigger="scrollbar">
                <!-- Sidebar Header -->
                <div class="sidebar-header d-none d-lg-block">
                    <!-- Sidebar Toggle Pin Button -->
                    <div class="sidebar-toogle-pin">
                        <i class="icofont-tack-pin"></i>
                    </div>
                    <!-- End Sidebar Toggle Pin Button -->
                </div>
                <!-- End Sidebar Header -->

                <!-- Sidebar Body -->
                <div class="sidebar-body">
                    <!-- Nav -->
                    <ul class="nav">
                        <li class="nav-category">Main</li>
                        <li class="">
                            <a href="{{route('dashboard')}}">
                                <i class="icofont-pie-chart"></i>
                                <span class="link-title">Dashboard</span>
                            </a>

                        </li>


                        <li>
                            <a href="#">
                                <i class="icofont-shopping-cart"></i>
                                <span class="link-title">Lead</span>
                            </a>

                            <!-- Sub Menu -->
                            <ul class="nav sub-menu">
                                <li><a href="{{route('leads.view')}}"> All Lead</a></li>
                                <li><a href="{{route('leads.lead')}}"> Lead</a></li>
                                <li><a href="{{route('leads.confirm')}}"> Confrim Lead</a></li>
                                <li><a href="{{route('leads.complete')}}">Complete Lead</a></li>
                                <li><a href="{{route('leads.reject')}}"> Reject Lead</a></li>
                            </ul>
                            <!-- End Sub Menu -->
                        </li>

                        <li>
                            <a href="#">
                                <i class="icofont-shopping-cart"></i>
                                <span class="link-title">All Role</span>
                            </a>

                            <!-- Sub Menu -->
                            <ul class="nav sub-menu">
                                <li><a href="{{route('admin.role.view')}}"> Role</a></li>
                                <li><a href="{{route('admin.addadmin.view')}}"> Admin</a></li>
                                <li><a href="{{route('admin.user')}}"> User</a></li>

                            </ul>
                            <!-- End Sub Menu -->
                        </li>

                        <li>
                            <a href="#">
                                <i class="icofont-shopping-cart"></i>
                                <span class="link-title">All Page Section</span>
                            </a>

                            <!-- Sub Menu -->
                            <ul class="nav sub-menu">
                                <li><a href="{{route('slider.index')}}"> Slider</a></li>
                                <li><a href="{{route('form.index')}}"> Page Section</a></li>
                                <li><a href="{{route('admin.page-builder')}}"> Page Builder</a></li>

                            </ul>
                            <!-- End Sub Menu -->
                        </li>



                        <li>
                            <a href="{{route('categories.view')}}">
                                <i class="icofont-layout"></i>
                                <span class="link-title">Category</span>
                            </a>
                        </li>


                        <li>
                            <a href="#">
                                <i class="icofont-shopping-cart"></i>
                                <span class="link-title">Product</span>
                            </a>

                            <!-- Sub Menu -->
                            <ul class="nav sub-menu">
                                <li><a href="{{route('products.view')}}"> All Product</a></li>
                                <li><a href="{{route('products.manage')}}"> Manage Product</a></li>


                            </ul>
                            <!-- End Sub Menu -->
                        </li>



                        <li>
                            <a href="#">
                                <i class="icofont-shopping-cart"></i>
                                <span class="link-title">Bil</span>
                            </a>

                            <!-- Sub Menu -->
                            <ul class="nav sub-menu">
                                <li><a href="{{route('bil.view')}}"> Add Bil</a></li>
                                <li><a href="{{route('bilproof.view')}}"> Show bil</a></li>


                            </ul>
                            <!-- End Sub Menu -->
                        </li>



                        <li>
                            <a href="{{route('admin.maintenance')}}">
                                <i class="icofont-layout"></i>
                                <span class="link-title">Maintenance</span>
                            </a>
                        </li>
                        <!-- End Nav -->
                </div>
                <!-- End Sidebar Body -->
            </nav>
            <!-- End Sidebar -->
        </div>
        <!-- End Header -->
        @yield('content')
        <!-- Footer -->
        <footer class="footer">
            Dashmin © 2020 created by <a href="https://www.themelooks.com/"> ThemeLooks</a>
        </footer>
        <!-- End Footer -->
    </div>
    <!-- End wrapper -->

    <!-- ======= BEGIN GLOBAL MANDATORY SCRIPTS ======= -->
    <script src="{{ asset('demo/assets/js/jquery.min.js') }}"></script>

    <!-- Bootstrap Bundle -->
    <script src="{{ asset('demo/assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Perfect Scrollbar -->
    <script src="{{ asset('demo/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>

    <!-- Custom Script -->
    <script src="{{ asset('demo/assets/js/script.js') }}"></script>

    <!-- ======= BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS ======= -->
    <script src="{{ asset('demo/assets/plugins/apex/apexcharts.min.js') }}"></script>
    <script src="{{ asset('demo/assets/plugins/apex/custom-apexcharts.js') }}"></script>




    <!-- ======= End BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS ======= -->
</body>

</html>