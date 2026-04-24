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
                        <form id="updateForm" action="<?= base_url('buyer/update') ?>" method="post">

                            <input type="hidden" name="id" value="<?= isset($row['buyer_id']) ? $row['buyer_id'] : '' ?>">
                            <div class="row gy-4">



                                <!-- Buyer Name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="buyer_name" class="form-label">Buyer Name</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" class="form-control" id="buyer_name" name="buyer_name" placeholder="Enter Buyer Name" value="<?= isset($row['buyer_name']) ? $row['buyer_name'] : '' ?>" required>
                                        </div>
                                    </div>
                                </div>



                                <!-- GST Number -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="gst_no" class="form-label">GST Number</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="text" class="form-control" id="gst_no" name="gst_no" placeholder="Enter GST Number" value="<?= isset($row['gst_no']) ? $row['gst_no'] : '' ?>" required>
                                        </div>
                                    </div>
                                </div>


                                <!-- Commodities drop down-->
                                <!-- Commodities drop down-->
                                <!-- <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="commodities" class="form-label">Commodities</label>
                                    <select name="commodities" id="commodities" class="form-control">
                                        <?php foreach ($crop_code as $crop): ?>
                                            <option value="<?php echo $crop['crop_code']; ?>"
                                                <?php echo (isset($row['crop_code']) && $crop['crop_code'] == $row['crop_code']) ? 'selected' : ''; ?>>
                                                <?php echo $crop['crop_code']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div> -->

                                <!-- Bill Number -->
                                <!-- <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                                    <label for="bill_number" class="form-label">Bill Number</label>
                                    <input type="text" class="form-control" id="bill_number" name="bill_number" placeholder="Enter Bill Number" value="<?= isset($row['bill_number']) ? $row['bill_number'] : '' ?>" required>
                                </div> -->

                                <!-- Bill Date -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="bill_date" class="form-label">Bill Date</label>
                                        </div>
                                        <div class="col-7">
                                            <input type="date" class="form-control" id="bill_date" name="bill_date" value="<?= isset($row['bill_date']) ? $row['bill_date'] : '' ?>" required>
                                        </div>
                                    </div>
                                </div>


                                <!-- Address -->
                                <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-5">
                                            <label for="address" class="form-label">Address</label>
                                        </div>
                                        <div class="col-7">
                                            <textarea class="form-control" id="address" name="address" placeholder="Enter Address" required><?= isset($row['address']) ? $row['address'] : '' ?></textarea>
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
                                            <textarea class="form-control" id="notes" name="notes" placeholder="Enter Notes"><?= isset($row['notes']) ? $row['notes'] : '' ?></textarea>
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
        <!-- End::row-2 -->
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