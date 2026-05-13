<header class="topbar">
    <nav class="navbar top-navbar navbar-expand-md " style="background-color: #1C242E;">
        <!-- ============================================================== -->
        <!-- Logo -->
        <!-- ============================================================== -->
        <div class="navbar-header">
            <a class="navbar-brand" style="color:#fff;" href="/super">
                <b>
                    Company Dashboard
                </b>
            </a>
        </div>

        <div class="navbar-collapse">

            <ul class="navbar-nav mr-auto">
                <!-- This is  -->
                <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up waves-effect waves-dark" href="/admin"><i class="ti-home"></i></a> </li>
                <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up waves-effect waves-dark" href="/admin/employees"><i class="ti-user"></i></a> </li>
            </ul>

            <ul class="navbar-nav my-lg-0">

                <li class="nav-item dropdown">
                    <a style="color:#fff;" class="nav-link dropdown-toggle waves-effect waves-dark" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user"></i> &nbsp; {{ auth()->user()->email }}</a>
                    <div class="dropdown-menu dropdown-menu-right animated flipInY">
                        <ul class="dropdown-user">
                            <li><a href="/logout"><i class="fa fa-power-off"></i> Logout</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</header>

<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">


            <ul id="sidebarnav">
                <li>
                    <a class="waves-effect waves-dark" href="/admin" aria-expanded="false"><i class="mdi mdi-gauge"></i><span class="hide-menu">Company Mgt</span></a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="/admin/employees" aria-expanded="false"><i class="mdi mdi-gauge"></i><span class="hide-menu">Employees Mgt</span></a>
                </li>
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>