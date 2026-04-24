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
                        <form action="<?= base_url('field/add_new') ?>" method="post">
                            <div class="row gy-4">

                                <!-- Field Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Field Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="field_name" id="field_name" class="form-control" placeholder="Enter field name" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Field Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Field Code</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="field_code" id="field_code" class="form-control" placeholder="Enter field code" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Field Extent -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Field Extent(Acre)</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" name="field_extent" id="field_extent" class="form-control" step="0.0001" min="0" max="999999.9999" placeholder="Enter field extent" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Field Description -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Field Description</label>
                                        </div>
                                        <div class="col-7">
                                            <textarea class="form-control" name="field_description" rows="3" placeholder="Type field description" required></textarea>
                                        </div>
                                    </div>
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
<!-- End::app-content -->