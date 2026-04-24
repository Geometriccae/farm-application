<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="card-title">Add Capital Expense</div>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('capital_expense_entry/add_new') ?>" method="post">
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
                                                    <option value="<?= $field['field_id'] ?>"><?= $field['field_name'] ?></option>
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
                                                    <option value="<?= $expenses['capitalexpense_id'] ?>"><?= $expenses['capital_expense_name'] ?></option>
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
                                            <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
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
                                                <!-- <option value="Credit">Credit</option> -->
                                                <option value="Debit">Debit</option>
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
                                                <option value="Pending Approval">Approval Pending</option>
                                                <option value="Approved Payment Pending">Approved</option>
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
                                                <option value="Pending Approval">Pending Payment</option>
                                                <option value="Approved Payment Pending">Partial Payment</option>
                                                <option value="Paid">Paid</option>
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
                                            <input type="date" class="form-control" name="date" value='<?= date('Y-m-d') ?>' placeholder="Select Date" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Notes</label>
                                        </div>
                                        <div class="col-8">
                                            <textarea name="notes" class="form-control" placeholder="Enter notes"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-xl-12">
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