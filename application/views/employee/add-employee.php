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
                        <form id="employee-form" action="<?= base_url('employee/add_new') ?>" method="post">
                            <div class="row gy-4">
                                <!-- Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="name" class="form-control" placeholder="Type Name">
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
                                            <input type="tel" name="mobile_number" class="form-control" placeholder="Mobile No" required
                                                pattern="[0-9]{10}" minlength="10" maxlength="10" title="Mobile number must be 10 digits">
                                        </div>
                                    </div>
                                </div>

                                <!-- Aadhar Number -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Aadhar Number</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" id="aadhar_number" name="aadhar_number" class="form-control"
                                                placeholder="Enter Aadhar Number"  pattern="^[2-9][0-9]{11}$" maxlength="12"
                                                required title="Aadhar number must be exactly 12 digits should not start with 0 or 1">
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
                                                    <option value="<?= $category['category_id'] ?>"><?= $category['category'] ?></option>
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
                                                    <option value="<?= $position['position_id'] ?>"><?= $position['position'] ?></option>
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
                                            <input type="number" name="salary" class="form-control" placeholder="Enter Salary" required>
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
                                                <option value="monthly">Monthly</option>
                                                <option value="weekly">Weekly</option>
                                                <option value="daily">Daily</option>
                                                <option value="lump-sum">Lump-sum</option>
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
                                            <span id="lblErrorJoinDate" class="error" style="color: red;"></span>
                                            <input type="date" class="form-control" name="joining_date" value='<?= date('Y-m-d') ?>' placeholder="Select Joining Date" required>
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
                                            <span id="lblErrorResignDate" class="error" style="color: red;"></span>
                                            <input type="date" class="form-control" name="resigning_date" placeholder="Select Resigning Date">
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
                                                <option value="1">Working</option>
                                                <option value="0">Quit</option>
                                            </select>
                                            <div class="invalid-feedback">
                                                Please enter Status.
                                            </div>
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
                                                <option value="">Select Payment mode</option>
                                                <?php foreach ($payment_modes as $payments): ?>
                                                    <option value="<?= $payments['payment_id'] ?>"><?= $payments['payment_mode'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label ">Address</label>
                                    <textarea class="form-control" name="address" rows="3" placeholder="Type Address" required></textarea>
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

<script>
    // function validateAadhar() {
    //     let aadharInput = document.getElementById("aadhar_number");
    //     let errorLabel = document.getElementById("lblErrorAadhar");

    //     if (aadharInput.value.length !== 12 || isNaN(aadharInput.value)) {
    //         errorLabel.innerHTML = "Aadhar number must be exactly 12 digits.";
    //         return false;
    //     } else {
    //         errorLabel.innerHTML = "";
    //         return true;
    //     }
    // }

    // // Prevent form submission if Aadhar is invalid
    // document.getElementById("employee-form").addEventListener("submit", function(event) {
    //     if (!validateAadhar()) {
    //         event.preventDefault(); // Stop form submission
    //         alert("Please enter a valid 12-digit Aadhar number.");
    //     }
    // });
</script>