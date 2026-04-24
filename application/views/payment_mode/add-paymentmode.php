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
                        <form action="<?= base_url('payment_mode/add_new') ?>" method="post">
                            <div class="row gy-4">


                                <!-- Payment -->
                                <div class="col-xl-5 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Payment Mode</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="payment_mode" id="payment_mode" class="form-control" placeholder="Enter payment" required>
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