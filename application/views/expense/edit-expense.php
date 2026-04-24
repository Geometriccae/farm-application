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
                        <form action="<?= base_url('expense/update') ?>" method="post">

                            <input type="hidden" name="id" value="<?= isset($expense['expense_id']) ? $expense['expense_id'] : '' ?>">

                            <div class="row gy-4">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <h6>Expense Details</h6>
                                </div>

                                <!-- Employee ID here you get employee name for references-->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="employee_id" class="form-label">Employee ID</label>
                                    <select class="form-control" name="employee_code" required>
                                        <option value="">Select Employee</option>
                                        <?php foreach ($employees as $employee): ?>
                                            <option value="<?= $employee['employee_code'] ?>" <?= (isset($expense['employee_code']) && $expense['employee_code'] == $employee['employee_code']) ? "selected" : "" ?>>
                                                <?= $employee['name'] ?> [<?= $employee['employee_code'] ?>]
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Crop Code -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="crop_code" class="form-label">Crop Code</label>
                                    <select class="form-control" name="crop_code" required>
                                        <?php foreach ($crops as $crop): ?>
                                            <option value="<?= $crop['crop_code'] ?>" <?= (isset($expense['crop_code']) && $expense['crop_code'] == $crop['crop_code']) ? "selected" : "" ?>><?= $crop['crop_code'] ?> [<?= $crop['crop_name'] ?>]</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Expense Category -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="expense_category" class="form-label">Expense Category</label>
                                    <select class="form-control" name="expense_category" required>
                                        <option value="capital" <?= (isset($expense['expense_category']) && $expense['expense_category'] == 'Capital') ? "selected" : "" ?>>Capital Expenses</option>
                                        <option value="running" <?= (isset($expense['expense_category']) && $expense['expense_category'] == 'Running') ? "selected" : "" ?>>Running Expenses</option>
                                    </select>
                                </div>

                                <!-- Sub-category -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="sub_category" class="form-label">Sub-category</label>
                                    <input type="text" class="form-control" name="sub_category" value="<?= isset($expense['sub_category']) ? $expense['sub_category'] : '' ?>" placeholder="Enter Sub-category" required>
                                </div>

                                <!-- Description -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3" required><?= isset($expense['description']) ? $expense['description'] : '' ?></textarea>
                                </div>

                                <!-- Amount -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="amount" class="form-label">Amount</label>
                                    <input type="number" class="form-control" name="amount" value="<?= isset($expense['amount']) ? $expense['amount'] : '' ?>" placeholder="Enter Amount" required>
                                </div>

                                <!-- Credit/Debit -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="credit_debit" class="form-label">Credit/Debit</label>
                                    <select class="form-control" name="credit_debit" required>
                                        <!-- <option value="Credit" <?= (isset($expense['credit_debit']) && $expense['credit_debit'] == 'Credit') ? "selected" : "" ?>>Credit</option> -->
                                         <option value="Debit" <?= (isset($expense['credit_debit']) && $expense['credit_debit'] == 'Debit') ? "selected" : "" ?>>Debit</option> 
                                    </select>
                                </div>

                                <!-- Payment Status -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="payment_status" class="form-label">Payment Status</label>
                                    <select class="form-control" name="payment_status" required>
                                        <option value="paid" <?= (isset($expense['payment_status']) && $expense['payment_status'] == 'Paid') ? "selected" : "" ?>>Paid</option>
                                        <option value="Approved Payment Pending">Approved Payment Pending</option>
                                        <option value="Pending Approval" <?= (isset($expense['payment_status']) && $expense['payment_status'] == 'Pending Approval') ? "selected" : "" ?>>Pending Approval</option>
                                    </select>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea class="form-control" name="notes" rows="3"><?= isset($expense['notes']) ? $expense['notes'] : '' ?></textarea>
                                </div>

                                <!-- Created At
                                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="created_at" class="form-label">Created At</label>
                                    <input type="date" class="form-control" name="created_at" value="<?= isset($expense['created_at']) ? $expense['created_at'] : '' ?>" required>
                                </div> -->

                                <!-- Submit Button -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="float-end">
                                        <button type="submit" class="btn btn-success">Update</button>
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