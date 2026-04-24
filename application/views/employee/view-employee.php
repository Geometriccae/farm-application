<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Employee Profile Header -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">Employee Profile</h5>
                        </div>
                        <div>
                            <span class="badge bg-<?= ($employee['job_status'] == 1) ? 'success' : 'danger' ?>">
                                <?= ucfirst($employee['job_status']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <span class="avatar avatar-xxl bg-primary avatar-rounded">
                                            <?= substr($employee['name'], 0, 1) ?>
                                        </span>
                                    </div>
                                    <div>
                                        <h4 class="mb-1"><?= $employee['name'] ?></h4>
                                        <p class="mb-1 text-muted">
                                            <i class="ri-briefcase-line me-1"></i> <?= $employee['position'] ?>
                                        </p>
                                        <p class="mb-1 text-muted">
                                            <i class="ri-building-line me-1"></i> <?= $employee['category'] ?>
                                        </p>
                                        <p class="mb-0 text-muted">
                                            <i class="ri-id-card-line me-1"></i> <?= $employee['employee_code'] ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold fs-14">Salary</span>
                                    <span class="fs-18 fw-bold">₹<?= number_format($employee['salary'], 2) ?></span>
                                    <small class="text-muted"><?= ucfirst($employee['salary_period']) ?> basis</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column - Employee Details -->
            <div class="col-xl-4">
                <div class="card custom-card">
                    <div class="card-header">
                        <h5 class="card-title">Personal Details</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="list-item py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm bg-dark avatar-rounded me-2">
                                        <i class="ri-phone-line"></i>
                                    </span>
                                    <div>
                                        <p class="mb-0 fw-semibold">Mobile</p>
                                        <p class="mb-0 text-muted"><?= $employee['mobile_number'] ?></p>
                                    </div>
                                </div>
                            </li>
                            <li class="list-item py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm bg-dark avatar-rounded me-2">
                                        <i class="ri-map-pin-line"></i>
                                    </span>
                                    <div>
                                        <p class="mb-0 fw-semibold">Address</p>
                                        <p class="mb-0 text-muted"><?= $employee['address'] ?></p>
                                    </div>
                                </div>
                            </li>
                            <li class="list-item py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm bg-dark avatar-rounded me-2">
                                        <i class="ri-fingerprint-line"></i>
                                    </span>
                                    <div>
                                        <p class="mb-0 fw-semibold">Aadhaar</p>
                                        <p class="mb-0 text-muted"><?= $employee['aadhar_number'] ?></p>
                                    </div>
                                </div>
                            </li>
                            <li class="list-item py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <span class="avatar avatar-sm bg-dark avatar-rounded me-2">
                                        <i class="ri-calendar-line"></i>
                                    </span>
                                    <div>
                                        <p class="mb-0 fw-semibold">Joining Date</p>
                                        <p class="mb-0 text-muted"><?= date('d M Y', strtotime($employee['joining_date'])) ?></p>
                                    </div>
                                </div>
                            </li>
                            <?php if (!empty($employee['resigning_date'])): ?>
                                <li class="list-item py-2">
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-sm bg-dark avatar-rounded me-2">
                                            <i class="ri-logout-circle-line"></i>
                                        </span>
                                        <div>
                                            <p class="mb-0 fw-semibold">Resigning Date</p>
                                            <p class="mb-0 text-muted">
                                                <?php
                                                if (!empty($employee['resigning_date']) && $employee['resigning_date'] != '0000-00-00') {
                                                    echo date('d M Y', strtotime($employee['resigning_date']));
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="card custom-card mt-3">
                    <div class="card-header">
                        <h5 class="card-title">Payment Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="avatar avatar-sm bg-primary-transparent avatar-rounded me-2">
                                <i class="ri-bank-card-line"></i>
                            </span>
                            <div>
                                <p class="mb-0 fw-semibold">Payment Mode</p>
                                <p class="mb-0 text-muted"><?= ucfirst($employee['payment_mode']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Bank Accounts -->
            <div class="col-xl-8">
                <div class="card custom-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Bank Accounts</h5>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addBankModal">
                            <i class="ri-add-line me-1"></i> Add Account
                        </button>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($bank_accounts)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Bank Name</th>
                                            <th>Account Number</th>
                                            <th>IFSC Code</th>
                                            <th>Account Holder</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($bank_accounts as $account): ?>
                                            <tr>
                                                <td><?= $account['bank_name'] ?></td>
                                                <td><?= $account['account_number'] ?></td>
                                                <td><?= $account['ifsc_code'] ?></td>
                                                <td><?= $account['name'] ?></td>
                                                <td>
                                                    <div class="btn-list">
                                                        <button class="btn btn-sm btn-icon btn-info edit-bank"
                                                            data-id="<?= $account['bank_id'] ?>"
                                                            data-bank="<?= htmlspecialchars(json_encode($account), ENT_QUOTES, 'UTF-8') ?>">
                                                            <i class="ri-edit-line"></i>
                                                        </button>
                                                        <a href="<?= base_url('employee_bank_details/delete/' . $account['bank_id']) ?>"
                                                            class="btn btn-sm btn-icon btn-danger"
                                                            onclick="return confirm('Are you sure you want to delete this account?')">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div class="avatar avatar-xl bg-light text-muted mb-3">
                                    <i class="ri-bank-line"></i>
                                </div>
                                <h5 class="mb-1">No Bank Accounts Found</h5>
                                <p class="text-muted">Add bank accounts to manage employee payments</p>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBankModal">
                                    <i class="ri-add-line me-1"></i> Add First Account
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End::app-content -->

<!-- Add Bank Account Modal -->
<div class="modal fade" id="addBankModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Add Bank Account</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('employee_bank_details/add_new') ?>" method="post">
                <input type="hidden" name="employee_id" value="<?= $employee['employee_id'] ?>">
                <div class="modal-body">
                    <div class="row gy-3">
                        <div class="col-xl-12">
                            <label class="form-label">Bank Name</label>
                            <input type="text" class="form-control" name="bank_name" placeholder="Enter bank name" required>
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Account Number</label>
                            <input type="text" class="form-control" name="account_number" placeholder="Enter account number" required>
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">IFSC Code</label>
                            <input type="text" class="form-control" name="ifsc_code" placeholder="Enter IFSC code" required>
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Account Holder Name</label>
                            <input type="text" class="form-control" name="name" value="<?= $employee['name'] ?>" required>
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="Enter any additional notes"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Bank Account Modal -->
<div class="modal fade" id="editBankModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Edit Bank Account</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('employee_bank_details/update') ?>" method="post">
                <input type="hidden" name="id" id="edit_bank_id">
                <input type="hidden" name="employee_id" value="<?= $employee['employee_id'] ?>"><!-- Add this hidden field -->
                <div class="modal-body">
                    <div class="row gy-3">

                        <div class="col-xl-12">
                            <label class="form-label">Bank Name</label>
                            <input type="text" class="form-control" name="bank_name" id="edit_bank_name" required>
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Account Number</label>
                            <input type="text" class="form-control" name="account_number" id="edit_account_number" required>
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">IFSC Code</label>
                            <input type="text" class="form-control" name="ifsc_code" id="edit_ifsc_code" required>
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Account Holder Name</label>
                            <input type="text" class="form-control" name="name" id="edit_account_holder" required>
                        </div>
                        <div class="col-xl-12">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" id="edit_notes" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Handle edit button clicks
    document.querySelectorAll('.edit-bank').forEach(button => {
        button.addEventListener('click', function() {
            const bankData = JSON.parse(this.getAttribute('data-bank'));
            document.getElementById('edit_bank_id').value = bankData.bank_id;
            document.getElementById('edit_bank_name').value = bankData.bank_name;
            document.getElementById('edit_account_number').value = bankData.account_number;
            document.getElementById('edit_ifsc_code').value = bankData.ifsc_code;
            document.getElementById('edit_account_holder').value = bankData.name;
            document.getElementById('edit_notes').value = bankData.notes || '';

            var editModal = new bootstrap.Modal(document.getElementById('editBankModal'));
            editModal.show();
        });
    });
</script>