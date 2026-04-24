<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Start::row-2 -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="card-title">
                            Edit Maintenance Task
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= site_url('plant_maintenance/update/' . $maintenance->id) ?>" method="post">
                            <div class="row gy-4">
                                <!-- Plant Name -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Plant Name</label>
                                        </div>
                                        <div class="col-8">
                                            <select class="form-control" name="plant_id" id="plant_id" required>
                                                <option value="">-- Select Plant --</option>
                                                <?php foreach ($plants as $plant): ?>
                                                    <option value="<?= $plant['plant_id'] ?>" <?= ($plant['plant_id'] == $maintenance->plant_id) ? 'selected' : '' ?>>
                                                        <?= $plant['plant_name'] ?> (<?= $plant['plant_code'] ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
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
                                            <input type="text" name="variety_code" class="form-control" value="<?= $maintenance->variety_code ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Task Name -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Task Name</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="task_name" class="form-control" value="<?= $maintenance->task_name ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Interval Days -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Interval days</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="number" name="interval_days" class="form-control" min="1" value="<?= $maintenance->interval_days ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Notes</label>
                                        </div>
                                        <div class="col-8">
                                            <textarea name="notes" class="form-control"><?= $maintenance->notes ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="float-end">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <a href="<?= site_url('plant_maintenance') ?>" class="btn btn-light ms-2">Cancel</a>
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
        // When plant changes, update variety dropdown (same as in add form)
        $('#plant_id').change(function() {
            var plant_id = $(this).val();
            var varietyInput = $('input[name="variety_code"]');

            if (plant_id) {
                $.ajax({
                    url: '<?= base_url("plant/get_plant_details/") ?>' + plant_id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response && !response.error) {
                            varietyInput.val(response.plant_variety_code);
                        } else {
                            varietyInput.val('');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        varietyInput.val('');
                    }
                });
            } else {
                varietyInput.val('');
            }
        });
    });
</script>