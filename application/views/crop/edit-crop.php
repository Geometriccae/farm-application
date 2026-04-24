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
                        <form id="updateForm" action="<?= base_url('crop/update') ?>" method="post">
                            <input type="hidden" name="id" value="<?= $row['crop_id'] ?? '' ?>">

                            <div class="row gy-4">

                                <!-- Plant Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Name</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="plant_id" name="plant_id" required>
                                                <option value="">Select Crop</option>
                                                <?php foreach ($plant as $p) { ?>
                                                    <option value="<?= $p['plant_id'] ?>" <?= ($row['plant_id'] == $p['plant_id']) ? 'selected' : '' ?>><?= $p['plant_name'] ?>-<?= $p['plant_variety_code'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Code</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" id="plant_code" name="plant_code" value="<?= $row['plant_code'] ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Variety -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Variety</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" id="plant_variety" name="plant_variety" value="<?= $row['plant_variety'] ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Variety Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Variety Code</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" id="plant_variety_code" name="plant_variety_code" value="<?= $row['plant_variety_code'] ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <!-- Yield Unit -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Yield Unit</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" id="plant_yield_units" name="plant_yield_units" value="<?= $row['plant_yield_units'] ?>">
                                        </div>
                                    </div>
                                </div>

                                <!-- Field -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Field</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="field_id" name="field_id" required>
                                                <option value="">Select Field</option>
                                                <?php foreach ($fields as $field) { ?>
                                                    <option value="<?= $field['field_id'] ?>" <?= ($row['field_id'] == $field['field_id']) ? 'selected' : '' ?>><?= $field['field_name'] ?></option>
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
                                            <select class="form-control" id="plant_season" name="plant_season">
                                                <option value="<?= $row['plant_season'] ?>"><?= $row['plant_season'] ?></option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Season Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Season Code</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="plant_season_code" name="plant_season_code">
                                                <option value="<?= $row['plant_season_code'] ?>"><?= $row['plant_season_code'] ?></option>
                                            </select>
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
                                            <select class="form-control" id="plant_duration" name="plant_duration">
                                                <option value="<?= $row['plant_duration'] ?>"><?= $row['plant_duration'] ?></option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Yield Per Season -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Yield Per Season</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" id="plant_yield_per_season" name="plant_yield_per_season">
                                                <option value="<?= $row['plant_yield_per_season'] ?>"><?= $row['plant_yield_per_season'] ?></option>
                                            </select>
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
                                            <input type="date" name="crop_start_date" class="form-control" value="<?= $row['start_date'] ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Expected End Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Expected End Date</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="date" id="expected_end_date" name="expected_end_date" class="form-control" value="<?= $row['expected_end_date'] ?>" readonly>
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
                                            <input type="date" name="crop_end_date" class="form-control" value="<?= $row['end_date'] ?>">
                                        </div>
                                    </div>
                                </div>

                                <!-- Crop Status -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Crop Status</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" name="crop_status" required>
                                                <option value="Active" <?= ($row['status'] == 'Active') ? 'selected' : '' ?>>Active</option>
                                                <option value="Completed" <?= ($row['status'] == 'Completed') ? 'selected' : '' ?>>Completed</option>
                                            </select>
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


            // Handle plant_yield_quality which is a nested array
            // if (varietyType.plant_yield_quality && varietyType.plant_yield_quality[index]) {
            //     populateDropdown("plant_yield_quality", varietyType.plant_yield_quality[index]);
            // } else {
            //     $("#plant_yield_quality").empty();
            // }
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
            $("#plant_yield_per_season, #plant_yield_units, #plant_yield_quality").empty();
            $("#expected_end_date").val('');
        }
    });
</script>