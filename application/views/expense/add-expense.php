<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Start::row -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="card-title">Expense & Income Entry</div>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('expense/add_new') ?>" method="post">
                            <input type="hidden" name="expense_type" id="expense_type">
                            <div class="row gy-4">
                                <!-- Radio Buttons -->
                                <div class="col-12">
                                    <label class="form-label">Select Entry Type</label><br>
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="entry_type" id="capital_expense" value="capital_expense" onclick="toggleForm('capital')" required>
                                        <label class="btn btn-outline-primary" for="capital_expense">Capital Expense</label>

                                        <input type="radio" class="btn-check" name="entry_type" id="running_expense" value="running_expense" onclick="toggleForm('running')" required>
                                        <label class="btn btn-outline-primary" for="running_expense">Running Expense</label>

                                        <input type="radio" class="btn-check" name="entry_type" id="income" value="income" onclick="toggleForm('income')" required>
                                        <label class="btn btn-outline-primary" for="income">Income</label>
                                    </div>
                                </div>

                                <!-- Capital Expense Section -->
                                <div id="capital_form" class="entry-section d-none">
                                    <div class="row">
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Date</label>
                                            <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Farm Name</label>
                                            <select class="form-control" name="field_id" required>
                                                <option value="">Select Field</option>
                                                <?php foreach ($fields as $field): ?>
                                                    <option value="<?= $field['field_id'] ?>"><?= $field['field_name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Nature of Expense</label>
                                            <select class="form-control" name="nature_of_expense" required>
                                                <option value="">Select Field</option>
                                                <?php foreach ($capital_expenses as $expenses): ?>
                                                    <option value="<?= $expenses['capital_expense_name'] ?>"><?= $expenses['capital_expense_name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Amount</label>
                                            <input type="number" name="amount" class="form-control" placeholder="Enter Amount" required>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Notes</label>
                                            <textarea name="notes" class="form-control" placeholder="Enter Notes" rows="3"></textarea>
                                        </div>
                                        <!-- Credit/Debit -->
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                            <label class="form-label">Credit/Debit</label>
                                            <select class="form-control" name="credit_debit" required>
                                                <!-- <option value="Credit">Credit</option> -->
                                                <option value="Debit">Debit</option>
                                            </select>
                                        </div>

                                        <!-- Payment Status -->
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                            <label class="form-label">Payment Status</label>
                                            <select class="form-control" name="payment_status" required>
                                                <option value="Pending Approval">Pending Approval</option>
                                                <!-- <option value="Approved Payment Pending">Approved Payment Pending</option>
                                        <option value="Paid">Paid</option> -->
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Running Expense Section -->
                                <div id="running_form" class="entry-section d-none">
                                    <div class="row">
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Date</label>
                                            <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Crop Code</label>
                                            <select class="form-control" name="crop_id" required>
                                                <option value="">Select Crop</option>
                                                <?php foreach ($crops as $crop): ?>
                                                    <option value="<?= $crop['crop_id'] ?>"><?= $crop['crop_name'] ?> [<?= $crop['crop_code'] ?>]</option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Nature of Expense</label>
                                            <select class="form-control" name="nature_of_expense" required>
                                                <option value="">Select</option>
                                                <option value="Weeding">Weeding</option>
                                                <option value="Pruning">Pruning</option>
                                                <option value="Plucking">Plucking</option>
                                                <option value="Fertilizer">Fertilizer</option>
                                                <option value="Spray">Spray</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Amount</label>
                                            <input type="number" name="amount" class="form-control" placeholder="Enter Amount" required>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Notes</label>
                                            <textarea name="notes" class="form-control" placeholder="Enter Notes" rows="3"></textarea>
                                        </div>

                                        <!-- Credit/Debit -->
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                            <label class="form-label">Credit/Debit</label>
                                            <select class="form-control" name="credit_debit" required>
                                                <!-- <option value="Credit">Credit</option> -->
                                                <option value="Debit">Debit</option>
                                            </select>
                                        </div>

                                        <!-- Payment Status -->
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                            <label class="form-label">Payment Status</label>
                                            <select class="form-control" name="payment_status" required>
                                                <option value="Pending Approval">Pending Approval</option>
                                                <!-- <option value="Approved Payment Pending">Approved Payment Pending</option>
                                        <option value="Paid">Paid</option> -->
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Income Section -->
                                <div id="income_form" class="entry-section d-none">
                                    <div class="row">
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Date</label>
                                            <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Crop Code</label>
                                            <select class="form-control" name="crop_id" required>
                                                <option value="">Select Crop</option>
                                                <?php foreach ($crops as $crop): ?>
                                                    <option value="<?= $crop['crop_id'] ?>"><?= $crop['crop_name'] ?> [<?= $crop['crop_code'] ?>]</option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Nature of Income</label>
                                            <input type="text" name="nature_of_income" class="form-control" placeholder="Enter Nature of Income" required>
                                        </div>
                                        <!-- <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Income From</label>
                                            <input type="text" name="income_from" class="form-control" placeholder="Enter Income Source" required>
                                        </div> -->
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Amount</label>
                                            <input type="number" name="amount" class="form-control" placeholder="Enter Amount" required>
                                        </div>
                                        <div class="col-xl-4 col-lg-6">
                                            <label class="form-label">Notes</label>
                                            <textarea name="notes" class="form-control" placeholder="Enter Notes" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12">
                                    <div class="float-end">
                                        <button type="submit" class="btn btn-success">Add</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <script>
                            function toggleForm(type) {
                                // Hide all sections
                                document.querySelectorAll('.entry-section').forEach(el => {
                                    el.classList.add('d-none');

                                    // Remove 'required' attribute from hidden fields
                                    el.querySelectorAll('[required]').forEach(input => {
                                        input.removeAttribute('required');
                                    });
                                });

                                // Show the selected section
                                let activeSection = document.getElementById(type + '_form');
                                activeSection.classList.remove('d-none');

                                // Re-add 'required' attribute for visible fields
                                activeSection.querySelectorAll('input, select, textarea').forEach(input => {
                                    if (input.hasAttribute('data-required')) {
                                        input.setAttribute('required', 'required');
                                    }
                                });
                                // Update hidden input value
                                document.getElementById("expense_type").value = type;
                            }


                            // On page load, store original 'required' attributes
                            document.addEventListener('DOMContentLoaded', function() {
                                document.querySelectorAll('input[required], select[required], textarea[required]').forEach(input => {
                                    input.setAttribute('data-required', 'true');
                                });
                            });
                        </script>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End::app-content -->