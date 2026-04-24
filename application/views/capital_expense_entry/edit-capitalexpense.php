<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="card-title">Edit Capital Expense</div>
                    </div>
                    <div class="card-body">
                        <form id="updateForm" action="<?= base_url('capital_expense_entry/update') ?>" method="post">
                            <input type="hidden" name="id" value="<?= $expense['id'] ?>">

                            <div class="row gy-4">
                                <!-- Field Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Field Name</label>
                                        </div>
                                        <div class="col-7">
                                            <select name="field_id" class="form-control" required>
                                                <option value="">Select Field</option>
                                                <?php foreach ($fields as $field): ?>
                                                    <option value="<?= $field['field_id'] ?>" <?= ($field['field_id'] == $expense['field_id']) ? 'selected' : '' ?>>
                                                        <?= $field['field_name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Nature of Expense -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Nature of Expense</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="capitalexpense_id" required>
                                                <option value="">Select Field</option>
                                                <?php foreach ($capital_expenses as $expenses): ?>
                                                    <option value="<?= $expenses['capitalexpense_id'] ?>" <?= ($expenses['capitalexpense_id'] == $expense['capitalexpense_id']) ? 'selected' : '' ?>>
                                                        <?= $expenses['capital_expense_name'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Amount -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Amount</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" name="amount" class="form-control" value="<?= $expense['amount'] ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Credit/Debit -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Credit/Debit</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="credit_debit" required>
                                                <option value="Debit" <?= ($expense['credit_debit'] == 'Debit') ? 'selected' : '' ?>>Debit</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Approval Status -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Payment Approval Status</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="payment_approval_status" required>
                                                <option value="">Select</option>
                                                <option value="Pending Approval" <?= ($expense['payment_approval_status'] == 'Pending Approval') ? 'selected' : '' ?>>Approval Pending</option>
                                                <option value="Approved Payment Pending" <?= ($expense['payment_approval_status'] == 'Approved Payment Pending') ? 'selected' : '' ?>>Approved</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Status -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Payment Status</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="payment_status" required>
                                                <option value="">Select</option>
                                                <option value="Pending Approval" <?= ($expense['payment_status'] == 'Pending Approval') ? 'selected' : '' ?>>Pending Payment</option>
                                                <option value="Approved Payment Pending" <?= ($expense['payment_status'] == 'Approved Payment Pending') ? 'selected' : '' ?>>Partial Payment</option>
                                                <option value="Paid" <?= ($expense['payment_status'] == 'Paid') ? 'selected' : '' ?>>Paid</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Date</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="date" class="form-control" name="date" value="<?= $expense['date'] ?? date('Y-m-d') ?>" placeholder="Select Date" required>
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
                                            <textarea name="notes" class="form-control" placeholder="Enter notes"><?= $expense['notes'] ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-xl-12">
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