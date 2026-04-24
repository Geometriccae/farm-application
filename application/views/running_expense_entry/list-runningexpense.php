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
                        <a href=<?= base_url('running_expense_entry/create') ?> class="btn btn-xl btn-primary">Add New Running expenses</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table  table-bordered text-wrap table-striped" id="responsiveDataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Crop Name</th>
                                        <th>Nature of Expense</th>
                                        <th>Amount</th>
                                        <th>Credit/Debit</th>
                                        <th>Payment Status</th>
                                        <th>Date</th>
                                        <th>Notes</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($expenses as $index => $expense): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= $expense['crop_code'] ?></td>
                                            <td><?= $expense['nature_of_expense'] ?></td>
                                            <td><?= $expense['amount'] ?></td>
                                            <td><?= $expense['credit_debit'] ?></td>
                                            <td>
                                                <?php if ($expense['payment_status'] == 'Paid'): ?>
                                                    <span style="background-color: #d4edda; color: #155724; padding: 4px 8px; border-radius: 12px; font-size: 0.85em; display: inline-block; min-width: 70px; text-align: center;">
                                                        ✓ Paid
                                                    </span>
                                                <?php else: ?>
                                                    <span style="background-color: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 12px; font-size: 0.85em; display: inline-block; min-width: 70px; text-align: center;">
                                                        ⏳ <?= $expense['payment_status'] ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= date('d-m-Y', strtotime($expense['date'])) ?></td>
                                            <td><?= $expense['notes'] ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                                                    <!-- <button type="button" data-id="<?= $expense['id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#view-modal"
                                                        class="btn btn-sm btn-teal btn-wave waves-effect waves-light view_modal">
                                                        <i class="ri-eye-fill"></i>
                                                    </button> -->
                                                    <a href="<?= base_url() ?>running_expense_entry/edit/<?= $expense['id'] ?>" class="btn btn-warning btn-wave waves-effect waves-light edit_modal">
                                                        <i class="ri-ball-pen-fill"></i>Edit
                                                    </a>
                                                    <button type="button" data-id="<?= $expense['id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#delete_modal"
                                                        class="btn btn-danger btn-wave waves-effect waves-light delete_modal">
                                                        <i class="ri-delete-bin-2-fill"></i> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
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
<!-- <div class="modal fade" id="view-modal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-demo">
            <div id='view-container'></div>
            <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div> -->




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