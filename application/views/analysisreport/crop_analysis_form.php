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
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-primary btn-sm" href="<?= base_url('crop_analysis/common_report') ?>">
                                <i class="ri-file-list-2-line align-middle me-1"></i> Common Report
                            </a>
                        </div>
                    </div>

                     <!-- <div class="text-end m-3">
                        <a class="btn btn-primary" href="<?= base_url('crop_analysis/common_report') ?>">common report</a>
                    </div> 
                     -->

                    <div class="card-body">
                        <form action="<?= base_url('crop_analysis/crop_analysis_report') ?>" method="post">
                            <div class="row gy-4">
                                <!-- Crop Name (Dropdown from crops table) -->
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                              
                                    <label class="form-label ri-plant-line">Crop Name</label>
                                    <select class="form-control" name="crop_name" id="crop_name" required>
                                        <option value="">Select Crop</option>
                                        <?php foreach ($crops as $crop): ?>
                                            <option value="<?= $crop['plant_name'] ?>"><?= $crop['plant_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Plant Variety Code (Dynamically populated) -->
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label ri-barcode-line">Plant Variety Code</label>
                                    <select class="form-control" name="plant_variety_code" id="plant_variety_code" required>
                                        <option value="">Select Crop First</option>
                                    </select>
                                </div>
                                
                                <!-- Submit Button -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="float-end">
                                        <button type="submit" class="btn btn-success">Submit</button>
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
        // Get variety on crop change
        $('#crop_name').on('change', function() {
            const crop = $(this).val();
            if (!crop) {
                $('#plant_variety_code').html('<option value="">Select Crop First</option>');
                return;
            }

            $.post("<?= base_url('crop_analysis/get_varieties') ?>", {
                crop_name: crop
            }, function(data) {
                let options = '<option value="">Select Variety</option>';
                if (data && data.length > 0) {
                    data.forEach(function(variety) {
                        options += `<option value="${variety.plant_variety_code}">${variety.plant_variety_code}</option>`;
                    });
                } else {
                    options += '<option value="">No varieties found</option>';
                }
                $('#plant_variety_code').html(options);
            }, 'json').fail(function() {
                $('#plant_variety_code').html('<option value="">Error loading varieties</option>');
            });
        });
    });
</script>