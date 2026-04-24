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
                        <form id="updateForm" action="<?= base_url('income_entry/update') ?>" method="post">

                            <input type="hidden" name="id" value="<?= isset($income['id']) ? $income['id'] : '' ?>">

                            <div class="row gy-4">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <h6>Position Details</h6>
                                </div>

                                 <!-- Crop Name -->
                                 <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Crop Name</label>
                                    <select name="crop_id" class="form-control" required>
                                        <option value="">Select Crop</option>
                                        <?php foreach ($crops as $crop): ?>
                                            <option value="<?= $crop['crop_id'] ?>" <?= ($crop['crop_id'] == $income['crop_id']) ? 'selected' : '' ?>>
                                                <?= $crop['crop_code'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Nature of Income -->
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Nature of Income</label>
                                    <input type="text" name="nature_of_income" class="form-control" value="<?= $income['nature_of_income'] ?>" required>
                                </div>

                                 <!-- Amount -->
                                 <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Amount</label>
                                    <input type="number" name="amount" class="form-control" value="<?= $income['amount'] ?>" required>
                                </div>

                                  <!-- Date -->
                                  <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Date</label>
                                    <input type="date" class="form-control" name="date" value="<?= $income['date'] ?>" required>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" class="form-control"><?= $income['notes'] ?></textarea>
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


<!--  -->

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
