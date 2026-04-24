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
                        <form id="salesForm" action="<?= base_url('sales_record/update') ?>" method="post">
                            <input type="hidden" name="id" value="<?= isset($row['sales_id']) ? $row['sales_id'] : '' ?>">
                            <input type="hidden" name="crops" id="crops_data">
                            
                            <div class="row gy-4">
                                <!-- Buyer ID -->
                                <div class="col-md-6">
                                    <label class="form-label">Buyer</label>
                                    <select class="form-control" name="buyer_id" required>
                                        <option value="">Select Buyer</option>
                                        <?php foreach ($buyers as $buyer): ?>
                                            <option value="<?= $buyer['buyer_id'] ?>" <?= (isset($row['buyer_id']) && $row['buyer_id'] == $buyer['buyer_id']) ? "selected" : "" ?>><?= $buyer['buyer_name'] ?> [<?= $buyer['buyer_code'] ?>]</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <!-- Sale Date -->
                                <div class="col-md-6">
                                    <label class="form-label">Sale Date</label>
                                    <input type="date" name="sale_date" class="form-control" value="<?= isset($row['sale_date']) ? $row['sale_date'] : date('Y-m-d') ?>" required>
                                </div>
                                
                                <!-- Crop Details (Dynamic Entry) -->
                                <div class="col-md-12 mt-3">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Crop Code</th>
                                                <th>Yield Quality</th>
                                                <th>Quantity</th>
                                                <th>Rate</th>
                                                <th>Sub Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="crop_list">
                                            <!-- Existing Crops Will Be Populated Here -->
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Transport Cost -->
                                <div class="col-md-4">
                                    <label class="form-label">Transport Cost</label>
                                    <input type="number" id="transport" name="transport" class="form-control" value="<?= isset($row['transport']) ? $row['transport'] : '' ?>">
                                </div>
                                
                                <!-- Total -->
                                <div class="col-md-4">
                                    <label class="form-label">Total</label>
                                    <input type="number" id="total_income" name="total_income" class="form-control" value="<?= isset($row['total_income']) ? $row['total_income'] : '' ?>" readonly>
                                </div>
                                
                                <!-- Payment Status -->
                                <div class="col-md-4">
                                    <label class="form-label">Payment Status</label>
                                    <select class="form-control" name="payment_status" required>
                                        <option value="pending" <?= (isset($row['payment_status']) && $row['payment_status'] == 'pending') ? "selected" : "" ?>>Pending</option>
                                        <option value="paid" <?= (isset($row['payment_status']) && $row['payment_status'] == 'paid') ? "selected" : "" ?>>Paid</option>
                                    </select>
                                </div>
                                
                                <!-- Notes -->
                                <div class="col-md-12">
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" class="form-control" rows="3"><?= isset($row['notes']) ? $row['notes'] : '' ?></textarea>
                                </div>
                                
                                <!-- Submit Button -->
                                <div class="col-md-12 text-end">
                                    <button type="button" class="btn btn-success" >Update</button>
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
<!-- <div class="modal fade" id="update_modal" aria-hidden="true">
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
</div> -->
