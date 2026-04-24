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
                        <form action="<?= base_url('crop/add_new') ?>" method="post">
                            <div class="row gy-4">

                                <!-- Plant Name (Dropdown from Plant DB) -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Crop</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="plant_id" name="plant_id" required>
                                                <option value="">Select Crop</option>
                                                <?php foreach ($plant as $p) { ?>
                                                    <option value="<?= $p['plant_id'] ?>"><?= $p['plant_name']  ?>- <?= $p['plant_variety_code']?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                 
                                <!-- Plant Yield Quality -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant code</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" id="plant_code" name="plant_code" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Variety (Auto-populated based on selected Plant) -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Variety</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" id="plant_variety" name="plant_variety" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Crop Yield Units (Auto-populated from Plant DB) -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant variety code</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" id="plant_variety_code" name="plant_variety_code" readonly>
                                        </div>
                                    </div>
                                </div>

                                 <!-- Yield Unit -->
                                 <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Yield Unit</label>
                                        </div>
                                        <div class="col-8">
                                            <input class="form-control" id="plant_yield_units" name="plant_yield_units">
                                        </div>
                                    </div>
                                </div>

                                  <!-- Field (From Field DB) -->
                                  <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Field</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="field_id" name="field_id" required>
                                            <option value="" selected disabled>Select Field</option>
                                                <?php foreach ($fields as $field) { ?>
                                                    <option value="<?= $field['field_id'] ?>"><?= $field['field_name'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="card-title d-flex align-items-center justify-content-between">
                                        <h6>Plant Variety Type:</h6>
                                    </div>
                                </div>

                                <!-- Plant Season -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Season</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="plant_season" name="plant_season"></select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Season Code</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="plant_season_code" name="plant_season_code"></select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Duration -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Duration</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="plant_duration" name="plant_duration"></select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Yield per Season -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Yield Per Season</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="plant_yield_per_season" name="plant_yield_per_season"></select>
                                        </div>
                                    </div>
                                </div>


                                <!-- Crop Start Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Crop Start Date</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="date" id="crop_start_date" name="crop_start_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Expected End Date (Auto-calculated) -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Expected End Date</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="date" id="expected_end_date" name="expected_end_date" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Crop End Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Crop End Date</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="date" name="crop_end_date" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <!-- Crop Status (Active, Completed) -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Crop Status</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" name="crop_status" required>
                                                <option value="Active">Active</option>
                                                <option value="Completed">Completed</option>
                                            </select>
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
 
<script>
    $(document).ready(function() {
        // 1. AJAX Plant Details Fetch
        $("#plant_id").change(function() {
            let plantId = $(this).val();

            if (plantId) {
                $.ajax({
                    url: "<?= base_url('crop/get_plant_details_ajax') ?>",
                    type: "POST",
                    data: {
                        plant_id: plantId
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            // Set basic fields
                            $("#plant_variety").val(response.plant_variety);
                            $("#plant_code").val(response.plant_code);
                            $("#plant_variety_code").val(response.plant_variety_code);
                            $("#plant_yield_units").val(response.plant_yield_units);

                            // Parse and handle plant_variety_type JSON
                            const varietyType = response.plant_variety_type;

                            // Populate season dropdown and set up change event
                            populateDropdown("plant_season", varietyType.plant_season);

                            // Initialize other dropdowns based on first index (0)
                            updateDependentFields(0, varietyType);

                            // When season changes, update other fields accordingly
                            $("#plant_season").off('change').on('change', function() {
                                const selectedIndex = $(this).prop('selectedIndex');
                                updateDependentFields(selectedIndex, varietyType);
                                calculateExpectedEndDate();
                            });

                            calculateExpectedEndDate();
                        } else {
                            clearAllFields();
                        }
                    }
                });
            } else {
                clearAllFields();
            }
        });

        // 2. Expected End Date Calculation
        $(document).on("change", "#crop_start_date, #plant_duration", calculateExpectedEndDate);

        // Helper Functions
        function populateDropdown(id, options, selectedValue = '') {
            const $select = $("#" + id);
            $select.empty();

            if (Array.isArray(options)) {
                options.forEach(option => {
                    $select.append(new Option(option, option));
                });
            } else {
                $select.append(new Option(options, options));
            }

            if (selectedValue) {
                $select.val(selectedValue);
            }
        }

        function updateDependentFields(index, varietyType) {
            // Ensure index is within bounds
            index = Math.max(0, Math.min(index, varietyType.plant_season.length - 1));

            // Update all fields based on the selected index
            populateDropdown("plant_season_code", varietyType.plant_season_code[index]);
            populateDropdown("plant_duration", varietyType.plant_duration[index]);
            populateDropdown("plant_yield_per_season", varietyType.plant_yield_per_season[index]);
           
           
        }

        function calculateExpectedEndDate() {
            const startDate = $("#crop_start_date").val();
            const duration = parseInt($("#plant_duration").val()) || 0;

            if (startDate && duration > 0) {
                const endDate = new Date(startDate);
                endDate.setDate(endDate.getDate() + duration);
                $("#expected_end_date").val(endDate.toISOString().split('T')[0]);
            } else {
                $("#expected_end_date").val('');
            }
        }

        function clearAllFields() {
            $("#plant_variety, #plant_code, #plant_variety_code").val('');
            $("#plant_season, #plant_season_code, #plant_duration").empty();
            $("#plant_yield_per_season, #plant_yield_units").empty();
            $("#expected_end_date").val('');
        }
    });
</script>