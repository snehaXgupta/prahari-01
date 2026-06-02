<!-- Start::app-sidebar -->
<aside class="app-sidebar sticky" id="sidebar">

    <!-- Main Sidebar -->
    <div class="main-sidebar" id="sidebar-scroll">

        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open">

            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24"
                    viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>

            <ul class="main-menu">

                <!-- Dashboard -->
                <li class="slide">
                    <a href="{{ route('dashboard') }}" class="side-menu__item">

                        <i class="bi bi-house me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Dashboard
                        </span>

                    </a>
                </li>

                <!-- Prahari Management -->
                @if(($gs['sidebar_prahari'] ?? '1') == '1')
                <li class="slide">
                    <a href="{{ route('praharis') }}" class="side-menu__item">

                        <i class="bi bi-person me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Prahari 
                        </span>

                    </a>
                </li>
                @endif


                <!-- Cases -->
                @if(($gs['sidebar_cases'] ?? '1') == '1')
                <li class="slide">
                    <a href="{{ route('cases') }}" class="side-menu__item">

                        <i class="bi bi-file-earmark-text me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Cases 
                        </span>

                    </a>
                </li>
                @endif

                <!-- Challans -->
                @if(($gs['sidebar_challans'] ?? '1') == '1')
                <li class="slide">
                    <a href="{{ route('challans') }}" class="side-menu__item">

                        <i class="bi bi-card-checklist me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Challans 
                        </span>

                    </a>
                </li>
                @endif

                <!-- Payments -->
                @if(($gs['sidebar_payments'] ?? '1') == '1')
                <li class="slide">
                    <a href="{{ route('payments') }}" class="side-menu__item">

                        <i class="bi bi-wallet2 me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Payments
                        </span>

                    </a>
                </li>
                @endif

                <!-- Reports -->
                @if(($gs['sidebar_reports'] ?? '1') == '1')
                <li class="slide">
                    <a href="{{ route('reports.index') }}" class="side-menu__item">

                        <i class="bi bi-bar-chart me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Reports & Analytics
                        </span>

                    </a>
                </li>
                @endif

                <!-- Admin Management -->
                @if(($gs['sidebar_admins'] ?? '1') == '1')
                <li class="slide">
                    <a href="{{ route('admins.index') }}" class="side-menu__item">

                        <i class="bi bi-person-badge me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Admin 
                        </span>

                    </a>
                </li>
                @endif

                <!-- Settings -->
                <li class="slide">
                    <a href="{{ route('settings.index') }}" class="side-menu__item">

                        <i class="bi bi-gear me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Settings
                        </span>

                    </a>
                </li>

                <!-- Logout -->
                <li class="slide">

                    <a href="{{ route('logout') }}"
                        class="side-menu__item"
                        onclick="event.preventDefault();
                        document.getElementById('logout-form').submit();">

                        <i class="bi bi-box-arrow-right me-2 fs-5"></i>

                        <span class="side-menu__label">
                            Logout
                        </span>

                    </a>

                    <form id="logout-form"
                        action="{{ route('logout') }}"
                        method="POST"
                        class="d-none">

                        @csrf

                    </form>

                </li>

            </ul>

            <div class="slide-right" id="slide-right">

                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="#7b8191"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24">

                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z"></path>

                </svg>

            </div>

        </nav>
        <!-- End::nav -->

    </div>
    <!-- End::main-sidebar -->

</aside>
<!-- End::app-sidebar -->