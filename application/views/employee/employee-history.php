<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Start::row-2 -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">
                            <?= $card_title ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <h4>Employee: <?= $employee['name'] ?></h4>
                        <div class="table-responsive">
                            <table class="table text-center table-bordered text-wrap table-striped" id="responsiveDataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Position</th>
                                        <th scope="col">Salary</th>
                                        <th scope="col">Salary Period</th>
                                        <th scope="col">Changed At</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($history as $record) { ?>
                                        <tr>
                                            <td><?= $i ?></td>
                                            <td><?= $record['category'] ?></td>
                                            <td><?= $record['position'] ?></td>
                                            <td><?= $record['salary'] ?></td>
                                            <td><?= $record['salary_period'] ?></td>
                                            <td><?= $record['changed_at'] ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">

                                                    <button type="button" data-id="<?= $record['id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#delete_modal"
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
<script>
// Delete Modal
        $(document).on('click', '.delete_modal', function () {
            let id = $(this).attr('data-id');
            $('#delete_modal').find('.delete-link').attr('href', '<?= base_url() ?>employee/delete_employee_history/' + id);
        });
        </script>

<!-- End::app-content -->
<!-- End::app-content -->