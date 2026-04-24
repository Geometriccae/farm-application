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
                        <form id="updateForm" action="<?= base_url('employee/update') ?>" method="post">
                            <input type="hidden" name="id" value="<?= isset($row['employee_id']) ? $row['employee_id'] : '' ?>">

                            <div class="row gy-4">
                                <!-- Personal Details Header -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <h6>Personal Details</h6>
                                </div>

                                <!-- Employee Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Employee Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="name" value="<?= isset($row['name']) ? $row['name'] : '' ?>"
                                                class="form-control" placeholder="Type Name" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobile Number -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Mobile Number</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="tel" name="mobile_number" class="form-control"
                                                value="<?= isset($row['mobile_number']) ? $row['mobile_number'] : '' ?>"
                                                placeholder="Mobile No" required pattern="[0-9]{10}" maxlength="10" title="Mobile number must be 10 digits">
                                        </div>
                                    </div>
                                </div>

                                <!-- Aadhaar Number -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Aadhaar Number</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="" name="aadhar_number" class="form-control"
                                                value="<?= isset($row['aadhar_number']) ? $row['aadhar_number'] : '' ?>"
                                                maxlength="12" placeholder="12 Digit Number" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Category -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Category</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="category_id" required>
                                                <option value="">Select Category</option>
                                                <?php foreach ($employee_categories as $category): ?>
                                                    <option value="<?= $category['category_id'] ?>"
                                                        <?= (isset($row['category_id']) && $row['category_id'] == $category['category_id']) ? 'selected' : '' ?>>
                                                        <?= $category['category'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Position -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Position</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="position_id" required>
                                                <option value="">Select Position</option>
                                                <?php foreach ($employee_positions as $position): ?>
                                                    <option value="<?= $position['position_id'] ?>"
                                                        <?= (isset($row['position_id']) && $row['position_id'] == $position['position_id']) ? 'selected' : '' ?>>
                                                        <?= $position['position'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Salary -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Salary</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" name="salary" value="<?= isset($row['salary']) ? $row['salary'] : '' ?>"
                                                class="form-control" placeholder="Salary" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Salary Period -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Salary Period</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" id="salary_period" name="salary_period" required>
                                                <option value="monthly" <?= (isset($row['salary_period']) && $row['salary_period'] == 'monthly') ? "selected" : "" ?>>Monthly</option>
                                                <option value="weekly" <?= (isset($row['salary_period']) && $row['salary_period'] == 'weekly') ? "selected" : "" ?>>Weekly</option>
                                                <option value="daily" <?= (isset($row['salary_period']) && $row['salary_period'] == 'daily') ? "selected" : "" ?>>Daily</option>
                                                <option value="lumb-sum" <?= (isset($row['salary_period']) && $row['salary_period'] == 'lumb-sum') ? "selected" : "" ?>>Lumb-sum</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Joining Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Joining Date</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="date" class="form-control" name="joining_date"
                                                value="<?= isset($row['joining_date']) ? $row['joining_date'] : date('Y-m-d') ?>"
                                                placeholder="Select Joining Date" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Resigning Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Resigning Date</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="date" class="form-control" name="resigning_date"
                                                value="<?= isset($row['resigning_date']) ? $row['resigning_date'] : '' ?>"
                                                placeholder="Select Resigning Date">
                                        </div>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Status</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" id="job_status" name="job_status" required>
                                                <option value="1" <?= (isset($row['job_status']) && $row['job_status'] == '1') ? "selected" : "" ?>>Working</option>
                                                <option value="0" <?= (isset($row['job_status']) && $row['job_status'] == '0') ? "selected" : "" ?>>Quit</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Mode -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Payment Mode</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="payment_id" required>
                                                <option value="">Select Payment Mode</option>
                                                <?php foreach ($payment_modes as $payment): ?>
                                                    <option value="<?= $payment['payment_id'] ?>"
                                                        <?= (isset($row['payment_id']) && $row['payment_id'] == $payment['payment_id']) ? 'selected' : '' ?>>
                                                        <?= $payment['payment_mode'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                            <label class="form-label ">Address</label>
                                            <textarea class="form-control" name="address" rows="3" placeholder="Type Address" required><?= isset($row['address']) ? $row['address'] : '' ?></textarea>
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