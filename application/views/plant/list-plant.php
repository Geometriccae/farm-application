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
                        <a href=<?= base_url('plant/create') ?> class="btn btn-xl btn-primary">Add New Plant</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table  table-bordered text-wrap table-striped" id="responsiveDataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Plant Name</th>
                                        <th scope="col">Plant Code</th>
                                        <th scope="col">Plant Variety</th>
                                        <th scope="col">Plant Variety Code</th>
                                        <th scope="col">Notes</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($plants as $plant) { ?>
                                        <tr>
                                            <td><?= $i ?></td>
                                            <td><?= $plant['plant_name'] ?></td>
                                            <td><?= $plant['plant_code'] ?></td>
                                            <td><?= $plant['plant_variety'] ?></td>
                                            <td><?= $plant['plant_variety_code'] ?></td>
                                            <td><?= $plant['notes'] ?></td>

                                            <td>
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                                                    <!-- <button type="button" data-id="<?= $plant['plant_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#view-modal"
                                                        class="btn btn-sm btn-teal btn-wave waves-effect waves-light view_modal">
                                                        <i class="ri-eye-fill"></i>
                                                    </button> -->
                                                    <button type="button"
                                                        data-id="<?= $plant['plant_id'] ?>"
                                                        data-variety="<?= $plant['plant_variety_code'] ?>"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#maintenanceTasksModal"
                                                        class="btn btn-success btn-wave waves-effect waves-light view-tasks">
                                                        <i class="ri-task-fill"></i>
                                                    </button>
                                                    <a href="<?= base_url() ?>plant/edit/<?= $plant['plant_id'] ?>" class="btn btn-warning btn-wave waves-effect waves-light edit_modal">
                                                        <i class="ri-ball-pen-fill"></i>
                                                    </a>
                                                    <button type="button" data-id="<?= $plant['plant_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#delete_modal"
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


<!-- Maintenance Tasks Modal -->
<!-- Maintenance Tasks Modal -->
<div class="modal fade" id="maintenanceTasksModal" tabindex="-1" aria-labelledby="maintenanceTasksModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="maintenanceTasksModalLabel">Maintenance Tasks</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0">
                <div class="d-flex justify-content-between align-items-center p-3 bg-light">
                    <button id="addNewTaskBtn" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Add New Task
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table  table-bordered text-wrap table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Plant Name</th>
                                <th>Plant Variety Code</th>
                                <th>Task Name</th>
                                <th>Interval (Days)</th>
                                <th>Notes</th>
                                <th class="pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody id="tasksTableBody">
                            <!-- Tasks will be loaded here via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- View Modal -->
<div class="modal fade" id="view-modal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-demo">
            <div id='view-container'></div>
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
                <h4>Are you sure you want to delete this ?</h4>
                <p>Once deleted, it cannot be recovered.</p>
                <div class="d-flex align-content-center justify-content-between mt-3">
                    <a href='#' class="btn btn-outline-danger delete-link">Delete</a>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End::app-content -->