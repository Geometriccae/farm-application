<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>

    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> Farm Management || Login </title>
    <meta name="Description" content="">
    <meta name="Author" content="">
    <meta name="keywords" content="">

    <!-- Favicon -->
    <link rel="icon" href="<?= base_url() ?>/assets/images/brand-logos/FarmingGreen.png" type="image/x-icon">

    <!-- Main Theme Js -->
    <script src="<?= base_url() ?>/assets/js/authentication-main.js"></script>

    <!-- Bootstrap Css -->
    <link id="style" href="<?= base_url() ?>/assets/libs/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Style Css -->
    <link href="<?= base_url() ?>/assets/scss/dist/styles.min.css" rel="stylesheet">

    <!-- Icons Css -->
    <link href="<?= base_url() ?>/assets/css/icons.min.css" rel="stylesheet">


</head>

<body>

    <div class="page error-bg" id="particles-js">
        <!-- Start::error-page -->
        <div class="error-page  ">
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
                                <div class="fs-12 op-8 mb-1">User logged out successful</div>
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
                                <div class="me-2"> <svg class="flex-shrink-0 svg-white" xmlns="http://www.w3.org/2000/svg" enable-background="new 0 0 24 24" height="1.5rem" viewBox="0 0 24 24"
                                        width="1.5rem" fill="#000000">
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
                                    <div class="fs-12 op-8 mb-1">Username or Password is wrong, Please try with correct credentials...</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row justify-content-center align-items-center authentication authentication-basic h-100">
                    <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
                        <div class=" pt-5 d-flex justify-content-center">
                            <a href="index.html">
                                <img  style="width: 230px; " src="<?= base_url() ?>/assets/images/brand-logos/FarmingGreen.png" alt="logo" class="desktop-logo">
                            </a>
                        </div>
                        <div class="card custom-card rectangle2">
                            <div class="card-body p-5 rectangle3">
                                <p class="h4 fw-semibold mb-2 text-center">Sign In</p>
                                <p class="mb-4 text-muted op-7 fw-normal text-center">Welcome back!</p>
                                <form action="<?= base_url('sign_in/check_login') ?>" method="post">
                                    <div class="row gy-3">
                                        <div class="col-xl-12">
                                            <label for="signin-username" class="form-label text-default">User Name</label>
                                            <input type="email" class="form-control form-control-lg" name="email_id" id="signin-username" placeholder="Your Email Address" required>
                                        </div>
                                        <div class="col-xl-12 mb-2">
                                            <label for="signin-password" class="form-label text-default d-block">Password
                                            </label>
                                            <div class="input-group">
                                                <input type="password" class="form-control form-control-lg" name="password" id="signin-password" placeholder="Password" required>
                                                <button class="btn btn-light bg-transparent" type="button" onclick="createpassword('signin-password',this)" id="button-addon2"><i
                                                        class="ri-eye-off-line align-middle"></i></button>
                                            </div>
                                            <div class="mt-2">
                                            </div>
                                        </div>
                                        <div class="col-xl-12 d-grid mt-2">
                                            <button type="submit" class="btn btn-lg btn-primary">Sign In</button>
                                        </div>

                                        <!-- <div class="card-footer py-3 border-0">
                                            <div class="text-center">
                                                Don't have an account? <a href="<?php echo base_url('Sign_in/register_form'); ?>" class="text-dark">Create One</a>

                                            </div>
                                        </div> -->
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End::error-page -->
    </div>

    <!-- Custom-Switcher JS -->
    <script src="<?= base_url() ?>/assets/js/jquery.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="<?= base_url() ?>/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Show Password JS -->
    <script src="<?= base_url() ?>/assets/js/show-password.js"></script>
    <script>
        $(document).ready(function() {

            <?php if ($this->session->flashdata('success')) { ?>
                const successToast = document.getElementById('success-Toast')
                if (successToast) {
                    const toast = new bootstrap.Toast(successToast)
                    toast.show()
                }
            <?php } ?>
            <?php if ($this->session->flashdata('error')) { ?>
                const errorToast = document.getElementById('error-Toast')
                if (errorToast) {
                    const toast = new bootstrap.Toast(errorToast)
                    toast.show()
                }
            <?php } ?>

        });
    </script>

</body>


</html>