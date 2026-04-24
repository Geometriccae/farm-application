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
                        <a href=<?= base_url('employee/create') ?> class="btn btn-xl btn-primary">Add New Employee</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered text-wrap table-striped" id="responsiveDataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <!--<th scope="col">Employee Code</th>-->
                                        <th scope="col">Category</th>
                                        <th scope="col">Position</th>
                                        <th scope="col">Salary</th>
                                        <!--<th scope="col">Salary Period</th>-->
                                        <th scope="col">Mobile Number</th>
                                        <!--<th scope="col">Aadhar Number</th>-->
                                        <!--<th scope="col">Address</th>-->
                                        <!--<th scope="col">Joining Date</th>-->
                                        <!--<th scope="col">Resigning Date</th>-->
                                        <th scope="col">Status</th>
                                        <!--<th scope="col">Payment Mode</th>-->
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($rows as $row) { ?>

                                        <tr>
                                            <td><?= $i ?></td>
                                            <td><?= $row['name'] ?></td>
                                            <!--<td><?= $row['employee_code'] ?></td>-->
                                            <td><?= $row['category'] ?></td>
                                            <td><?= $row['position'] ?></td>
                                            <td><?= $row['salary'] ?></td>
                                            <!--<td><?= $row['salary_period'] ?></td>-->
                                            <td><?= $row['mobile_number'] ?></td>
                                            <!--<td><?= $row['aadhar_number'] ?></td>-->
                                            <!--<td><?= $row['address'] ?></td>-->
                                            <!--<td><?= date('d-m-Y', strtotime($row['joining_date']))?></td>-->
                                            <!--<td><?= $row['resigning_date'] ?></td>-->
                                            <td><?= $row['job_status'] ? 'Working' : 'Quit'; ?></td>
                                            <!--<td><?= $row['payment_mode'] ?></td>-->
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                                                    <!-- <button type="button" data-id="<?= $row['employee_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#view-modal"
                                                        class="btn btn-sm btn-teal btn-wave waves-effect waves-light view_modal">
                                                        <i class="ri-eye-fill"></i>
                                                    </button> -->
                                                     <a href="<?= base_url('employee/employee_view/' . $row['employee_id']) ?>" class="btn btn-sm btn-success">
                                                         <i class="ri-eye-fill"></i>
                                                    </a>
                                                     <a href="<?= base_url() ?>employee/employee_history/<?= $row['employee_id'] ?>" class="btn btn-info btn-wave waves-effect waves-light">
                                                        <i class="ri-history-fill"></i>
                                                    </a>
                                                    <a href="<?= base_url() ?>employee/edit/<?= $row['employee_id'] ?>" class="btn btn-warning btn-wave waves-effect waves-light edit_modal">
                                                        <i class="ri-ball-pen-fill"></i>
                                                    </a>
                                                    <button type="button" data-id="<?= $row['employee_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#delete_modal"
                                                        class="btn btn-danger btn-wave waves-effect waves-light delete_modal">
                                                        <i class="ri-delete-bin-2-fill"></i>
                                                    </button>
                                                   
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