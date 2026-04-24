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
                        <form action="<?= base_url('plant/add_new') ?>" method="post" enctype="multipart/form-data">
                            <div class="row gy-4">

                                <!-- Plant Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Name</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="plant_name" class="form-control" placeholder="Enter Plant" required>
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
                                            <input type="text" name="plant_code" class="form-control" placeholder="e.g. Pumpkin -> PMK" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Variety  -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Variety</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="plant_variety" class="form-control" placeholder="Enter plant variety e.g. Seam Red C" required>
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
                                            <input type="text" name="plant_variety_code" class="form-control" placeholder="Enter variety code e.g SRC1" required>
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
                                            <input type="text" name="plant_yield_units" class="form-control" placeholder="Enter yield units" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plant Yield quality -->
                                <div class="col-xl-6 col-lg-6 col-md-4 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label mb-0">Plant Yield Quality</label>
                                        </div>
                                        <div class="col-8">
                                            <div class="yield-quality-group">
                                                <div class="input-group mb-2">
                                                    <input class="form-control" name="plant_yield_quality[]" placeholder="Enter Plant Yield Quality" required>
                                                    <button type="button" class="btn btn-outline-success add-yield-quality">
                                                        <i class="las la-plus"></i>
                                                    </button>
                                                </div>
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

                                <div id="plant-container" class="col-12 d-flex flex-wrap">
                                    <div class="plant-form mb-4 border border-info p-3 rounded me-3" style="flex: 0 0 calc(50% - 1rem); min-width: 300px;">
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
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-3">
                                            <label class="form-label mb-0">Notes</label>
                                        </div>
                                        <div class="col-9">
                                            <textarea name="notes" class="form-control" placeholder="Enter Notes" rows="3"></textarea>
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
        // Handle adding new plant variety forms
        $('#addPlant').click(function() {
            var plantForm = `
       <div class="plant-form mb-4 border border-1 border-info p-3 rounded me-3" style="flex: 0 0 calc(50% - 1rem); min-width: 300px;">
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
        $(document).on('click', '.remove-plant', function() {
            $(this).closest('.plant-form').remove();
        });


        // Handle adding new Plant Yield Quality fields
        $(document).on('click', '.add-yield-quality', function() {
            const newField = `
    <div class="input-group mb-2">
        <input class="form-control" name="plant_yield_quality[]" placeholder="Enter Plant Yield Quality" required>
        <button type="button" class="btn btn-outline-danger remove-yield-quality">
            <i class="las la-minus"></i>
        </button>
    </div>`;

            $(this).closest('.yield-quality-group').append(newField);
        });

        // Handle removing a Plant Yield Quality input
        $(document).on('click', '.remove-yield-quality', function() {
            $(this).closest('.input-group').remove();
        });

    });
</script>