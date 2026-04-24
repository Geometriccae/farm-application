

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
                        <!-- Plant selection form -->
                        <form method="get" action="<?= base_url('plant_maintenance') ?>" class="mb-4">
                            <div class="row">
                                <div class="col-md-5">
                                    <label class="form-label">Select Plant</label>
                                    <select class="form-control" name="plant_id" id="plant_id" required>
                                        <option value="">-- Select Plant --</option>
                                        <?php foreach ($plants as $plant): ?>
                                            <option value="<?= $plant['plant_id'] ?>" <?= isset($selected_plant) && $selected_plant['plant_id'] == $plant['plant_id'] ? 'selected' : '' ?>>
                                                <?= $plant['plant_name'] ?> (<?= $plant['plant_code'] ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">Select Variety</label>
                                    <select class="form-control" name="variety_code" id="variety_code" required>
                                        <option value="">-- Select Variety --</option>
                                        <?php if (isset($selected_plant)): ?>
                                            <option value="<?= $selected_plant['plant_variety_code'] ?>" selected>
                                                <?= $selected_plant['plant_variety'] ?> (<?= $selected_plant['plant_variety_code'] ?>)
                                            </option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary">View Tasks</button>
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
    // When plant changes, update variety dropdown
    $('#plant_id').change(function() {
        var plant_id = $(this).val();
        var varietySelect = $('#variety_code');
        
        if(plant_id) {
            $.ajax({
                url: '<?= base_url("plant/get_plant_details/") ?>' + plant_id,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if(response && !response.error) {
                        varietySelect.empty();
                        varietySelect.append('<option value="">-- Select Variety --</option>');
                        varietySelect.append('<option value="' + response.plant_variety_code + '" selected>' + 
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