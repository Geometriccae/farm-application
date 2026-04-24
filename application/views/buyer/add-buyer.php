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
                        <form action="<?= base_url('buyer/add_new') ?>" method="post">
                            <div class="row gy-4">


                                <!-- Buyer Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label">Buyer Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="buyer_name" class="form-control" placeholder="Enter Buyer Name" required>
                                        </div>
                                    </div>
                                </div>


                                <!-- GST Number -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label">GST Number</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" name="gst_no" class="form-control" placeholder="Enter GST Number" required>
                                        </div>
                                    </div>
                                </div>


                                <!-- Commodities
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Commodities</label>
                                    <select class="form-control" name="crop_code" id="crop_code" required>
                                        <option value="">Select Crop Code</option>
                                        <?php foreach ($crop_code as $crop): ?>
                                            <option value="<?php echo $crop['crop_code']; ?>"><?php echo $crop['crop_code']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select the crop code.
                                    </div>
                                </div> -->

                                <!-- Bill Number
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Bill Number</label>
                                    <input type="text" name="bill_number" class="form-control" placeholder="Enter Bill Number" required>
                                </div> -->

                                <!-- Bill Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label class="form-label">Bill Date</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="date" name="bill_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="address" class="form-label">Address</label>
                                        </div>
                                        <div class="col-7">
                                            <textarea name="address" class="form-control" placeholder="Enter Address" rows="3" required></textarea>
                                        </div>
                                    </div>
                                </div>


                                <!-- Notes -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="notes" class="form-label">Notes</label>
                                        </div>
                                        <div class="col-7">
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