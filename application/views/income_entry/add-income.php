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
                        <form action="<?= base_url('income_entry/add_new') ?>" method="post">
                            <div class="row gy-4">

                                <!-- Crop Name -->
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Crop Name</label>
                                    <select name="crop_id" class="form-control" required>
                                    <option value="">Select Crop</option>
                                                <?php foreach ($crops as $crop): ?>
                                                    <option value="<?= $crop['crop_id'] ?>"> <?= $crop['crop_code'] ?></option>
                                                <?php endforeach; ?>
                                    </select>
                                </div>
                                
                               <!-- Nature of Income -->
                               <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Nature of Income</label>
                                    <input type="text" name="nature_of_income" class="form-control" placeholder="Enter nature of income" required>
                                </div>

                                 <!-- Amount -->
                                 <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Amount</label>
                                    <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
                                </div>

                                 <!-- Date -->
                                 <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                    <label class="form-label">Date</label>
                                    <input type="date" class="form-control" name="date" value='<?= date('Y-m-d') ?>' required>
                                </div>

                                <!-- Notes -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6">
                                    <label class="form-label">Notes</label>
                                    <textarea name="notes" class="form-control" placeholder="Enter notes"></textarea>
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
