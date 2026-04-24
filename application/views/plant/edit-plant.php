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
                        <form id="updateForm" action="<?= base_url('plant/update') ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $plant['plant_id'] ?>">

                            <div class="row gy-4">
                                <!-- Basic Plant Info (unchanged) -->
                                <!-- Plant Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Name</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="plant_name" class="form-control"
                                                value="<?= html_escape($plant['plant_name']) ?>" placeholder="Enter Plant" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Code</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="plant_code" class="form-control"
                                                value="<?= html_escape($plant['plant_code']) ?>" placeholder="e.g. Pumpkin -> PMK" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Variety -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Variety</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="plant_variety" class="form-control"
                                                value="<?= html_escape($plant['plant_variety']) ?>" placeholder="Enter plant variety e.g. Seam Red C" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Variety Code -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Variety Code</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="plant_variety_code" class="form-control"
                                                value="<?= html_escape($plant['plant_variety_code']) ?>" placeholder="Enter variety code e.g SRC1" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Yield Units -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Yield Units</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="plant_yield_units" class="form-control"
                                                value="<?= html_escape($plant['plant_yield_units']) ?>"
                                                placeholder="Enter yield units" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Yield quality -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Yield Quality</label>
                                        </div>
                                        <div class="col-8">
                                            <div class="yield-quality-group">
                                                <?php foreach ($plant_yield_qualities as $index => $quality): ?>
                                                    <div class="input-group mb-2">
                                                        <input class="form-control" name="plant_yield_quality[]" placeholder="Enter Plant Yield Quality" value="<?= html_escape($quality) ?>" required>
                                                        <?php if ($index === 0): ?>
                                                            <button type="button" class="btn btn-outline-success add-yield-quality">
                                                                <i class="las la-plus"></i>
                                                            </button>
                                                        <?php else: ?>
                                                            <button type="button" class="btn btn-outline-danger remove-yield-quality">
                                                                <i class="las la-minus"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Variety Type Header -->
                                <div class="col-12">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h5 class="mb-0">Plant Variety Types:</h5>
                                        <button type="button" class="btn btn-outline-primary" id="addPlant">
                                            <i class="las la-plus"></i> Add Variety Type
                                        </button>
                                    </div>
                                </div>

                                <!-- Plant Variety Type Container - Now in a flex row that wraps -->
                                <div id="plant-container" class="col-12 d-flex flex-wrap">
                                    <?php for ($i = 0; $i < count($plant_variety_data['plant_season']); $i++): ?>
                                        <div class="plant-form mb-4 border border-info p-3 rounded me-3" style="flex: 0 0 calc(50% - 1rem); min-width: 300px;">
                                            <?php if ($i > 0): ?>
                                                <div class="text-end mb-2">
                                                    <button type="button" class="btn btn-sm btn-outline-danger remove-plant">
                                                        <i class="bi bi-trash"></i> Remove
                                                    </button>
                                                </div>
                                            <?php endif; ?>

                                            <!-- Plant Season -->
                                            <div class="mb-2">
                                                <div class="row align-items-center">
                                                    <div class="col-5">
                                                        <label class="form-label mb-0">Plant Season</label>
                                                    </div>
                                                    <div class="col-7">
                                                        <input type="text" name="plant_season[]" class="form-control"
                                                            placeholder="e.g Apr to June"
                                                            value="<?= html_escape($plant_variety_data['plant_season'][$i] ?? '') ?>" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Plant Season code-->
                                            <div class="mb-2">
                                                <div class="row align-items-center">
                                                    <div class="col-5">
                                                        <label class="form-label mb-0">Season Code</label>
                                                    </div>
                                                    <div class="col-7">
                                                        <input type="text" name="plant_season_code[]" class="form-control"
                                                            placeholder="e.g. 01"
                                                            value="<?= html_escape($plant_variety_data['plant_season_code'][$i] ?? '') ?>" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Plant Season duration -->
                                            <div class="mb-2">
                                                <div class="row align-items-center">
                                                    <div class="col-5">
                                                        <label class="form-label mb-0">Duration (Days)</label>
                                                    </div>
                                                    <div class="col-7">
                                                        <input type="number" name="plant_duration[]" class="form-control"
                                                            placeholder="Enter days"
                                                            value="<?= html_escape($plant_variety_data['plant_duration'][$i] ?? '') ?>" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Plant yield per season -->
                                            <div class="mb-2">
                                                <div class="row align-items-center">
                                                    <div class="col-5">
                                                        <label class="form-label mb-0">Yield/Season</label>
                                                    </div>
                                                    <div class="col-7">
                                                        <input type="number" name="plant_yield_per_season[]" class="form-control"
                                                            placeholder="Enter yield"
                                                            value="<?= html_escape($plant_variety_data['plant_yield_per_season'][$i] ?? '') ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endfor; ?>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Notes</label>
                                        </div>
                                        <div class="col-8">
                                            <textarea name="notes" class="form-control" placeholder="Enter Notes" rows="2"><?= html_escape($plant['notes']) ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <div class="float-end mt-3">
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

<!-- <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#update_modal">Update</button> -->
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
        // Handle adding new plant variety forms
        $('#addPlant').click(function() {
            var plantForm = `
        <div class="plant-form mb-4 border border-info p-3 rounded me-3" style="flex: 0 0 calc(50% - 1rem); min-width: 300px;">
            <div class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger m-2 remove-plant"><i class="bi bi-trash"></i>Remove</button>
                </div>
            <div class=" gy-4">
                <!-- Plant Season -->
                <div class="mb-2">
                                                <div class="row align-items-center">
                                                    <div class="col-5">
                                                        <label class="form-label mb-0">Plant Season</label>
                                                    </div>
                                                    <div class="col-7">
                                                        <input type="text" name="plant_season[]" class="form-control" placeholder="Enter season e.g Apr to June" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Plant Season code-->
                                            <div class="mb-2">
                                                <div class="row align-items-center">
                                                    <div class="col-5">
                                                        <label class="form-label mb-0">Plant Season Code</label>
                                                    </div>
                                                    <div class="col-7">
                                                        <input type="text" name="plant_season_code[]" class="form-control" placeholder="Enter season code e.g. 01" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Plant Season duration -->
                                            <div class="mb-2">
                                                <div class="row align-items-center">
                                                    <div class="col-5">
                                                        <label class="form-label mb-0">Plant Duration</label>
                                                    </div>
                                                    <div class="col-7">
                                                        <input type="number" name="plant_duration[]" class="form-control" placeholder="Enter duration days" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Plant yield per season -->
                                            <div class="mb-2">
                                                <div class="row align-items-center">
                                                    <div class="col-5">
                                                        <label class="form-label mb-0">Plant Yield Per Season</label>
                                                    </div>
                                                    <div class="col-7">
                                                        <input type="number" name="plant_yield_per_season[]" class="form-control" placeholder="Enter yield per season" required>
                                                    </div>
                                                </div>
                                            </div>
            </div>
             
        </div>`;
            $('#plant-container').append(plantForm);
        });

        // Handle removing plant forms
        // Handle removing plant forms
        $(document).on('click', '.remove-plant', function() {
            $(this).closest('.plant-form').remove();
        });

        // Handle adding new Plant Yield Quality fields
        $(document).on('click', '.add-yield-quality', function() {
            var varietyIndex = $(this).data('variety-index');
            const newField = `
        <div class="input-group mb-2">
            <input class="form-control" name="plant_yield_quality[${varietyIndex}][]" 
                placeholder="Enter Plant Yield Quality" required>
            <button type="button" class="btn btn-outline-danger remove-yield-quality">
                <i class="las la-minus"></i>
            </button>
        </div>`;
            $(this).before(newField);
        });

        // Handle removing a Plant Yield Quality input
        $(document).on('click', '.remove-yield-quality', function() {
            $(this).closest('.input-group').remove();
        });

        // Function to reindex variety types when one is removed
        function reindexVarietyTypes() {
            $('.plant-form').each(function(index) {
                // Update all yield quality field names with new index
                $(this).find('[name^="plant_yield_quality["]').each(function() {
                    var newName = $(this).attr('name').replace(/plant_yield_quality\[\d+\]/, `plant_yield_quality[${index}]`);
                    $(this).attr('name', newName);
                });
                // Update the add button data attribute
                $(this).find('.add-yield-quality').data('variety-index', index);
            });
        }
    });
</script>