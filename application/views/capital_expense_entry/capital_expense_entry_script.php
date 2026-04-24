
<script>
    $(document).ready(function () {
        $(".select2-single").select2();
        $(document).on('click', '.delete_modal', function () {
            let id = $(this).attr('data-id');
            $('#delete_modal').find('.delete-link').attr('href', '<?= base_url() ?>capital_expense_entry/delete/' + id);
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
