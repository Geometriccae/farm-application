
<script>
    $(document).ready(function () {
        $(".select2-single").select2();
        $(document).on('click', '.delete_modal', function () {
            let id = $(this).attr('data-id');
            $('#delete_modal').find('.delete-link').attr('href', '<?= base_url() ?>plant/delete/' + id);
        });

        
        // $(document).on('click', '.view_modal', function () {
        //     let id = $(this).attr('data-id');
        //     $.ajax({
        //         type: "POST",
        //         url: `<?=base_url()?>Expense/getAllExpenses/${id}`,
        //         dataType: "json",
        //         success: function (response) {
        //             if(response.status == 'success'){
        //                 $('#view-container').html(response.html);
        //             } else {
        //                 $('#view-container').html("<p>Something went wrong, Try again</p>");
        //             }
        //         }
        //     });
        // });

    });

// $(document).ready(function() {
//     // View Maintenance Tasks
//     $('.view-tasks').on('click', function() {
//         var plantId = $(this).data('id');
//         var varietyCode = $(this).data('variety');
        
//         // Show loading state
//         $('#tasksTableBody').html('<tr><td colspan="3" class="text-center"><i class="ri-loader-4-line ri-spin"></i> Loading tasks...</td></tr>');
        
//         // AJAX request to get tasks
//         $.ajax({
//             url: '<?= base_url("plant_maintenance/get_tasks_by_plant") ?>',
//             type: 'POST',
//             dataType: 'json',
//             data: {
//                 plant_id: plantId,
//                 variety_code: varietyCode
//             },
//             success: function(response) {
//                 if(response.status && response.tasks.length > 0) {
//                     var html = '';
                    
//                     $.each(response.tasks, function(index, task) {
//                         html += '<tr>' +
//                                '<td>' + task.plant_name + '</td>' +
//                                '<td>' + task.variety_code+ '</td>' +
//                                 '<td>' + task.task_name + '</td>' +
//                                 '<td>' + task.interval_days + '</td>' +
//                                 '<td>' + (task.notes || 'N/A') + '</td>' +
//                                 '</tr>';
//                     });
//                     $('#tasksTableBody').html(html);
//                 } else {
//                     $('#tasksTableBody').html('<tr><td colspan="3" class="text-center">No maintenance tasks found for this plant.</td></tr>');
//                 }
//             },
//             error: function() {
//                 $('#tasksTableBody').html('<tr><td colspan="3" class="text-center text-danger">Error loading tasks. Please try again.</td></tr>');
//             }
//         });
//     });
// });


$(document).ready(function() {
    var currentPlantId = '';
    var currentVarietyCode = '';

    // View Maintenance Tasks
    $('.view-tasks').on('click', function() {
        currentPlantId = $(this).data('id');
        currentVarietyCode = $(this).data('variety');
        
        // Update the Add New button href
        $('#addNewTaskBtn').attr('href', '<?= base_url("plant_maintenance/add") ?>?plant_id=' + currentPlantId + '&variety_code=' + currentVarietyCode);
        
        // Show loading state
        $('#tasksTableBody').html('<tr><td colspan="6" class="text-center"><i class="ri-loader-4-line ri-spin"></i> Loading tasks...</td></tr>');
        
        // AJAX request to get tasks
        $.ajax({
            url: '<?= base_url("plant_maintenance/get_tasks_by_plant") ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                plant_id: currentPlantId,
                variety_code: currentVarietyCode
            },
            success: function(response) {
                if(response.status && response.tasks.length > 0) {
                    var html = '';
                    
                    $.each(response.tasks, function(index, task) {
                        html += '<tr>' +
                               '<td>' + task.plant_name + '</td>' +
                               '<td>' + task.variety_code + '</td>' +
                               '<td>' + task.task_name + '</td>' +
                               '<td>' + task.interval_days + '</td>' +
                               '<td>' + (task.notes || 'N/A') + '</td>' +
                               '<td>' +
                               '<a href="<?= base_url("plant_maintenance/edit/") ?>' + task.id + '" class="btn btn-sm btn-warning"><i class="ri-edit-line"></i></a> ' +
                               '<a href="<?= base_url("plant_maintenance/delete/") ?>' + task.id + '" class="btn btn-sm btn-danger delete-task"><i class="ri-delete-bin-line"></i></a> ' +
                               //'<button class="btn btn-sm btn-danger delete-task" data-id="' + task.id + '"><i class="ri-delete-bin-line"></i></button>' +
                               '</td>' +
                               '</tr>';
                    });
                    $('#tasksTableBody').html(html);
                } else {
                    $('#tasksTableBody').html('<tr><td colspan="6" class="text-center">No maintenance tasks found for this plant.</td></tr>');
                }
            },
            error: function() {
                $('#tasksTableBody').html('<tr><td colspan="6" class="text-center text-danger">Error loading tasks. Please try again.</td></tr>');
            }
        });
    });

    // Handle Add New Task button click
    $('#addNewTaskBtn').on('click', function(e) {
        e.preventDefault();
        $('#maintenanceTasksModal').modal('hide');
        window.location.href = $(this).attr('href');
    });
});

</script>

