
<script>
    $(document).ready(function () {
        $(".select2-single").select2();
        $(document).on('click', '.delete_modal', function () {
            let id = $(this).attr('data-id');
            $('#delete_modal').find('.delete-link').attr('href', '<?= base_url() ?>employee_bank_details/delete/' + id);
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

</script>

<script>
// Function to update the name field when employee is selected
function updateEmployeeName(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    if (selectedOption.value) {
        document.getElementById('name').value = selectedOption.text;
    } else {
        document.getElementById('name').value = '';
    }
}

// Initialize the name field on page load
document.addEventListener('DOMContentLoaded', function() {
    const employeeSelect = document.getElementById('employee_id');
    updateEmployeeName(employeeSelect);
});
</script>