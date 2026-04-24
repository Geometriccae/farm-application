<!doctype html>
<html lang="en">


<!-- Mirrored from themesbrand.com/foxia/layouts/pages-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 07 Jun 2023 17:50:33 GMT -->

<head>

    <meta charset="utf-8">
    <title>Login | Farm - Responsive Bootstrap 5 Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description">
    <meta content="Themesbrand" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/favicon.ico">

    <!-- Bootstrap Css -->
    <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="<?php echo base_url(); ?>assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <!-- App Css-->
    <!-- <link href="<?php echo base_url(); ?>assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css">  -->

</head>

<body>

    <!-- Loader -->
    <div id="preloader">
        <div id="status">
            <div class="spinner"></div>
        </div>
    </div>

    <!-- Begin page -->
    <div class="accountbg"></div>
    <div class="account-pages mt-5 pt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5 col-xl-4">
                    <div class="card">
                        <div class="card-body">

                            <div class="d-flex p-3">
                                <div>
                                    <a href="<?php echo base_url(); ?>index.html" class="">
                                        <img src="/assets/images/brand-logos/farm-logo-1.png" alt="" height="10">
                                    </a>
                                </div>
                                <div class="ms-auto text-end">
                                    <h4 class="font-size-18">Free Register</h4>
                                    <p class="text-muted mb-0">Register in to Login to Farm/Admin.</p>
                                </div>
                            </div>
                            <div class="p-3">

                                <!-- admin/register.php -->

                                <?php echo validation_errors(); ?>
                                <?php echo form_open('sign_in/register'); ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="mb-2" for="first_name">First Name:</label>
                                            <input type="text" name="first_name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="mb-2" for="last_name">Last Name:</label>
                                            <input type="text" name="last_name" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="mb-2" for="type">Type:</label>
                                    <select name="type" class="form-control" id="user_type" required>
                                        <option value="Admin">Admin</option>
                                        <option value="Employee">Employee</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="employee_code_div">
                                    <label class="mb-2" for="employee_code">Employee Code:</label>
                                    <select name="employee_code" class="form-control">
                                        <?php foreach ($employees as $code): ?>
                                            <option value="<?= $code['employee_code'] ?>"><?= $code['employee_code'] ?> </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>



                                <div class="mb-3">
                                    <label class="mb-2" for="email_id">Email:</label>
                                    <input type="email" name="email_id" id="email" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="mb-2" for="password">Password:</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="mb-2" for="confirm_password">Confirm Password:</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                <input type="submit" class="btn btn-primary ms-auto" value="Register">
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 text-center position-relative">

                        <p class="text-white-50"> © <script>
                                document.write(new Date().getFullYear())
                            </script> GES</p>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!-- JAVASCRIPT -->
    <script src="<?php echo base_url(); ?>assets/libs/jquery/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/libs/node-waves/waves.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/js/app.js"></script>
    <script>
    // Initially hide the employee code dropdown
    document.getElementById('employee_code_div').style.display = 'none';

    // Listen for changes on the type dropdown
    document.getElementById('user_type').addEventListener('change', function() {
        var selectedType = this.value;
        
        // Show employee code dropdown if 'user' is selected, hide if 'admin' is selected
        if (selectedType === 'Employee') {
            document.getElementById('employee_code_div').style.display = 'block';
        } else {
            document.getElementById('employee_code_div').style.display = 'none';
        }
    });
</script>

</body>

<!-- Mirrored from themesbrand.com/foxia/layouts/pages-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 07 Jun 2023 17:50:33 GMT -->

</html>