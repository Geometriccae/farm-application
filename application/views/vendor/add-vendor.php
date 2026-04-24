<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Start::row-2 -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="card-title">
                            <?= $card_title ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('vendor/add_new') ?>" method="post">
                            <div class="row gy-4">
                                <!-- Vendor Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Vendor Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="vendor_name" class="form-control" placeholder="Enter Vendor Name" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Services -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Services</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="services" class="form-control" placeholder="Enter Services" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rate -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Rate</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" name="rate" class="form-control" placeholder="Enter Rate" required>
                                        </div>
                                    </div>
                                </div>


                                <!-- Approved/Pending Amount -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Approved/Pending Amount</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" name="approved_pending_amount" class="form-control" placeholder="Enter Approved/Pending Amount" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Account Details -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Account Details</label>
                                        </div>
                                        <div class="col-7">
                                            <textarea name="account_details" class="form-control" placeholder="Enter Account Details" rows="3" required></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="float-end">
                                        <button type="submit" class="btn btn-success">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End::app-content -->