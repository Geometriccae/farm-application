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
                        <form action="<?= base_url('employee_bank_details/add_new') ?>" method="post">
                            <div class="row gy-4">

                                <!-- Employee Selection -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Employee</label>
                                        </div>
                                        <div class="col-7">
                                            <select name="employee_id" class="form-control" required>
                                                <option value="">Select Employee</option>
                                                <?php foreach ($employees as $employee): ?>
                                                <option value="<?= $employee['employee_id'] ?>">
                                                    <?= $employee['name'] ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Account Number -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Account Number</label>
                                        </div>
                                        <div class="col-7">
                                            <input name="account_number" id="account_number" class="form-control" placeholder="Enter A/no" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- IFSC Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">IFSC Code</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="ifsc_code" id="ifsc_code" class="form-control" placeholder="Enter IFSC" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bank & Branch Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Bank & Branch Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="bank_name" id="bank_name" class="form-control" placeholder="Enter bank" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Notes</label>
                                        </div>
                                        <div class="col-7">
                                            <textarea name="notes" class="form-control" placeholder="Enter Notes" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="float-end">
                                        <button type="submit" class="btn btn-success">Add</button>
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