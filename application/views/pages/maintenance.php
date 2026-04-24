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
                        <!-- <a href=<?= base_url('income_entry/create') ?> class="btn btn-xl btn-primary">Add New Income</a> -->
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table text-center table-bordered text-wrap table-striped border" id="responsiveDataTable" style="width:100%">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th>Crop</th>
                                        <th>Plant Variety Code</th>
                                        <th>Field</th>
                                        <th>Task</th>
                                        <th>Due Date</th>
                                        <th>Completed Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($upcoming_tasks as $task) { ?>
                                        <tr>
                                            <td><?= $i ?></td>
                                            <td><?= htmlspecialchars($task['crop_name']) ?></td>
                                            <td><?= htmlspecialchars($task['plant_variety_code']) ?></td>
                                            <td><?= htmlspecialchars($task['field_name']) ?></td>
                                            <td><?= htmlspecialchars($task['task_name']) ?></td>
                                            <td><?= date('d M Y', strtotime($task['due_date'])) ?></td>
                                            <td>
                                                <?= $task['completed_date'] ? date('d M Y', strtotime($task['completed_date'])) : 'Not completed' ?>
                                            </td>
                                            <td>
                                                <?php
                                                // Show color-coded badge
                                                $badge_class = 'badge-secondary'; // Default gray
                                                if ($task['status'] == 'Done') $badge_class = 'badge-success';      // Green
                                                elseif ($task['status'] == 'Pending') $badge_class = 'badge-warning'; // Yellow
                                                elseif ($task['status'] == 'Skipped') $badge_class = 'badge-danger'; // Red
                                                ?>

                                                <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($task['status']) ?></span><br>

                                                <!-- Dropdown to change status -->
                                                <select class="status-dropdown form-control form-control-sm mt-1" data-id="<?= $task['id'] ?>" data-current="<?= $task['status'] ?>">
                                                    <option value="Pending" <?= $task['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="Done" <?= $task['status'] == 'Done' ? 'selected' : '' ?>>Done</option>
                                                    <option value="Skipped" <?= $task['status'] == 'Skipped' ? 'selected' : '' ?>>Skipped</option>
                                                </select>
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
                    },
                    success: function(response) {
                        // Update badge color and text
                        badge.removeClass('badge-success badge-danger badge-warning badge-secondary');

                        if (newStatus === 'Done') badge.addClass('badge-success');
                        else if (newStatus === 'Pending') badge.addClass('badge-warning');
                        else if (newStatus === 'Skipped') badge.addClass('badge-danger');

                        badge.text(newStatus);

                        // Update current status in dropdown data
                        dropdown.data('current', newStatus);
                    },
                    error: function() {
                        alert("Failed to update status. Please try again.");
                        // Revert to original value
                        dropdown.val(currentStatus);
                    },
                    complete: function() {
                        dropdown.prop('disabled', false);
                    }
                });
            } else {
                // Revert to original value if user cancels
                dropdown.val(currentStatus);
            }
        });
    });
</script>