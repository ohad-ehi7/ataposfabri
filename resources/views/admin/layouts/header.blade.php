<header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
        {{-- <a href="index.html" class="logo d-flex align-items-center"> --}}
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center">
            {{-- <img src="{{ asset('assets/img/ataposLogo.png') }}" width="60px" height="50px" --}}
            {{-- style="margin-right: 50px;"> --}}
            {{-- <span class="d-none d-lg-block">AtaPOS</span> --}}
            <span class="d-none d-lg-block fw-bold fs-1">
                ATAPOS
            </span>

        </a>
        <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
    <!-- End Logo -->



    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">
            <li class="nav-item d-block d-lg-none">
                <a class="nav-link nav-icon search-bar-toggle " href="#">
                    <i class="bi bi-search"></i>
                </a>
            </li>

            <!-- End Search Icon-->

            <!-- date -->
            <li class="nav-item">
                {{-- <span id="curDateTime" class="nav-link nav-icon  heures"></span> --}}
                <span style="font-size: 1rem;" id="curDateTime" class="nav-link nav-icon fw-bold"></span>
            </li>
            <!-- end date -->
            <div class="dropdown me-3">
                <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button"
                    id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="{{ asset('assets/img/flags/' . App::getLocale() . '.png') }}" alt="Current Flag"
                        width="20" height="20" class="rounded-circle">
                    <span class="text-capitalize">{{ App::getLocale() }}</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item d-flex align-items-center gap-2"
                        href="{{ route('switch_language', ['locale' => 'es']) }}">
                        <img src="{{ asset('assets/img/flags/es.png') }}" alt="Spain Flag" width="20" height="20"
                            class="rounded-circle">
                        <span>Spanish</span>
                    </a>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                        href="{{ route('switch_language', ['locale' => 'en']) }}">
                        <img src="{{ asset('assets/img/flags/en.png') }}" alt="USA Flag" width="20" height="20"
                            class="rounded-circle">
                        <span>English</span>
                    </a>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                        href="{{ route('switch_language', ['locale' => 'fr']) }}">
                        <img src="{{ asset('assets/img/flags/fr.png') }}" alt="France Flag" width="20"
                            height="20" class="rounded-circle">
                        <span>French</span>
                    </a>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                        href="{{ route('switch_language', ['locale' => 'ht']) }}">
                        <img src="{{ asset('assets/img/flags/ht.png') }}" alt="Haiti Flag" width="20"
                            height="20" class="rounded-circle">
                        <span>Kreyol</span>
                    </a>
                </div>
            </div>


            <li class="nav-item ">
                <a class="nav-link nav-icon" href="{{ route('admin.pos.index') }}">
                    <img src="{{ asset('assets/icons/pos.png') }}" alt="Go To POS">
                </a>
            </li>
            <!-- End Pos Nav -->

            <li class="nav-item dropdown">
                <a href="#calculateModal" class="nav-link nav-icon" data-bs-toggle="modal"
                    data-bs-target="#calculateModal">
                    <img src="{{ asset('assets/icons/calculator.png') }}">
                </a>
            </li>
            <!-- End Calculator Nav -->

            <li class="nav-item dropdown" style="display: flex; align-items: center; ">
                <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown"
                    style="align-items: center; background: white;">
                    <img src="{{ asset('assets/icons/notification.png') }}">
                    {{-- <span class="badge bg-danger badge-number" style="margin-right: 8px;">{{
						$GlobalNotifications->count() }}</span> --}}
                    <span class="badge bg-danger badge-number notification-count" style="margin-right: 8px;">0</span>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications-ul"
                        style=" width: 900px; height: 500px; overflow-y: auto;  background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); padding: 10px">
                        <div class="display-flex" style="flex-direction: column;">


                            <div class="notification-list">
                                {{-- ----the notifications appears here --}}
                            </div>

                        </div>

                        <!-- View Button -->
                        <a href="{{ route('GlobalNotifications.page') }}"
                            style="display: inline-block; margin-top: 20px; text-align: center; width: 100%; text-decoration: none;">
                            <span class="badge rounded-pill bg-primary p-2"
                                style="font-size: 14px; padding: 8px 16px; border-radius: 30px; text-transform: uppercase; cursor: pointer; transition: background-color 0.3s;">
                                {{ __('page.View All') }}
                            </span>
                        </a>
                    </ul>



                </a>
            </li>


            <li class="nav-item dropdown pe-3">
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    <img src="{{ asset('assets/img/male.png') }}" alt="Profile" class="rounded-circle">
                </a>
                <!-- End Profile Image Icon -->

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header">
                        <h6><span class="text-uppercase">{{ Auth::user()->employee->lname }}</span>,
                            {{ Auth::user()->employee->fname }}</h6>
                        <span>{{ Auth::user()->role_id == 1 ? 'Superadmin' : (Auth::user()->role_id == 2 ? 'Admin' : '') }}</span>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.user.profile') }}">
                            <i class="bi bi-person"></i>
                            <span>{{ __('page.Profile') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center"
                            href="{{ route('admin.settings.setting') }}">
                            <i class="bi bi-gear"></i>
                            <span>{{ __('page.Settings') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}"
                            onclick="event.preventDefault();	document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i><span>{{ __('page.Logout') }}</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
                <!-- End Profile Dropdown Items -->
            </li>
            <!-- End Profile Nav -->
        </ul>
    </nav>
    <!-- End Icons Navigation -->
</header>
