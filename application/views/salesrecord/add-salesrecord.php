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
                        <form id="salesForm" action="<?= base_url('sales_record/add_new') ?>" method="post">

                            <input type="hidden" name="crops" id="crops_data">

                            <div class="row gy-4">

                                <!-- Buyer ID -->
                                <div class="col-md-4">
                                    <label class="form-label">Buyer</label>
                                    <select class="form-control" name="buyer_id" required>
                                        <option value="">Select Buyer</option>
                                        <?php foreach ($buyers as $buyer): ?>
                                            <option value="<?= $buyer['buyer_id'] ?>"><?= $buyer['buyer_name'] ?> [<?= $buyer['buyer_code'] ?>]</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Crop Name -->
                                <div class="col-md-4">
                                    <label class="form-label">Crop Name</label>
                                    <select class="form-control" id="crop_name" name= "crop_name" >
                                        <option value="">Select Crop</option>
                                        <?php foreach ($distinct_crops as $cropname): ?>
                                            <option value="<?= $cropname['crop_name'] ?>"><?= $cropname['crop_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Variety Code -->
                                <div class="col-md-4">
                                    <label class="form-label">Variety Code</label>
                                    <select class="form-control" id="variety_code"></select>
                                </div>

                                <!-- Season -->
                                <!-- <div class="col-md-4">
                                    <label class="form-label">Season</label>
                                    <select class="form-control" id="season" ></select>
                                </div> -->

                                <!-- Quality -->
                                <div class="col-md-4">
                                    <label class="form-label">Quality</label>
                                    <select class="form-control" id="quality" ></select>
                                </div>

                                <!-- Available Yield -->
                                <div class="col-md-4">
                                    <label class="form-label" >Available Yield (kg)</label>
                                    <input type="text" class="form-control" id="available_yield" readonly>
                                </div>

                                <!-- Hidden Inputs -->
                                <input type="hidden" name="crop_name_val" id="crop_name_val">
                                <input type="hidden" name="variety_code_val" id="variety_code_val">
                                <input type="hidden" name="season_val" id="season_val">
                                <input type="hidden" name="quality_val" id="quality_val">

                                <!-- Crop Details (Dynamic Entry) -->
                                 <!-- <div class="col-md-4">
                                    <label class="form-label">Crop Code</label>
                                    <select class="form-control" id="crop_id" name="crop_id" readonly>
                                        <option value="">Select Crop</option>
                                        <?php foreach ($crops as $crop): ?>
                                            <option value="<?= $crop['yield_id'] ?>" data-crop-code="<?= $crop['crop_code'] ?>">
                                                <?= $crop['crop_code'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>  -->


                                <!-- <div class="col-md-2">
                                    <label class="form-label">Yield Available(kg)</label>
                                    <input type="text" class="form-control" id="plant_yield_value" readonly>
                                </div> -->

                                <!-- <div class="col-md-2">
                                    <label class="form-label">Yield Quality</label>
                                    <input type="text" class="form-control" id="plant_yield_quality" readonly>
                                </div> -->

                                <div class="col-md-4">
                                    <label class="form-label">Quantity (kg)</label>
                                    <input type="number" id="quantity" class="form-control" placeholder="Enter Quantity">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Rate (per kg)</label>
                                    <input type="number" id="rate" class="form-control" placeholder="Enter Rate">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Sub Total</label>
                                    <input type="number" id="sub_total" class="form-control" readonly>
                                </div>

                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary w-100" id="addCrop">+</button>
                                </div>

                                <!-- Crop List Table -->
                                <div class="col-md-12 mt-3">
                                    <table class="table table-striped table-bordered">
                                        <thead class="border border-dark">
                                            <tr>
                                                <th>Crop Name</th>
                                                <th>Variety</th>
                                                <th>Yield Quality</th>
                                                <th>Quantity</th>
                                                <th>Rate</th>
                                                <th>Sub Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="crop_list"></tbody>
                                    </table>
                                </div>

                                <!-- Transport Cost -->
                                <div class="col-md-4">
                                    <label class="form-label">Transport Cost</label>
                                    <input type="number" id="transport" name="transport" class="form-control">
                                </div>

                                <!-- Total -->
                                <div class="col-md-4">
                                    <label class="form-label">Total</label>
                                    <input type="number" id="total_income" name="total_income" class="form-control" readonly>
                                </div>

                                <!-- Payment Status -->
                                <div class="col-md-4">
                                    <label class="form-label">Payment Status</label>
                                    <select class="form-control" name="payment_status" required>
                                        <option value="">Select</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Paid">Paid</option>
                                    </select>
                                </div>

                                <!-- Notes -->
                                <div class="col-md-4">
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" class="form-control" rows="3"></textarea>
                                </div>

                                <!-- Sale Date -->
                                <div class="col-md-4">
                                    <label class="form-label">Sale Date</label>
                                    <input type="date" name="sale_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-12 text-end">
                                    <button type="submit" class="btn btn-success">Add</button>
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
            $('#crop_name_val').val(crop);
            $.post("<?= base_url('sales_record/get_varieties') ?>", {
                crop_name: crop
            }, function(data) {
                $('#variety_code').html(data);
                $('#quality, #available_yield').html('').val('');
                //$('#season, #quality, #available_yield').html('').val('');
            });
        });

        // Get season on variety change
        $('#variety_code').on('change', function() {
            const variety = $(this).val();
            $('#variety_code_val').val(variety);
            const crop = $('#crop_name').val();
            $.post("<?= base_url('sales_record/get_qualities') ?>", {
                crop_name: crop,
                variety_code: variety
            }, function(data) {
                $('#quality').html(data);
                $('#available_yield').html('').val('');
              //  $('#season').html(data);
              //  $('#quality, #available_yield').html('').val('');
            });
        });

        // Get quality on season change
        // $('#season').on('change', function() {
        //     const season = $(this).val();
        //     $('#season_val').val(season);
        //     const crop = $('#crop_name').val();
        //     const variety = $('#variety_code').val();
        //     $.post("<?= base_url('sales_record/get_qualities') ?>", {
        //         crop_name: crop,
        //         variety_code: variety,
        //         season: season
        //     }, function(data) {
        //         $('#quality').html(data);
        //         $('#available_yield').val('');
        //     });
        // });

        // Show yield on quality change
        $('#quality').on('change', function() {
            const quality = $(this).val();
            $('#quality_val').val(quality);
            const crop = $('#crop_name').val();
            const variety = $('#variety_code').val();
           // const season = $('#season').val();
            $.post("<?= base_url('sales_record/get_available_yield') ?>", {
                crop_name: crop,
                variety_code: variety,
                // season: season,
                quality: quality
            }, function(data) {
                $('#available_yield').val(data);
            });
        });
    });
</script>