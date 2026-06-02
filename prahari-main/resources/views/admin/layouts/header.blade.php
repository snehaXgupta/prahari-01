<!-- app-header -->
<header class="app-header sticky" id="header">

    <!-- Start::main-header-container -->
    <div class="main-header-container container-fluid">

        <!-- Start::header-content-left -->
        <div class="header-content-left">

            <!-- (Placeholder logo removed) -->

            <!-- Start::Branding -->
            <div class="header-element">
                <a href="{{ route('dashboard') }}" class="text-decoration-none">
                    <div class="d-flex align-items-center px-3" style="min-width: 240px;">
                        <h5 class="fw-bold m-0 text-uppercase text-primary" style="letter-spacing: 0.5px;">
                            <i class="bi bi-shield-check me-2 fs-4"></i>{{ auth()->check() && auth()->user()->role === 'user' ? 'PRAHARI USER' : 'PRAHARI ADMIN' }}
                        </h5>
                    </div>
                </a>
            </div>
            <!-- End::Branding -->

            <!-- Start::header-element -->
            <div class="header-element mx-lg-0 mx-2">
                <a aria-label="Hide Sidebar" class="sidemenu-toggle header-link" data-bs-toggle="sidebar"
                    href="javascript:void(0);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon menu-btn" width="24"
                        height="24" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.5" d="M4 5h12M4 12h16M4 19h8" color="currentColor" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon menu-btn-close" width="24"
                        height="24" viewBox="0 0 24 24">
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.5" d="m18 6l-6 6m0 0l-6 6m6-6l6 6m-6-6L6 6" color="currentColor" />
                    </svg>
                </a>
            </div>
            <!-- End::header-element -->




        </div>
        <!-- End::header-content-left -->

        <!-- Start::header-content-right -->
        <ul class="header-content-right">

            <!-- Start::header-element -->
            <li class="header-element d-md-none d-block">
                <a href="javascript:void(0);" class="header-link" data-bs-toggle="modal"
                    data-bs-target="#header-responsive-search">
                    <!-- Start::header-link-icon -->
                    <i class="bi bi-search header-link-icon"></i>
                    <!-- End::header-link-icon -->
                </a>
            </li>
            <!-- End::header-element -->



            <!-- Start::header-element -->
            {{-- <li class="header-element notifications-dropdown d-xl-block d-none dropdown">
                <!-- Start::header-link|dropdown-toggle -->
                <a href="javascript:void(0);" class="header-link dropdown-toggle" data-bs-toggle="dropdown"
                    data-bs-auto-close="outside" id="messageDropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" class="header-link-icon" width="1em" height="1em"
                        viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.5" color="currentColor">
                            <path
                                d="M2.53 14.77c-.213 1.394.738 2.361 1.902 2.843c4.463 1.85 10.673 1.85 15.136 0c1.164-.482 2.115-1.45 1.902-2.843c-.13-.857-.777-1.57-1.256-2.267c-.627-.924-.689-1.931-.69-3.003C19.525 5.358 16.157 2 12 2S4.475 5.358 4.475 9.5c0 1.072-.062 2.08-.69 3.003c-.478.697-1.124 1.41-1.255 2.267" />
                            <path d="M8 19c.458 1.725 2.076 3 4 3c1.925 0 3.541-1.275 4-3" />
                        </g>
                    </svg>
                    <span class="header-icon-pulse bg-pink rounded pulse pulse-pink"></span>
                </a>
                <!-- End::header-link|dropdown-toggle -->
                <!-- Start::main-header-dropdown -->
                <div class="main-header-dropdown dropdown-menu dropdown-menu-end" data-popper-placement="none">
                    <div class="p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <p class="mb-0 fs-16">Notifications</p>
                            <span class="badge bg-secondary-transparent" id="notifiation-data">3 Unread</span>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <ul class="list-unstyled mb-0" id="header-notification-scroll">
                        <li class="dropdown-item">
                            <div class="d-flex align-items-center gap-3">
                                <span class="avatar avatar-md flex-shrink-0 bg-primary-transparent">
                                    <i class="ri-user-add-line fs-18 lh-1 align-middle text-primary"></i>
                                </span>
                                <div class="flex-grow-1 d-flex align-items-center justify-content-between">
                                    <div class="fs-13">
                                        <div class="text-muted">
                                            <a href="javascript:void(0);" class="fw-medium">Rahul Verma</a>
                                            registered as a new <span class="fw-medium text-default">Prahari</span>.
                                        </div>
                                        <div class="text-muted fw-normal fs-12">2 mins ago</div>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="min-w-fit-content text-muted dropdown-item-close1"><i class="ri-close-line fs-16"></i></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="dropdown-item">
                            <div class="d-flex align-items-center gap-3">
                                <span class="avatar avatar-md flex-shrink-0 bg-danger-transparent">
                                    <i class="ri-alert-line fs-18 lh-1 align-middle text-danger"></i>
                                </span>
                                <div class="flex-grow-1 d-flex align-items-center justify-content-between">
                                    <div class="fs-13">
                                        <div class="text-muted">
                                            New <a href="javascript:void(0);" class="fw-medium text-default">Traffic Violation Case</a> reported in Sector 4.
                                        </div>
                                        <div class="text-muted fw-normal fs-12">15 mins ago</div>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="min-w-fit-content text-muted dropdown-item-close1"><i class="ri-close-line fs-16"></i></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="dropdown-item">
                            <div class="d-flex align-items-center gap-3">
                                <span class="avatar avatar-md flex-shrink-0 bg-warning-transparent">
                                    <i class="ri-bank-card-line fs-18 lh-1 align-middle text-warning"></i>
                                </span>
                                <div class="flex-grow-1 d-flex align-items-center justify-content-between">
                                    <div class="fs-13">
                                        <div class="text-muted">
                                            <a href="javascript:void(0);" class="fw-medium">Amit Patel</a>
                                            requested a <span class="fw-medium text-default">withdrawal</span> of ₹1,500.
                                        </div>
                                        <div class="text-muted fw-normal fs-12">1 hour ago</div>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="min-w-fit-content text-muted dropdown-item-close1"><i class="ri-close-line fs-16"></i></a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <div class="p-3 empty-header-item1 border-top">
                        <div class="d-grid">
                            <a href="javascript:void(0);" class="btn btn-primary btn-wave">View All</a>
                        </div>
                    </div>
                    <div class="p-5 empty-item1 d-none">
                        <div class="text-center">
                            <span class="avatar avatar-xl avatar-rounded bg-secondary-transparent">
                                <i class="ri-notification-off-line fs-2"></i>
                            </span>
                            <h6 class="fw-medium mt-3">No New Notifications</h6>
                        </div>
                    </div>
                </div>
                <!-- End::main-header-dropdown -->
            </li>
            <!-- End::header-element --> --}}



            <!-- Start::header-element -->
            <li class="header-element dropdown">
                <!-- Start::header-link|dropdown-toggle -->
                <a href="javascript:void(0);" class="header-link dropdown-toggle" id="mainHeaderProfile"
                    data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                    <div class="d-flex align-items-center">
                        <div class="me-2">
                            @if(auth()->check() && auth()->user()->profile_image)
                                <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="img" class="avatar avatar-sm avatar-rounded">
                            @else
                                <img src="{{ asset('assets/images/faces/10.jpg') }}" alt="img" class="avatar avatar-sm avatar-rounded">
                            @endif
                        </div>
                        <div class="d-none d-md-block text-start">
                            <span class="fw-semibold fs-13" style="color: #475569;">{{ auth()->user()->name ?? 'Admin' }}</span>
                        </div>
                    </div>
                </a>
                <!-- End::header-link|dropdown-toggle -->
                <ul class="main-header-dropdown dropdown-menu pt-0 overflow-hidden header-profile-dropdown dropdown-menu-end"
                    aria-labelledby="mainHeaderProfile">
                    <li class="p-3 border-bottom">
                        <div class="d-flex align-items-center justify-content-center text-center">
                            <div>
                                <p class="mb-0 fw-semibold lh-1">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <span class="fs-11 text-muted">{{ auth()->user()->email ?? '' }}</span>
                            </div>
                        </div>
                    </li>
                    <li><a class="dropdown-item d-flex align-items-center" href="{{ route('settings.index') }}"><i
                                class="ri-user-settings-line fs-15 me-2 text-gray fw-normal"></i>Account
                            Settings</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center w-100"><i
                                    class="ri-logout-circle-line fs-15 me-2 text-gray fw-normal"></i>Sign Out</button>
                        </form>
                    </li>
                </ul>
            </li>
            <!-- End::header-element -->

        </ul>
        <!-- End::header-content-right -->

    </div>
    <!-- End::main-header-container -->

</header>
<!-- /app-header -->

