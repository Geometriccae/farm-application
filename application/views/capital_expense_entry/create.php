<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Start::row-2 -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="card-title">
                            Income/Expense Entry
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="transaction-form" action="<?= base_url('transactions/add') ?>" method="post">
                            <div class="row gy-4">
                                
                                <!-- Transaction Type -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Transaction Type</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="transaction_type" id="transaction_type" required>
                                                <option value="">Select Type</option>
                                                <option value="expense">Expense</option>
                                                <option value="income">Income</option>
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
                                            <input type="date" name="transaction_date" class="form-control" 
                                                   value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Crop Status -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Crop Status</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="crop_status" id="crop_status" required>
                                                <option value="active" selected>Active</option>
                                                <option value="harvested">Harvested</option>
                                                <option value="completed">Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Category Type -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Category Type</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="category_type" id="category_type" required>
                                                <option value="">Select Category</option>
                                                <option value="crop">Crop</option>
                                                <!-- <option value="field">Field</option> -->
                                                <!-- <option value="loan">Loan</option> -->
                                                <option value="capital">Capital</option>
                                                <!-- <option value="misc">Miscellaneous</option> -->
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Crop/Field/Loan ID -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0" id="entity_label">Crop/Field/Loan</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="entity_id" id="entity_id" required>
                                                <option value="">Select</option>
                                                <!-- Dynamic options will be loaded based on category type -->
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Amount -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Amount (₹)</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" name="amount" class="form-control" 
                                                   placeholder="Enter Amount" step="0.01" min="0" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Nature of Expense/Income -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0" id="nature_label">Nature of Expense</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="nature_type" id="nature_type" required>
                                                <option value="">Select Type</option>
                                                <!-- Dynamic options will be loaded -->
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Expense/Income Category -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0" id="transaction_category_label">Expense Category</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="transaction_category" id="transaction_category" required>
                                                <option value="">Select Category</option>
                                                <!-- Dynamic options will be loaded -->
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- PO/INV Reference -->
                                <!-- <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">PO/INV Reference</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="reference_number" class="form-control" 
                                                   placeholder="Enter Reference Number">
                                        </div>
                                    </div>
                                </div> -->

                                <!-- Description -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-2">
                                            <label class="form-label mb-0">Description</label>
                                        </div>
                                        <div class="col-10">
                                            <textarea class="form-control" name="description" rows="3" 
                                                      placeholder="Enter transaction description" required></textarea>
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
                                            <select class="form-control" name="payment_mode" required>
                                                <option value="">Select Payment Mode</option>
                                                <option value="cash">Cash</option>
                                                <option value="bank_transfer">Bank Transfer</option>
                                                <option value="cheque">Cheque</option>
                                                <option value="upi">UPI</option>
                                                <option value="card">Card</option>
                                            </select>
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
                                            <select class="form-control" name="status" required>
                                                <option value="active">Active</option>
                                                <option value="completed">Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="float-end">
                                        <button type="submit" class="btn btn-success">Add Transaction</button>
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
<!-- jQuery 3.7.1 (Latest 3.x) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Or with integrity hash for security -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
$(document).ready(function() {
    // Transaction type change handler
    $('#transaction_type').change(function() {
        var transactionType = $(this).val();
        updateTransactionCategories(transactionType);
        updateEntityLabel(transactionType);
        updateNatureLabel(transactionType);
        loadNatureTypes(transactionType, $('#category_type').val());
    });

    // Category type change handler
    $('#category_type').change(function() {
        var categoryType = $(this).val();
        var transactionType = $('#transaction_type').val();
        loadEntities(categoryType);
        loadNatureTypes(transactionType, categoryType);
    });

    // Crop status change handler
    $('#crop_status').change(function() {
        loadEntities($('#category_type').val());
    });

    // Function to update transaction categories based on type
    function updateTransactionCategories(transactionType) {
        var categorySelect = $('#transaction_category');
        categorySelect.empty().append('<option value="">Select Category</option>');
        
        if (transactionType === 'expense') {
            $('#transaction_category_label').text('Expense Category');
            categorySelect.append('<option value="running">Running Expense</option>');
            categorySelect.append('<option value="capital">Capital Expense</option>');
            categorySelect.append('<option value="sales">Sales Expense</option>');
            categorySelect.append('<option value="loan_repay">Loan Repayment</option>');
            categorySelect.append('<option value="misc">Miscellaneous</option>');
        } else if (transactionType === 'income') {
            $('#transaction_category_label').text('Income Category');
            categorySelect.append('<option value="crop_sale">Crop Sales</option>');
            categorySelect.append('<option value="loan_income">Loan Income</option>');
            categorySelect.append('<option value="misc_income">Miscellaneous Income</option>');
            categorySelect.append('<option value="investment">Investment</option>');
        }
    }

    // Function to update entity label
    function updateEntityLabel(transactionType) {
        var label = $('#entity_label');
        if (transactionType === 'expense') {
            label.text('Expense For');
        } else if (transactionType === 'income') {
            label.text('Income From');
        }
    }

    // Function to update nature label
    function updateNatureLabel(transactionType) {
        var label = $('#nature_label');
        if (transactionType === 'expense') {
            label.text('Nature of Expense');
        } else if (transactionType === 'income') {
            label.text('Nature of Income');
        }
    }

    // Function to load nature types based on transaction and category type
    function loadNatureTypes(transactionType, categoryType) {
        var natureSelect = $('#nature_type');
        natureSelect.empty().append('<option value="">Select Type</option>');
        
        if (transactionType === 'expense') {
            if (categoryType === 'capital') {
                // Load capital expenses
                <?php foreach ($capital_expenses as $expense): ?>
                    natureSelect.append('<option value="capital_<?= $expense['capitalexpense_id'] ?>"><?= $expense['capital_expense_name'] ?></option>');
                <?php endforeach; ?>
            } else if (categoryType === 'crop' || categoryType === 'field') {
                // Load running expenses
                <?php foreach ($running_expenses as $expense): ?>
                    natureSelect.append('<option value="running_<?= $expense['runningexpense_id'] ?>"><?= $expense['running_expense_name'] ?></option>');
                <?php endforeach; ?>
            }
        } else if (transactionType === 'income') {
            // Load income types
            natureSelect.append('<option value="crop_income">Crop Income</option>');
            natureSelect.append('<option value="loan_income">Loan Income</option>');
            natureSelect.append('<option value="other_income">Other Income</option>');
        }
    }

    // Function to load entities based on category type
    function loadEntities(categoryType) {
        var entitySelect = $('#entity_id');
        entitySelect.empty().append('<option value="">Select</option>');
        
        var cropStatus = $('#crop_status').val();
        
        switch(categoryType) {
            case 'crop':
                // Load crops based on status
                <?php foreach ($crops as $crop): ?>
                    <?php 
                    // You'll need to modify your Crop_model to include status and completion date
                    // This is a simplified version
                    ?>
                    entitySelect.append('<option value="crop_<?= $crop['crop_id'] ?>"><?= $crop['crop_code'] ?> - <?= $crop['crop_name'] ?? '' ?></option>');
                <?php endforeach; ?>
                break;
            case 'field':
                // Load fields
                <?php foreach ($fields as $field): ?>
                    entitySelect.append('<option value="field_<?= $field['field_id'] ?>"><?= $field['field_name'] ?></option>');
                <?php endforeach; ?>
                break;
            case 'loan':
                // Load loans
                entitySelect.append('<option value="loan_1">Bank Loan - Active</option>');
                entitySelect.append('<option value="loan_2">Personal Loan</option>');
                break;
            case 'capital':
                // For capital expenses, show fields
                <?php foreach ($fields as $field): ?>
                    entitySelect.append('<option value="field_<?= $field['field_id'] ?>"><?= $field['field_name'] ?></option>');
                <?php endforeach; ?>
                break;
            case 'misc':
                entitySelect.append('<option value="misc_1">Office Expenses</option>');
                entitySelect.append('<option value="misc_2">Transportation</option>');
                entitySelect.append('<option value="misc_3">Utilities</option>');
                break;
        }
    }

    // Form submission handler
    $('#transaction-form').submit(function(e) {
        e.preventDefault();
        
        // Basic validation
        var amount = $('input[name="amount"]').val();
        if (amount <= 0) {
            alert('Please enter a valid amount');
            return false;
        }
        
        // If validation passes, submit the form
        this.submit();
    });

    // Initialize form state
    var initialTransactionType = $('#transaction_type').val();
    if (initialTransactionType) {
        updateTransactionCategories(initialTransactionType);
        updateEntityLabel(initialTransactionType);
        updateNatureLabel(initialTransactionType);
    }
});
</script>