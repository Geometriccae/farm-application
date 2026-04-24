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
                        <form action="<?= base_url('capital_expense/add_new') ?>" method="post">
                            <div class="row gy-4">


                                <!-- Capital expense name -->
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <div class="row align-items-center">
                                        <div class="col-4">
                                            <label class="form-label">Capital Expense Name</label>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" name="capital_expense_name" id="capital_expense_name" class="form-control" placeholder="Enter capital expense" required>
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