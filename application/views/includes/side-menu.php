<!-- Start::app-sidebar -->
<aside class="app-sidebar " id="sidebar">
    <!-- Start::main-sidebar-header -->
    <div class="main-sidebar-header">
        <a href="index.html" class="header-logo">
            <img src="<?= base_url() ?>/assets/images/brand-logos/FarmingGreen.png" alt="logo" class="desktop-logo" style="display: block; border-radius:50px;" width='70'>
        </a>
    </div>
    <!-- End::main-sidebar-header -->
    <!-- Start::main-sidebar -->
    <div class="main-sidebar " id="sidebar-scroll">
        <!-- Start::nav -->
        <nav class="main-menu-container nav nav-pills flex-column sub-open mb-5">
            <div class="slide-left" id="slide-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z"></path>
                </svg>
            </div>
            <ul class="main-menu">
                <!-- Start::slide__category -->
                <li class="slide__category"><span class="category-name">Main</span></li>
                <!-- End::slide__category -->
                <!-- Start::slide -->
                <li class="slide">
                    <a href="<?= base_url() ?>pages/dashboard" class="side-menu__item">
                        <span class=" side-menu__icon">
                            <i class="bx bx-desktop"></i>
                        </span>
                        <span class="side-menu__label">Dashboards</span>
                    </a>
                </li>

                <!-- Sales & Inventory -->
                <li class="slide__category"><span class="category-name">Sales & Inventory</span></li>
                <li class="slide">
                    <a href="<?= base_url() ?>sales_record" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-receipt"></i>
                        </span>
                        <span class="side-menu__label">Sales Records</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?= base_url() ?>yield_record" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-package"></i>
                        </span>
                        <span class="side-menu__label">Yield Inventory</span>
                    </a>
                </li>

                <!-- Financial Management -->
                <li class="slide__category"><span class="category-name">Financial Management</span></li>
                <li class="slide">
                    <a href="<?= base_url() ?>capital_expense_entry" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-building-house"></i>
                        </span>
                        <span class="side-menu__label">Capital Expenses</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?= base_url() ?>running_expense_entry" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-credit-card"></i>
                        </span>
                        <span class="side-menu__label">Operating Expenses</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?= base_url() ?>income_entry" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-money"></i>
                        </span>
                        <span class="side-menu__label">Income Records</span>
                    </a>
                </li>


                <!-- End::slide -->

                <!-- Start::slide__category -->

                <!-- End::slide__category -->

                <!-- Start::slide -->

                <li class="slide__category"><span class="category-name">Farm Operations</span></li>
                <li class="slide">
                    <a href="<?= base_url() ?>crop" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-leaf"></i>
                        </span>
                        <span class="side-menu__label">Crop Management</span>
                    </a>
                </li>

                <!-- End::slide -->
                <!-- Start::slide -->

                <!-- End::slide -->
                <!-- Start::slide -->


                <!-- Start::slide__category -->
                <!-- Partners -->
                <li class="slide__category"><span class="category-name">Customres</span></li>
                <li class="slide">
                    <a href="<?= base_url() ?>vendor/index" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-store"></i>
                        </span>
                        <span class="side-menu__label">Vendors</span>
                    </a>
                </li>
                <li class="slide">
                    <a href="<?= base_url() ?>buyer" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-group"></i>
                        </span>
                        <span class="side-menu__label">Buyers</span>
                    </a>
                </li>
                <!-- Analytics -->
                <li class="slide__category"><span class="category-name">Analytics</span></li>
                <li class="slide">
                    <a href="<?= base_url() ?>crop_analysis" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-bar-chart-alt"></i>
                        </span>
                        <span class="side-menu__label">Crop Analytics</span>
                    </a>
                </li>
                <li class="slide__category"><span class="category-name">Master Data</span></li>
                <!-- Start::slide -->

                <!-- Human Resources -->
                <!-- <li class="slide__category"><span class="category-name">Human Resources</span></li> -->
                <li class="slide">
                    <a href="<?= base_url() ?>employee" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class="bx bx-user"></i>
                        </span>
                        <span class="side-menu__label">Employees</span>
                    </a>
                </li>
                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <span class="side-menu__icon">
                            <i class='bx bx-id-card'></i>
                        </span>
                        <span class="side-menu__label">Employee Setup</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide">
                            <a href="<?= base_url() ?>employee_category" class="side-menu__item">
                                <i class="bx bx-category"></i> Categories
                            </a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>employee_position" class="side-menu__item">
                                <i class="bx bx-briefcase"></i> Positions
                            </a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>employee_bank_details" class="side-menu__item">
                                <i class="bx bx-bank"></i> Bank Details
                            </a>
                        </li>

                        <li class="slide">
                            <a href="<?= base_url() ?>payment_mode" class="side-menu__item">Payment Mode</a>
                        </li>

                    </ul>
                </li>




                <!-- <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <span class=" side-menu__icon">
                            <i class='bx bxs-component'></i>
                        </span>
                        <span class="side-menu__label">Employee</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">leads</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>employee_category" class="side-menu__item">Employee Category</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>employee_position" class="side-menu__item">Employee Position</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>employee_bank_details" class="side-menu__item">Employee Bank Details</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>payment_mode" class="side-menu__item">Payment Mode</a>
                        </li>
                    </ul>
                </li> -->


                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <span class=" side-menu__icon">
                            <i class='bx bxs-component'></i>
                        </span>
                        <span class="side-menu__label">Plant</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">leads</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>plant" class="side-menu__item">Plant Management</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>plant_maintenance" class="side-menu__item">Plant Maintenance</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>field" class="side-menu__item">Field Management</a>
                        </li>

                    </ul>
                </li>

                <li class="slide has-sub">
                    <a href="javascript:void(0);" class="side-menu__item">
                        <span class=" side-menu__icon">
                            <i class='bx bxs-component'></i>
                        </span>
                        <span class="side-menu__label">Expenses</span>
                        <i class="fe fe-chevron-right side-menu__angle"></i>
                    </a>
                    <ul class="slide-menu child1">
                        <li class="slide side-menu__label1">
                            <a href="javascript:void(0)">leads</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>capital_expense" class="side-menu__item">Capital Expenses</a>
                        </li>
                        <li class="slide">
                            <a href="<?= base_url() ?>running_expense" class="side-menu__item">Running Expenses</a>
                        </li>

                    </ul>
                </li>

                <!-- End::slide -->
            </ul>
        </nav>
        <!-- End::nav -->
    </div>
    <!-- End::main-sidebar -->
</aside>
<!-- End::app-sidebar -->