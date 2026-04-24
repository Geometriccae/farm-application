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
                        <form id="updateForm" action="<?= base_url('vendor/update') ?>" method="post">
                            <input type="hidden" name="id" value="<?= isset($row['vendor_id']) ? $row['vendor_id'] : '' ?>">

                            <div class="row gy-4">
                                <!-- Vendor Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="vendor_name" class="form-label mb-0">Vendor Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" class="form-control" id="vendor_name" name="vendor_name"
                                                placeholder="Enter Vendor Name"
                                                value="<?= isset($row['vendor_name']) ? $row['vendor_name'] : '' ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Services -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="services" class="form-label mb-0">Services</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" class="form-control" id="services" name="services"
                                                placeholder="Enter Services"
                                                value="<?= isset($row['services']) ? $row['services'] : '' ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rate -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="rate" class="form-label mb-0">Rate</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" class="form-control" id="rate" name="rate"
                                                placeholder="Enter Rate"
                                                value="<?= isset($row['rate']) ? $row['rate'] : '' ?>" required>
                                        </div>
                                    </div>
                                </div>

                              

                                <!-- Approved/Pending Amount -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="approved_pending_amount" class="form-label mb-0">Approved/Pending Amount</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" class="form-control" id="approved_pending_amount" name="approved_pending_amount"
                                                placeholder="Enter Approved/Pending Amount"
                                                value="<?= isset($row['approved_pending_amount']) ? $row['approved_pending_amount'] : '' ?>" required>
                                        </div>
                                    </div>
                                </div>

                                  <!-- Account Details -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="account_details" class="form-label mb-0">Account Details</label>
                                        </div>
                                        <div class="col-7">
                                            <textarea class="form-control" id="account_details" name="account_details"
                                                placeholder="Enter Account Details" required>
                        <?= isset($row['account_details']) ? $row['account_details'] : '' ?>
                    </textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="float-end">
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#update_modal">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End::row-2 -->
    </div>
</div>
<!-- End::app-content -->


<!-- Update Confirmation Modal -->
<div class="modal fade" id="update_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered text-center" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h6 class="modal-title">Confirm Update</h6>
                <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-start">
                <h4>Are you sure you want to update this?</h4>
                <p>This action will modify the existing record.</p>
                <div class="d-flex align-content-center justify-content-between mt-3">
                    <button type="button" class="btn btn-success" onclick="document.getElementById('updateForm').submit()">Confirm Update</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>