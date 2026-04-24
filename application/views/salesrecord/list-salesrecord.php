<!-- Start::app-content -->
<style>
    table td {
        word-break: break-word;
        vertical-align: top;
        white-space: normal !important;
    }
</style>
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
                        <a href=<?= base_url('sales_record/create') ?> class="btn btn-xl btn-primary">Add New Sale</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table  table-bordered text-wrap table-striped" id="responsiveDataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>

                                        <!-- <th scope="col">Buyer ID</th> -->
                                        <th scope="col">Buyer Name</th>
                                        <th scope="col">Bill Number</th>
                                        <th scope="col">Transport</th>
                                        <th scope="col">
                                            <div style="color: #009933; font-weight:bold;">Total Income</div>
                                        </th>

                                        <th scope="col">
                                            <div style="color: #009933; font-weight:bold;">Payment Status</div>
                                        </th>
                                        <th scope="col">Sale Date</th>
                                        <th scope="col">Notes</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($rows as $row) { ?>
                                        <tr>
                                            <td><?= $i ?></td>

                                            <!-- <td><?= $row['buyer_id'] ?> </td> -->
                                            <td> <?= $row['buyer_name'] ?></td>
                                            <td><?= $row['bill_number'] ?></td>
                                            <td><?= $row['transport'] ?></td>
                                            <!-- <td><?= $row['total_income'] ?></td>
                                            <td><?= $row['payment_status'] ?></td> -->

                                            <td>
                                                <div style="background-color: #e6f7e6; font-weight: 500; text-align: right; padding: 8px; border-radius: 4px;">
                                                    ₹<?= number_format($row['total_income'], 2) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($row['payment_status'] == 'Paid'): ?>
                                                    <span style="background-color: #d4edda; color: #155724; text-align: right; padding: 4px 8px; border-radius: 12px; font-size: 0.85em; display: inline-block; min-width: 70px; text-align: center;">
                                                        ✓ Paid
                                                    </span>
                                                <?php else: ?>
                                                    <span style="background-color: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 12px; font-size: 0.85em; display: inline-block; min-width: 70px; text-align: center;">
                                                        ⏳ Pending
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td><?= date('d-m-Y', strtotime($row['sale_date'])) ?></td>
                                            <td><?= $row['notes'] ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                                                    <button type="button" data-id="<?= $row['sales_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#view-modal"
                                                        class="btn btn-sm btn-teal btn-wave waves-effect waves-light view_modal">
                                                        <i class="ri-eye-fill"></i>
                                                    </button>

                                                    <!-- <a href="<?= base_url() ?>sales_record/getAllSalesItemsRecord/<?= $row['sales_id'] ?>"class="btn btn-sm btn-teal btn-wave waves-effect waves-light">
                                                    <i class="ri-eye-fill"></i></a> -->

                                                    <!-- <a href="<?= base_url() ?>sales_record/edit/<?= $row['sales_id'] ?>" class="btn btn-warning btn-wave waves-effect waves-light edit_modal">
                                                        <i class="ri-ball-pen-fill"></i>
                                                    </a> -->
                                                    <!-- <button type="button" data-id="<?= $row['sales_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#delete_modal"
                                                        class="btn btn-danger btn-wave waves-effect waves-light delete_modal">
                                                        <i class="ri-delete-bin-2-fill"></i>
                                                    </button> -->
                                                </div>
                                            </td>
                                        </tr>
                                    <?php $i++;
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- View Modal -->
<!-- View Modal -->
<div class="modal fade" id="view-modal">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h5 class="modal-title text-success">Sales Item Details</h5>
                <button type="button" class="close btn-danger" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped border border-dark">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Crop Name</th>
                            <th>Variety</th>
                            <th>Plant Yield Quality</th>
                            <th>Quantity</th>
                            <th>Rate</th>
                            <th>Sub Total</th>
                        </tr>
                    </thead>
                    <tbody id="sales-items-table-body">
                        <tr>
                            <td colspan="6" class="text-center">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="delete_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered text-center" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h6 class="modal-title">Alert ! </h6><button aria-label="Close" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-start">
                <h4>Are you sure to delete this?</h4>
                <p>Once you delete, it cannot be recovered.</p>
                <div class="d-flex align-content-center justify-content-between mt-3">
                    <a href='#' class="btn btn-outline-danger delete-link">Delete</a>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End::app-content -->