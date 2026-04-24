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
                        <form id="updateForm" action="<?= base_url('employee_position/update') ?>" method="post">

                            <input type="hidden" name="id" value="<?= isset($position['position_id']) ? $position['position_id'] : '' ?>">

                            <div class="row gy-4">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <h6>Position Details</h6>
                                </div>

                                <!--Position -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label for="position" class="form-label">Position</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" name="position" id="position" value="<?= isset($position['position']) ? $position['position'] : '' ?>" placeholder="Enter position" required>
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