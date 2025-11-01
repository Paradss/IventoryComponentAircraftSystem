<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <a href="index.html" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm-dark.png" alt="logo-sm-dark" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-dark.png" alt="logo-dark" height="20">
                    </span>
                </a>

                <a href="index.html" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="assets/images/logo-aerozeta.png" alt="logo-sm-light" height="30">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-aerozeta.png" alt="logo-light" height="30">
                    </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-24 d-lg-none header-item" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <i class="ri-menu-2-line align-middle"></i>
            </button>

            <!-- App Search-->
            {{-- <form class="app-search d-none d-lg-block">
                <div class="position-relative">
                    <input type="text" class="form-control" placeholder="Search...">
                    <span class="ri-search-line"></span>
                </div>
            </form> --}}

        </div>

        <div class="d-flex mt-3">

            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                    <i class="ri-settings-2-line"></i>
                </button>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn header-item noti-icon">
                    <i class="ri-login-box-line"></i>
                </button>
            </form>

        </div>
    </div>
</header>

{{-- navbar start --}}
<div class="topnav">
    <div class="container-fluid">
        <nav class="navbar navbar-light navbar-expand-lg topnav-menu">

            {{-- <p>{{ session('role') }}</p> --}}

            @if (session('role') == 'admin' || session('role') == 'supervisor ')
                <div class="collapse navbar-collapse" id="topnav-menu-content">
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard">
                                <i class="ri-dashboard-line me-2"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/component">
                                <i class="ri-cpu-line me-2"></i> Component
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/aircraft-type">
                                <i class="mdi mdi-airplane"></i> Aircraft Type
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/aircraft-regis">
                                <i class="mdi mdi-home-import-outline"></i> Aircraft Registration
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/account">
                                <i class="ri-user-line"></i> User Account
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/trash">
                                <i class="ri-delete-bin-line"></i>Trash
                            </a>
                        </li>

                    </ul>
                </div>
                @elseif (session('role') == 'officer')
                <div class="collapse navbar-collapse" id="topnav-menu-content">
                    <ul class="navbar-nav">

                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard">
                                <i class="ri-dashboard-line me-2"></i> Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/component">
                                <i class="ri-cpu-line me-2"></i> Component
                            </a>
                        </li>

                    </ul>
                </div>

            @endif
        </nav>
    </div>
</div>
