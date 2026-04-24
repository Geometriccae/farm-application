<div class="page">

    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div id="success-Toast" class="toast colored-toast fade hide" role="alert" aria-live="assertive" aria-atomic="true">
            <!-- <div class="toast-header bg-primary text-fixed-white"> <i class='bx bxs-check-shield'></i><strong class="me-auto">Velvet</strong> <button type="button" class="btn-close"
                    data-bs-dismiss="toast" aria-label="Close"></button> </div>
            <div class="toast-body"> Your,toast message here. </div> -->
            <div class="alert alert-solid-success border border-success mb-0 p-2">
                <div class="d-flex align-items-start">
                    <div class="me-2"> <svg class="flex-shrink-0 svg-white" xmlns="http://www.w3.org/2000/svg" height="1.5rem" viewBox="0 0 24 24" width="1.5rem" fill="#000000">
                            <path d="M0 0h24v24H0V0zm0 0h24v24H0V0z" fill="none"></path>
                            <path
                                d="M16.59 7.58L10 14.17l-3.59-3.58L5 12l5 5 8-8zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z">
                            </path>
                        </svg> </div>
                    <div class="text-fixed-white w-100">
                        <div class="fw-semibold d-flex justify-content-between">Success !<button type="button" class="btn-close p-0" data-bs-dismiss="alert" aria-label="Close"><i
                                    class="bi bi-x"></i></button></div>
                        <div class="fs-12 op-8 mb-1">Your data saved or updated successfully..</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div id="error-Toast" class="toast colored-toast fade hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="card bg-white border-0">
                <div class="alert alert-solid-danger border border-danger mb-0 p-2">
                    <div class="d-flex align-items-start">
                        <div class="me-2"> <svg class="flex-shrink-0 svg-white" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" height="1.5rem" viewBox="0 0 24 24" width="1.5rem"
                                fill="#000000">
                                <g>
                                    <rect fill="none" height="24" width="24"></rect>
                                </g>
                                <g>
                                    <g>
                                        <g>
                                            <path d="M15.73,3H8.27L3,8.27v7.46L8.27,21h7.46L21,15.73V8.27L15.73,3z M19,14.9L14.9,19H9.1L5,14.9V9.1L9.1,5h5.8L19,9.1V14.9z"></path>
                                            <rect height="6" width="2" x="11" y="7"></rect>
                                            <rect height="2" width="2" x="11" y="15"></rect>
                                        </g>
                                    </g>
                                </g>
                            </svg> </div>
                        <div class="text-fixed-white w-100">
                            <div class="fw-semibold d-flex justify-content-between">Error !<button type="button" class="btn-close p-0" data-bs-dismiss="alert" aria-label="Close"><i
                                        class="bi bi-x"></i></button></div>
                            <div class="fs-12 op-8 mb-1">Something went wrong, Please try again..</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- app-header -->
    <header class="app-header">

        <!-- Start::main-header-container -->
        <div class="main-header-container container-fluid">

            <!-- Start::header-content-left -->
            <div class="header-content-left">

                <!-- Start::header-element -->
                <div class="header-element">
                    <div class="horizontal-logo">
                        <a href="index.html" class="header-logo">
                            <img src="<?= base_url() ?>/assets/images/brand-logos/logo.png" alt="logo" class="desktop-logo">
                        </a>
                    </div>
                </div>
                <!-- End::header-element -->

                <!-- Start::header-element -->
                <div class="header-element">
                    <!-- Start::header-link -->
                    <a aria-label="anchor" href="javascript:void(0);" class="sidemenu-toggle header-link" data-bs-toggle="sidebar">
                        <span class="open-toggle me-2">
                            <i class="bx bx-menu header-link-icon"></i>
                        </span>
                    </a>
                    <div class="main-header-center  d-none d-lg-block  header-link">
                        <input type="text" class="form-control form-control-lg" id="typehead" placeholder="Search for results..." autocomplete="off">
                        <button type="button" aria-label="button" class="btn pe-1"><i class="fe fe-search" aria-hidden="true"></i></button>
                    </div>

                    <!-- End::header-link -->
                </div>
                <!-- End::header-element -->



                <!-- Start::header-element -->
                <div class="header-element header-search d-lg-none d-block ">
                    <!-- Start::header-link -->
                    <a aria-label="anchor" href="javascript:void(0);" class="header-link" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="bx bx-search-alt-2 header-link-icon"></i>
                    </a>
                    <!-- End::header-link -->
                </div>
                <!-- End::header-element -->

            </div>
            <!-- End::header-content-left -->

            <!-- Start::header-content-right -->
            <div class="header-content-right">

                <!-- Start::header-element -->
                <div class="header-element header-theme-mode">
                    <!-- Start::header-link|layout-setting -->
                    <a aria-label="anchor" href="javascript:void(0);" class="header-link layout-setting">
                        <!-- Start::header-link-icon -->
                        <i class="bx bx-sun bx-flip-horizontal header-link-icon ionicon  dark-layout"></i>
                        <!-- End::header-link-icon -->
                        <!--  Start::header-link-icon -->
                        <i class="bx bx-moon bx-flip-horizontal header-link-icon ionicon light-layout"></i>
                        <!-- End::header-link-icon -->
                    </a>
                    <!-- End::header-link|layout-setting -->
                </div>
                <!-- End::header-element -->



                <!-- Start::header-element -->
                <div class="header-element header-fullscreen">
                    <!-- Start::header-link -->
                    <a aria-label="anchor" onclick="openFullscreen();" href="javascript:void(0);" class="header-link">
                        <i class="bx bx-fullscreen header-link-icon  full-screen-open"></i>
                        <i class="bx bx-exit-fullscreen header-link-icon  full-screen-close  d-none"></i>
                    </a>
                    <!-- End::header-link -->
                </div>
                <!-- End::header-element -->



                <!-- Start::header-element -->
                <div class="header-element mainuserProfile">
                    <!-- Start::header-link|dropdown-toggle -->
                    <a href="javascript:void(0);" class="header-link dropdown-toggle" id="mainHeaderProfile" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <div class="d-flex align-items-center">
                            <div class="d-sm-flex wd-100p">
                                <!-- <div class="avatar avatar-sm"><img alt="avatar" class="rounded-circle" src="../assets/images/faces/1.jpg"></div> -->
                                <div class="ms-2 my-auto d-none d-xl-flex">
                                    <h6 class=" font-weight-semibold mb-0 fs-13 user-name d-sm-block d-none">
                                        <?php
                                        $role = $this->session->userdata('type');
                                        $employee_code = $this->session->userdata('employee_code');

                                        if ($role === 'admin') {
                                            echo 'Admin';
                                        } elseif ($role === 'employee') {
                                            echo $employee_code ? $employee_code : 'Employee';
                                        }
                                        ?></h6>
                                </div>
                            </div>
                        </div>
                    </a>
                    <!-- End::header-link|dropdown-toggle -->
                    <ul class="dropdown-menu  border-0 main-header-dropdown  overflow-hidden header-profile-dropdown" aria-labelledby="mainHeaderProfile">
                        <li><a class="dropdown-item border-bottom" href="profile.html"><i class="fs-13 me-2 bx bx-user"></i>Profile</a></li>
                        <li><a class="dropdown-item border-bottom" href="mail-settings.html"><i class="fs-13 me-2 bx bx-cog"></i>Settings</a></li>
                        <li><a class="dropdown-item" href="<?= base_url() ?>sign_in/logout"><i class="fs-13 me-2 bx bx-arrow-to-right"></i>Log Out</a></li>
                    </ul>
                </div>
                <!-- End::header-element -->

            </div>
            <!-- End::header-content-right -->

        </div>
        <!-- End::main-header-container -->

    </header>
    <!-- /app-header -->