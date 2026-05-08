            <!-- Left Sidebar Start -->
            <div class="app-sidebar-menu">
                <div class="h-100" data-simplebar>

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">

                        <div class="logo-box text-start pt-3 pb-2 px-3 mb-5" style="margin-bottom: 58px !important;">
                            <a href="{{ route('dashboard') }}" class="d-inline-block">
                                <img src="{{ asset('assets/images/bata-logo.png') }}" alt="Bata Logo" width="100" height="90" class="d-block">
                            </a>
                        </div>

                        <ul id="side-menu">
                            <li class="menu-title mt-3">Menu</li>

                            <li>
                                <a href="{{ route('dashboard') }}" class="tp-link">
                                    <i data-feather="home"></i>
                                    <span> Dashboard </span>
                                </a>
                            </li>

                             <li>
                                <a href="{{ route('admin.user.index') }}" class="tp-link">
                                    <i data-feather="users"></i>
                                    <span> User </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.article.index') }}" class="tp-link">
                                    <i data-feather="file-text"></i>
                                    <span> Article </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.category.index') }}" class="tp-link">
                                    <i data-feather="folder"></i>
                                    <span> Category </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.sub-category.index') }}" class="tp-link">
                                    <i data-feather="layers"></i>
                                    <span> Sub Category </span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('admin.order.index') }}" class="tp-link">
                                    <i data-feather="shopping-cart"></i>
                                    <span> Order </span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('admin.banner.index') }}" class="tp-link">
                                    <i data-feather="image"></i>
                                    <span> Banner </span>
                                </a>
                            </li>


                        </ul>

                    </div>
                    <!-- End Sidebar -->

                    <div class="clearfix"></div>

                </div>
            </div>
            <!-- Left Sidebar End -->
