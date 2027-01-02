@extends('admin.master')
@section('classes_body', 'hold-transition sidebar-mini')
@section('body')
    <nav class="navbar navbar-expand-lg navbar-light header-navbar navbar-fixed">
        <div class="container-fluid navbar-wrapper">
            <div class="navbar-header d-flex">
                <div class="navbar-toggle menu-toggle d-xl-none d-block float-left align-items-center justify-content-center" data-toggle="collapse"><i class="ft-menu font-medium-3"></i></div>
            </div>
            <div class="navbar-container">
                <div class="collapse navbar-collapse d-block" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <?php  $user = Auth::guard('admin')->user();
                        ?>
                        <li class="dropdown nav-item mr-1">
                            <a class="nav-link dropdown-toggle user-dropdown d-flex align-items-end" id="dropdownBasic2" href="javascript:;" data-toggle="dropdown" aria-expanded="true">
                                <div class="user d-md-flex d-none mr-2"><span class="text-right">{{@$user->full_name}}</span></div><img class="avatar" src="{{@$user->photo ? asset('public/storage/uploads/users/'.@$user->photo) : asset('images/default.png')}}" alt="avatar" height="35" width="35">
                            </a>
                            <div class="dropdown-menu text-left dropdown-menu-right m-0 pb-0" aria-labelledby="dropdownBasic2" style="padding:0">
                                <a class="dropdown-item" href="{{route('change_pass')}}">
                                    <div class="d-flex align-items-center"><i class="ft-edit mr-2"></i><span>Change Password</span></div>
                                </a>
                                <a class="dropdown-item" href="javascript:;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <div class="d-flex align-items-center"><i class="ft-power mr-2"></i><span>Logout</span></div>
                                </a>
                                <form id="logout-form" action="{{ route('logoutadmin') }}" method="POST" style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                            </div>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <div class="wrapper">
        <div class="app-sidebar menu-fixed menu-native-scroll" data-background-color="black" data-image="" data-scroll-to-active="true">
                <!-- main menu header-->
                <!-- Sidebar Header starts-->
                <div class="sidebar-header">
                    <div class="logo clearfix"><a class="logo-text float-left" href="{{route('user_admin')}}">
                    <!-- <div class="logo-img"><img src="" alt="" /></div> --><span class="text">Star Mitra</span>
                        </a><a class="nav-toggle d-none d-lg-none d-xl-block" id="sidebarToggle" href="javascript:;"><i class="toggle-icon ft-toggle-right" data-toggle="expanded"></i></a><a class="nav-close d-block d-lg-block d-xl-none" id="sidebarClose" href="javascript:;"><i class="ft-x"></i></a></div>
                </div>
                <!-- Sidebar Header Ends-->
                <!-- / main menu header-->
                <!-- main menu content-->
    
                <div class="sidebar-content main-menu-content">
                    <div class="nav-container">
                        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
                            <li class="nav-item {{(@$main_module == 'Users') ? 'active' : ''}}"><a href="{{route('user_admin')}}"><i class="icon-star"></i><span class="menu-title" >Users</span></a></li>
                            <li class="nav-item {{(@$main_module == 'Proposal') ? 'active' : ''}}"><a href="{{route('proposal_admin')}}"><i class="icon-star"></i><span class="menu-title" >Proposal</span></a></li>
                            <li class="nav-item {{(@$main_module == 'ProposalStatus') ? 'active' : ''}}"><a href="{{route('proposal_status_admin')}}"><i class="icon-star"></i><span class="menu-title" >Proposal Status</span></a></li>
                            <li class="nav-item {{(@$main_module == 'Plans') ? 'active' : ''}}"><a href="{{route('admin.plans.index')}}"><i class="icon-star"></i><span class="menu-title" >Plans</span></a></li>
                            <li class="nav-item {{(@$main_module == 'PlanVariants') ? 'active' : ''}}"><a href="{{route('admin.plan_variants.index')}}"><i class="icon-star"></i><span class="menu-title" >Plan Variants</span></a></li>
                            
                            <li class="nav-item {{(@$main_module == 'Marketing') ? 'active' : ''}}"><a href="{{route('marketing_admin')}}"><i class="icon-star"></i><span class="menu-title" >Marketing</span></a></li>
                            <li class="nav-item {{(@$main_module == 'Marketing Videos') ? 'active' : ''}}"><a href="{{route('marketing_videos_admin')}}"><i class="ft-video"></i><span class="menu-title" >Marketing Videos</span></a></li>
                            <li class="nav-item {{(@$main_module == 'SalesTools') ? 'active' : ''}}"><a href="{{route('sales_admin')}}"><i class="icon-star"></i><span class="menu-title" >Sales Tools</span></a></li>
                            <li class="nav-item {{(@$main_module == 'ServicingTools') ? 'active' : ''}}"><a href="{{route('servicing_admin')}}"><i class="icon-star"></i><span class="menu-title" >Servicing Tools</span></a></li>
                            <li class="nav-item {{(@$main_module == 'OtherCalculators') ? 'active' : ''}}"><a href="{{route('other_calculators_admin')}}"><i class="icon-star"></i><span class="menu-title" >Other Calculators</span></a></li>
                            <li class="nav-item {{(@$main_module == 'CalculatorSettings') ? 'active' : ''}}"><a href="{{route('admin.calculator_settings.index')}}"><i class="ft-settings"></i><span class="menu-title" >Calculator Settings</span></a></li>
                            <li class="nav-item {{(@$main_module == 'MediclaimCalculatorCategories') ? 'active' : ''}}"><a href="{{route('admin.mediclaim_calculator.categories.index')}}"><i class="ft-folder"></i><span class="menu-title" >Mediclaim Categories</span></a></li>
                            <li class="nav-item {{(@$main_module == 'MediclaimCalculatorProducts') ? 'active' : ''}}"><a href="{{route('admin.mediclaim_calculator.products.index')}}"><i class="ft-box"></i><span class="menu-title" >Mediclaim Products</span></a></li>
                            <li class="nav-item {{(@$main_module == 'Downloads') ? 'active' : ''}}"><a href="{{route('download_admin')}}"><i class="icon-star"></i><span class="menu-title" >Downloads</span></a></li>
                            
                            <li class="nav-item {{(@$main_module == 'Popups') ? 'active' : ''}}"><a href="{{route('admin.popups.index')}}"><i class="icon-star"></i><span class="menu-title" >Popups</span></a></li>
                            <li class="nav-item {{(@$main_module == 'PushNotifications') ? 'active' : ''}}"><a href="{{route('admin.push_notifications.index')}}"><i class="icon-bell"></i><span class="menu-title" >Push Notifications</span></a></li>
                            <li class="nav-item {{(@$main_module == 'Sliders') ? 'active' : ''}}"><a href="{{route('slider_admin')}}"><i class="icon-star"></i><span class="menu-title" >Top Sliders</span></a></li>
                            <li class="nav-item {{(@$main_module == 'Bottom Sliders') ? 'active' : ''}}"><a href="{{route('bottom_slider_admin')}}"><i class="icon-star"></i><span class="menu-title" >Bottom Sliders</span></a></li>
                            
                            <li class="nav-item {{(@$main_module == 'Help') ? 'active' : ''}}"><a href="{{route('help_admin')}}"><i class="icon-star"></i><span class="menu-title" >Help</span></a></li>
                            <li class="nav-item {{(@$main_module == 'BugsReport') ? 'active' : ''}}"><a href="{{route('bugs_admin')}}"><i class="icon-star"></i><span class="menu-title" >Bugs Report</span></a></li>
                            <li class="nav-item {{(@$main_module == 'AppUsage') ? 'active' : ''}}"><a href="{{route('app_usage_admin')}}"><i class="ft-activity"></i><span class="menu-title" >App Usage</span></a></li>
                            
                        </ul>
                    </div>
                </div>
                <!-- main menu content-->
                <div class="sidebar-background"></div>
                <!-- main menu footer-->
                <!-- include includes/menu-footer-->
                <!-- main menu footer-->
                <!-- / main menu-->
        </div>

        <div class="main-panel">
            <div class="main-content">
                <div class="content-wrapper">
                    <div class="content-overlay"></div>
                     @yield('content_header')  
                     @yield('content')   
                </div>
            </div>
        </div>
        
        <footer class="footer undefined undefined">
                <p class="clearfix text-muted m-0"><span>Copyright &copy; 2023 &nbsp;</span><a href="https://themeforest.net/user/pixinvent/portfolio?ref=pixinvent" id="pixinventLink" target="_blank">Star Mitra</a><span class="d-none d-sm-inline-block">, All rights reserved.</span></p>
        </footer>
    </div>  
 
    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>
    <div class="modal fade" id="delete_popup">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                <h3 class="modal-title"><i class="icon fa fa-warning"></i> Confirmation</h3>
                    <button type="button" class="close closes" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    
                </div>
                <div class="modal-body">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left closes" data-bs-dismiss="modal">No</button>
                    <button type="button" class="btn btn-dark confirm">Yes</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('extra_js')
    <script src="https://cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
   
@stop