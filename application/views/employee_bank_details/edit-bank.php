<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="card-title">
                            <?= $card_title ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="updateForm" action="<?= base_url('employee_bank_details/update') ?>" method="post">
                            <input type="hidden" name="id" value="<?= isset($account['bank_id']) ? $account['bank_id'] : '' ?>">
                            <div class="row gy-4">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <h6>Bank Details</h6>
                                </div>

                                <!-- Employee Selection hide -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 d-none">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Employee</label>
                                        </div>
                                        <div class="col-7">
                                            <select name="employee_id" id="employee_id" class="form-control" required onchange="updateEmployeeName(this)">
                                                <option value="">Select Employee</option>
                                                <?php foreach ($employees as $employee): ?>
                                                <option value="<?= $employee['employee_id'] ?>" 
                                                    <?= (isset($account['employee_id']) && $account['employee_id'] == $employee['employee_id']) ? 'selected' : '' ?>>
                                                    <?= $employee['name'] ?>
                                                    
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Name (auto-filled based on employee selection) -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="name" id="name" class="form-control" 
                                                value="<?= isset($account['name']) ? $account['name'] : '' ?>" 
                                                required readonly>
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
                                            <input name="account_number" id="account_number" class="form-control" 
                                                placeholder="Enter A/no" 
                                                value="<?= isset($account['account_number']) ? $account['account_number'] : '' ?>" 
                                                required>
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
                                            <input type="text" name="ifsc_code" id="ifsc_code" class="form-control" 
                                                placeholder="Enter IFSC" 
                                                value="<?= isset($account['ifsc_code']) ? $account['ifsc_code'] : '' ?>" 
                                                required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bank & Branch Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Bank & Branch Name</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="bank_name" id="bank_name" class="form-control" 
                                                placeholder="Enter bank" 
                                                value="<?= isset($account['bank_name']) ? $account['bank_name'] : '' ?>" 
                                                required>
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
                                            <textarea name="notes" class="form-control" placeholder="Enter Notes" rows="3"><?= isset($account['notes']) ? $account['notes'] : '' ?></textarea>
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


