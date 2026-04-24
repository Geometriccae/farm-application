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
                        <form action="<?= base_url('plant_maintenance/save') ?>" method="post">
                            <div class="row gy-4">
                                <!-- Plant Name -->
                                <!-- <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Name</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" name="plant_id" id="plant_id" required>
                                                <option value="">-- Select Plant --</option>
                                                <?php foreach ($plants as $plant): ?>
                                                    <option value="<?= $plant['plant_id'] ?>" <?= isset($selected_plant) && $selected_plant['plant_id'] == $plant['plant_id'] ? 'selected' : '' ?>>
                                                        <?= $plant['plant_name'] ?> (<?= $plant['plant_code'] ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div> -->

                                <!-- Plant Name -->
                                <!-- <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Variety Code</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" name="variety_code" id="variety_code" required>
                                                <option value="">-- Select Variety --</option>
                                                <?php if (isset($selected_plant)): ?>
                                                    <option value="<?= $selected_plant['plant_variety_code'] ?>" selected>
                                                        <?= $selected_plant['plant_variety'] ?> (<?= $selected_plant['plant_variety_code'] ?>)
                                                    </option>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div> -->
                                <!-- Plant Name -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Name</label>
                                        </div>
                                        <div class="col-8">
                                            <?php if (isset($_GET['plant_id']) && !empty($_GET['plant_id'])): ?>
                                                <input type="hidden" name="plant_id" value="<?= htmlspecialchars($_GET['plant_id']) ?>">
                                                <input type="text" class="form-control"
                                                    value="<?= htmlspecialchars($this->Plant_model->get_plant_name($_GET['plant_id'])) ?>"
                                                    readonly>
                                            <?php else: ?>
                                                <select class="form-control" name="plant_id" id="plant_id" required>
                                                    <option value="">-- Select Plant --</option>
                                                    <?php foreach ($plants as $plant): ?>
                                                        <option value="<?= $plant['plant_id'] ?>">
                                                            <?= $plant['plant_name'] ?> (<?= $plant['plant_code'] ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Variety Code -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Variety Code</label>
                                        </div>
                                        <div class="col-8">
                                            <?php if (isset($_GET['variety_code'])): ?>
                                                <input type="text" name="variety_code" class="form-control" value="<?= htmlspecialchars($_GET['variety_code']) ?>" required readonly>
                                            <?php else: ?>
                                                <select class="form-control" name="variety_code" id="variety_code" required>
                                                    <option value="">-- Select Variety --</option>
                                                </select>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Task Name</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="task_name" class="form-control" required />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Interval days</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="number" name="interval_days" class="form-control" min="1" required />
                                        </div>
                                    </div>
                                </div>


                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Notes</label>
                                        </div>
                                        <div class="col-8">
                                            <textarea name="notes" class="form-control"></textarea>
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

        // If variety code is passed in URL, disable plant selection
        <?php if (isset($_GET['variety_code'])): ?>
            $('#plant_id').prop('disabled', true);
        <?php endif; ?>

        // When plant changes, update variety dropdown
        $('#plant_id').change(function() {
            var plant_id = $(this).val();
            var varietySelect = $('#variety_code');

            if (plant_id) {
                $.ajax({
                    url: '<?= base_url("plant/get_plant_details/") ?>' + plant_id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response && !response.error) {
                            varietySelect.empty();
                            varietySelect.append('<option value="">-- Select Variety --</option>');
                            varietySelect.append('<option value="' + response.plant_variety_code + '">' +
                                response.plant_variety + ' (' + response.plant_variety_code + ')</option>');
                        } else {
                            varietySelect.empty();
                            varietySelect.append('<option value="">-- Select Variety --</option>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        varietySelect.empty();
                        varietySelect.append('<option value="">-- Select Variety --</option>');
                    }
                });
            } else {
                varietySelect.empty();
                varietySelect.append('<option value="">-- Select Variety --</option>');
            }
        });
    });
</script>