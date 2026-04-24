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
                        <form id="updateForm" action="<?= base_url('field/update') ?>" method="post">
                            <input type="hidden" name="id" value="<?= isset($field['field_id']) ? $field['field_id'] : '' ?>">

                            <div class="row gy-4">

                                <!-- Field Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="field_name" class="form-label mb-0">Field Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" class="form-control" name="field_name" id="field_name"
                                                value="<?= isset($field['field_name']) ? $field['field_name'] : '' ?>"
                                                placeholder="Enter Field Name" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Field Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="field_code" class="form-label mb-0">Field Code</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" class="form-control" name="field_code" id="field_code"
                                                value="<?= isset($field['field_code']) ? $field['field_code'] : '' ?>"
                                                placeholder="Enter Field Code" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Field Extent (Acres) -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="field_extent" class="form-label mb-0">Field Extent (Acre)</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" class="form-control" name="field_extent" id="field_extent"
                                                step="0.0001" min="0" max="999999.9999"
                                                value="<?= isset($field['field_extent']) ? $field['field_extent'] : '' ?>"
                                                placeholder="Enter Field Extent" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Field Description -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="field_description" class="form-label mb-0">Field Description</label>
                                        </div>
                                        <div class="col-7">
                                            <textarea class="form-control" name="field_description" id="field_description"
                                                rows="3" placeholder="Enter Field Description" required><?=isset($field['field_description']) ? $field['field_description'] : '' ?></textarea>
                                                                                                        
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