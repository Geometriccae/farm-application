<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Start::row-1 -->
        <div class="row">

            <div class="col-xxl-3 col-sm-6">
                <div class="card custom-card">
                    <div class="card-body">
                        <div class="flex-1 border-bottom-dashed">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="mb-0 flex-1 text-muted fw-semibold">Total Capital Expenses</span>
                                <div class="ms-2">
                                    <span class="avatar bg-info-transparent text-info"><i class="bx bxs-briefcase fs-20"></i></span>
                                </div>
                            </div>
                            <h4 class="mb-0"><?= "₹ " . $total_capital_expenses; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3  col-sm-6">
                <div class="card custom-card">
                    <div class="card-body">
                        <div class="flex-1 border-bottom-dashed">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="mb-0 flex-1 text-muted fw-semibold">Total Running Expenses</span>
                                <div class="ms-2">
                                    <span class="avatar bg-pink-transparent text-pink"><i class="bx bxs-book-open fs-20"></i></span>
                                </div>
                            </div>
                            <h4 class="mb-0"><?= "₹ " . $total_running_expenses; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3  col-sm-6">
                <div class="card custom-card">
                    <div class="card-body">
                        <div class="flex-1 border-bottom-dashed">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="mb-0 flex-1 text-muted fw-semibold">Total Yield Storage</span>
                                <div class="ms-2">
                                    <span class="avatar bg-warning-transparent text-warning"><i class="bx bxs-folder-plus fs-20"></i></span>
                                </div>
                            </div>
                            <h4 class="mb-0"><?= $total_inventory_kg ? number_format($total_inventory_kg, 2) : "0.00" ?> kg</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3   col-sm-6">
                <div class="card custom-card">
                    <div class="card-body">
                        <div class="flex-1 border-bottom-dashed">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="mb-0 flex-1 text-muted fw-semibold">Total Income</span>
                                <div class="ms-2">
                                    <span class="avatar bg-teal-transparent text-teal"><i class="ti ti-coin fs-20"></i></span>
                                </div>
                            </div>
                            <h4 class="mb-0"><?= "₹ " . $total_income; ?></h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-12">
                <div class="card custom-card">
                    <div class="card-body p-0">
                        <div class="d-flex flex-wrap justify-content-between align-items-center">

                            <div class="d-flex flex-1 p-4 tx-white pos-relative">
                                <a aria-label="anchor" href="javascript:void(0);" class="masked-link"></a>
                                <div class="me-3 mt-1">
                                    <div class="avatar avatar-lg bg-secondary-transparent radius-5"><i class="ti ti-package fs-20"></i></div>
                                </div>
                                <div class="flex-1">
                                    <p class="mb-0 text-muted">Total sales</p>
                                    <h5 class="mb-0"><?= $total_sales; ?></h5>
                                </div>
                            </div>
                            <div class="d-flex flex-1 p-4 tx-white pos-relative">
                                <a aria-label="anchor" href="javascript:void(0);" class="masked-link"></a>
                                <div class="me-3 mt-1">
                                    <div class="avatar avatar-lg bg-secondary-transparent radius-5"><i class="ti ti-package fs-20"></i></div>
                                </div>
                                <div class="flex-1">
                                    <p class="mb-0 text-muted">Total Customers</p>
                                    <h5 class="mb-0"><?= $total_buyers; ?></h5>
                                </div>
                            </div>
                            <div class="d-flex flex-1 p-4 tx-white pos-relative">
                                <a aria-label="anchor" href="javascript:void(0);" class="masked-link"></a>
                                <div class="me-3 mt-1">
                                    <div class="avatar avatar-lg bg-info-transparent radius-5"><i class="ti ti-rocket fs-20"></i></div>
                                </div>
                                <div class="flex-1">
                                    <p class="mb-0 text-muted">Total Crops</p>
                                    <h5 class="mb-0"><?= $total_crops; ?></h5>
                                </div>
                            </div>
                           

                            <div class="d-flex flex-1 p-4 tx-white pos-relative">
                                <a aria-label="anchor" href="javascript:void(0);" class="masked-link"></a>
                                <div class="me-3 mt-1">
                                    <div class="avatar avatar-lg bg-orange-transparent radius-5"><i class="ti ti-wallet fs-20"></i></div>
                                </div>
                                <div class="flex-1">
                                    <p class="mb-0 text-muted">Total Yields In Inventory</p>
                                    <h5 class="mb-0"><?= $total_yields; ?></h5>
                                    <span class="ms-4">

                                    </span>
                                </div>
                            </div>
                            <div class="d-flex flex-1 p-4 tx-white pos-relative">
                                <a aria-label="anchor" href="javascript:void(0);" class="masked-link"></a>
                                <div class="me-3 mt-1">
                                    <div class="avatar avatar-lg bg-success-transparent radius-5"><i class="bx bxs-compass fs-20"></i></div>
                                </div>
                                <div class="flex-1">
                                    <p class="mb-0 text-muted">Total Vendors</p>
                                    <h5 class="mb-0"><?= $total_vendors; ?></h5>
                                    
                                    <span class="ms-4">

                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--End::row-1 -->
        <!-- <span class="ms-4 fs-13  text-success"><i class="fe fe-arrow-down-right fs-12"></i>14.69%</span> -->
          <!-- <span class="ms-4 fs-13 text-orange"><i class="fe fe-arrow-up-right fs-12"></i></span>  -->
                                   

<!-- Today Maintenance Tasks Section -->
<div class="row">
    <div class="col-xxl-12">
        <div class="card custom-card">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                <h5 class="card-title text-danger mb-0">Today Maintenance Tasks</h5>
                <a href="<?=base_url('pages/get_all_maintenance')?>" class="btn btn-primary btn-sm">
                    <i class="ti ti-list me-1"></i>All Followups
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover text-nowrap table-bordered" id="responsiveDataTable">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col" class="text-center">#</th>
                                <th>Crop</th>
                                <th>Plant Variety Code</th>
                                <th>Field</th>
                                <th>Task</th>
                                <th>Due Date</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            foreach ($today_tasks as $task) { ?>
                                <tr>
                                    <td class="text-center"><?= $i ?></td>
                                    <td><?= htmlspecialchars($task['crop_name']) ?></td>
                                    <td><?= htmlspecialchars($task['plant_variety_code']) ?></td>
                                    <td><?= htmlspecialchars($task['field_name']) ?></td>
                                    <td><?= htmlspecialchars($task['task_name']) ?></td>
                                    <td><?= date('d M Y', strtotime($task['due_date'])) ?></td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center">
                                            <?php
                                            // Show color-coded badge
                                            $badge_class = 'bg-secondary'; // Default gray
                                            if ($task['status'] == 'Done') $badge_class = 'bg-success';      // Green
                                            elseif ($task['status'] == 'Pending') $badge_class = 'bg-warning'; // Yellow
                                            elseif ($task['status'] == 'Skipped') $badge_class = 'bg-danger'; // Red
                                            ?>
                                            
                                            <span class="badge <?= $badge_class ?> mb-1"><?= htmlspecialchars($task['status']) ?></span>
                                            
                                            <!-- Dropdown to change status -->
                                            <select class="form-select form-select-sm status-dropdown" style="width: 100px;" data-id="<?= $task['id'] ?>" data-current="<?= $task['status'] ?>">
                                                <option value="Pending" <?= $task['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                <option value="Done" <?= $task['status'] == 'Done' ? 'selected' : '' ?>>Done</option>
                                                <option value="Skipped" <?= $task['status'] == 'Skipped' ? 'selected' : '' ?>>Skipped</option>
                                            </select>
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

<!-- Task Notification Toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-success text-white">
            <strong class="me-auto"><i class="ti ti-bell-ringing me-1"></i> Today's Tasks</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <i class="ti ti-alert-circle fs-5 me-2"></i> You have <strong><?= count($today_tasks) ?></strong> task(s) due today.
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.status-dropdown').change(function() {
        var taskId = $(this).data('id');
        var newStatus = $(this).val();
        var currentStatus = $(this).data('current');
        var dropdown = $(this);
        var badge = dropdown.prev('.badge');
        
        // Skip confirmation if status didn't actually change
        if (newStatus === currentStatus) {
            return false;
        }

        // Create confirmation message based on status change
        var message = '';
        if (currentStatus === 'Pending' && newStatus === 'Done') {
            message = 'Are you sure you want to mark this task as Done?';
        } else if (currentStatus === 'Pending' && newStatus === 'Skipped') {
            message = 'Are you sure you want to skip this task?';
        } else if (currentStatus === 'Done' && newStatus !== 'Done') {
            message = 'This task was marked as Done. Are you sure you want to change it to ' + newStatus + '?';
        } else if (currentStatus === 'Skipped' && newStatus !== 'Skipped') {
            message = 'This task was skipped. Are you sure you want to change it to ' + newStatus + '?';
        } else {
            message = 'Are you sure you want to change the status from ' + currentStatus + ' to ' + newStatus + '?';
        }

        // Show confirmation dialog
        if (confirm(message)) {
            $.ajax({
                url: '<?= site_url("plant_maintenance/update_status") ?>',
                method: 'POST',
                data: {
                    id: taskId,
                    status: newStatus
                },
                beforeSend: function() {
                    // Show loading state
                    dropdown.prop('disabled', true);
                    dropdown.addClass('opacity-75');
                },
                success: function(response) {
                    // Update badge color and text
                    badge.removeClass('bg-success bg-danger bg-warning bg-secondary');

                    if (newStatus === 'Done') badge.addClass('bg-success');
                    else if (newStatus === 'Pending') badge.addClass('bg-warning');
                    else if (newStatus === 'Skipped') badge.addClass('bg-danger');

                    badge.text(newStatus);
                    
                    // Update current status in dropdown data
                    dropdown.data('current', newStatus);
                    
                    // Show success notification
                    showNotification('Status updated successfully!', 'success');
                },
                error: function() {
                    showNotification('Failed to update status. Please try again.', 'danger');
                    // Revert to original value
                    dropdown.val(currentStatus);
                },
                complete: function() {
                    dropdown.prop('disabled', false);
                    dropdown.removeClass('opacity-75');
                }
            });
        } else {
            // Revert to original value if user cancels
            dropdown.val(currentStatus);
        }
    });
    
    // Function to show notification
    function showNotification(message, type) {
        const toast = $(`
            <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-${type} text-white">
                    <strong class="me-auto">Notification</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    <i class="ti ti-${type === 'success' ? 'circle-check' : 'alert-circle'} me-2"></i> ${message}
                </div>
            </div>
        `);
        
        $('.position-fixed').append(toast);
        const bsToast = new bootstrap.Toast(toast[0]);
        bsToast.show();
        
        // Remove toast after it hides
        toast.on('hidden.bs.toast', function() {
            toast.remove();
        });
    }
    
    // Initialize Bootstrap tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>