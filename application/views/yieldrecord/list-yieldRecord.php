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
                        <a href=<?= base_url('yield_record/create') ?> class="btn btn-xl btn-primary">Add New Yield</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table  table-bordered text-nowrap table-striped " id="responsiveDataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Crop Code</th>
                                        <th scope="col">Plant Name</th>
                                        <th scope="col">Plant Variety Code</th>
                                        <th scope="col">Plant Season</th>
                                        <th scope="col">Plant Season Code</th>
                                        <th scope="col">Initial Stock</th>
                                        <th scope="col">
                                            <div style=" color: green; font-weight:bold">
                                                Available Stock <div>
                                        </th>
                                        <th scope="col">
                                            <div style="color: #C70039; font-weight:bold">
                                                Sold Stock
                                            </div>
                                        </th>
                                        <th scope="col">Plant Yield Quality</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Yield Days</th>
                                        <th scope="col">Notes</th>
                                        <!-- <th scope="col">Created Time</th> -->

                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($rows as $row) { ?>
                                        <tr>
                                            <td><?= $i ?></td>
                                            <td><?= $row['crop_code'] ?></td>
                                            <td><?= $row['plant_name'] ?></td>
                                            <td><?= $row['plant_variety_code'] ?></td>
                                            <td><?= $row['plant_season'] ?></td>
                                            <td><?= $row['plant_season_code'] ?></td>
                                            <td><?= $row['initial_stock'] ?></td>

                                            <!-- <td><?= $row['plant_yield_value'] ?></td>
                                            <td><?= $row['sold_stock'] ?></td>   -->

                                            <!-- For Yield Value -->
                                            <td>
                                                <div style="background-color: <?= $row['plant_yield_value'] > 50 ? '#d4edda' : ($row['plant_yield_value'] < 20 ? '#f8d7da' : '#fff3cd') ?>; 
                                                      padding: 8px; 
                                                      border-radius: 4px;
                                                      text-align: center;">
                                                    <?= $row['plant_yield_value'] ?>
                                                </div>
                                            </td>

                                            <!-- For Sold Stock -->
                                            <td>
                                                <div style="background-color: <?php
                                                                                $percentage = min(100, $row['sold_stock'] / 100 * 100);
                                                                                echo "rgba(135, 206, 250, " . (0.3 + ($percentage / 100) * 0.7) . ")";
                                                                                ?>; 
                                                                              padding: 8px;
                                                                              border-radius: 4px;
                                                                               text-align: center;">
                                                    - <?= $row['sold_stock'] ?>
                                                </div>
                                            </td>
                                            <td><?= $row['plant_yield_quality'] ?></td>
                                            <td><?= $row['date'] ?></td>
                                            <td><?= $row['yield_days'] ?></td>
                                            <td><?= $row['notes'] ?></td>
                                            <!-- <td><?= $row['created_time'] ?></td> -->
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic mixed styles example">
                                                    <!-- <button type="button" data-id="<?= $row['yield_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#view-modal"
                                                        class="btn btn-sm btn-teal btn-wave waves-effect waves-light view_modal">
                                                        <i class="ri-eye-fill"></i>
                                                    </button> -->
                                                    <!-- <a href="<?= base_url() ?>yield_record/edit/<?= $row['yield_id'] ?>" class="btn btn-warning btn-wave waves-effect waves-light edit_modal">
                                                        <i class="ri-ball-pen-fill"></i>
                                                    </a>  -->
                                                    <button type="button" data-id="<?= $row['yield_id'] ?>" data-bs-effect="effect-scale" data-bs-toggle="modal" href="#delete_modal"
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