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
                        <form action="<?= base_url('yield_record/add_new') ?>" method="post">
                            <div class="row gy-4">

                                <!-- Crop Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Crop Code</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" name="crop_id" id="crop_id" required>
                                                <option value="">Select Crop Code</option>
                                                <?php foreach ($crops as $crop): ?>
                                                    <option value="<?= $crop['crop_id'] ?>"><?= $crop['crop_code'] ?> [<?= $crop['crop_name'] ?>]</option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="invalid-feedback">
                                                Please select the crop code.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Plant Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" class="form-control" id="plant_name" name="plant_name" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant variety code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Plant variety code</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" class="form-control" id="plant_variety_code" name="plant_variety_code" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Season -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Plant Season</label>
                                        </div>
                                        <div class="col-7">
                                            <input class="form-control" id="plant_season" name="plant_season" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Season Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Plant Season Code</label>
                                        </div>
                                        <div class="col-7">
                                            <input class="form-control" id="plant_season_code" name="plant_season_code" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Yield Quality -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Plant Yield Quality</label>
                                        </div>
                                        <div class="col-7">
                                            <select class="form-control" id="plant_yield_quality" name="plant_yield_quality" required>
                                                <option value="">Select</option>
                                                <!-- Options will be populated by JavaScript -->
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Yield Value -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Yield Value(kg)</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="number" name="plant_yield_value" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Yield Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label mb-0">Yield Date</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="date" name="date" class="form-control" value='<?= date('Y-m-d') ?>' required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="notes" class="form-label mb-0">Notes</label>
                                        </div>
                                        <div class="col-7">
                                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Enter your Notes"></textarea>
                                            <div class="invalid-feedback">
                                                Please enter your notes.
                                            </div>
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
        <!-- End::row-2 -->
    </div>
</div>
<!-- End::app-content -->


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