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
                        <form id="updateForm" action="<?= base_url('yield_record/update') ?>" method="post" class="row gy-4">
                            <!-- Hidden Field for ID -->
                            <input type="hidden" name="id" value="<?php echo $yield['yield_id']; ?>">
                            <!-- Crop Code -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="crop_id" class="form-label">Crop Code</label>
                                <select class="form-control" name="crop_id" id="crop_id" required>
                                    <option value="">Select Crop Code</option>

                                    <?php foreach ($crops as $crop): ?>
                                        <option value="<?= $crop['crop_id'] ?>" <?= (isset($yield['crop_id']) && $yield['crop_id'] == $crop['crop_id']) ? "selected" : "" ?>>
                                            <?= $crop['crop_code'] ?> [<?= $crop['plant_variety_code'] ?>]
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="invalid-feedback">
                                    Please select the crop code.
                                </div>
                            </div>

                            <!-- Crop Yield Units (Auto-populated from Plant DB) -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label class="form-label">Plant Name</label>
                                <input type="text" class="form-control" id="plant_name" name="plant_name" readonly>
                            </div>
                            <!-- Crop Yield Units (Auto-populated from Plant DB) -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label class="form-label">Plant variety code</label>
                                <input type="text" class="form-control" id="plant_variety_code" name="plant_variety_code" readonly>
                            </div>

                            <!-- Plant Season -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label class="form-label">Plant Season</label>
                                <input class="form-control" id="plant_season" name="plant_season"></select>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label class="form-label">Plant Season Code</label>
                                <input class="form-control" id="plant_season_code" name="plant_season_code"></select>
                            </div>

                            <!-- Plant Yield Quality -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label class="form-label">Plant Yield Quality</label>
                                <select class="form-control" id="plant_yield_quality" name="plant_yield_quality" required>
                                    <option value="">Select</option>
                                    <!-- Options will be populated by JavaScript -->
                                </select>
                            </div>

                            <!-- Yield Value -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label class="form-label">Yield Value(kg)</label>
                                <input type="number" name="plant_yield_value" class="form-control" required>
                            </div>

                            <!-- Date -->
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                <label for="date" class="form-label">Yield Date</label>
                                <input type="date" class="form-control" name="date" id="date" value="<?php echo $yield['date']; ?>" required>
                                <div class="invalid-feedback">
                                    Please enter the date.
                                </div>
                            </div>

                            <!-- Notes -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" name="notes" id="notes" rows="3"><?php echo $yield['notes']; ?></textarea>
                                <div class="invalid-feedback">
                                    Please enter your notes.
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <div class="float-end">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#update_modal">Update</button>                                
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

<!-- dynamically fetch the plant yield quality based on crop code -->
<script>
    $(document).ready(function() {
        $("#crop_id").change(function() {
            let cropId = $(this).val();

            if (cropId) {
                $.ajax({
                    url: "<?= base_url('yield_record/get_crops_details_ajax') ?>",
                    type: "POST",
                    data: {
                        crop_id: cropId
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status === "success") {
                            $("#plant_name").val(response.crop_name);
                            $("#plant_season").val(response.plant_season);
                            $("#plant_variety_code").val(response.plant_variety_code);
                            $("#plant_season_code").val(response.plant_season_code);

                            // Clear existing options
                            $("#plant_yield_quality").empty();

                            // Add default option
                            $("#plant_yield_quality").append('<option value="">Select</option>');

                            // Add each quality option
                            $.each(response.plant_yield_quality, function(index, quality) {
                                $("#plant_yield_quality").append(
                                    $('<option>', {
                                        value: quality,
                                        text: quality
                                    })
                                );
                            });
                        } else {
                            alert(response.message);
                            $("#plant_yield_quality").empty().append('<option value="">Select</option>');
                        }
                    },
                    error: function() {
                        alert("Error fetching data!");
                        $("#plant_yield_quality").empty().append('<option value="">Select</option>');
                    }
                });
            } else {
                $("#plant_yield_quality").empty().append('<option value="">Select</option>');
            }
        });
    });
</script>