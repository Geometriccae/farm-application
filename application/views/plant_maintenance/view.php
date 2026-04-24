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
                        <a href=<?= base_url('plant_maintenance/add
                        ') ?> class="btn btn-xl btn-primary">Add New </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table  table-bordered text-wrap table-striped" id="responsiveDataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th>ID</th>
                                        <th>Plant Name</th>
                                        <th>Variety Code</th>
                                        <th>Task Name</th>
                                        <th>Interval Days</th>
                                        <th>Notes</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($maintenance_tasks as $task) { ?>
                                        <tr>
                                            <td><?= $i ?></td>
                                            <td><?= $task->id ?></td>
                                            <td><?= $task->plant_name ?></td>
                                            <td><?= $task->variety_code ?></td>
                                            <td><?= $task->task_name ?></td>
                                            <td><?= $task->interval_days ?></td>
                                            <td><?= $task->notes ?></td>

                                            <td>
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                                                    <!-- <button type="button" data-id="<?= $plant['plant_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#view-modal"
                                                        class="btn btn-sm btn-teal btn-wave waves-effect waves-light view_modal">
                                                        <i class="ri-eye-fill"></i>
                                                    </button> -->
                                                    <a href="<?= base_url('plant_maintenance/edit/' . $task->id) ?>" class="btn btn-warning btn-wave waves-effect waves-light edit_modal">
                                                        <i class="ri-ball-pen-fill"></i> Edit
                                                    </a>
                                                    <a href="<?= site_url('plant_maintenance/delete/' . $task->id) ?>"
                                                        class="btn btn-danger btn-wave waves-effect waves-light"
                                                        onclick="return confirm('Are you sure you want to delete this task?')"
                                                        title="Delete Task">
                                                        <i class="ri-delete-bin-fill"></i> Delete
                                                    </a>
                                                    <!-- <button type="button" data-id="<?= $plant['plant_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#delete_modal"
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


<!-- End::app-content -->