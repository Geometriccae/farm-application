
<script>
    $(document).ready(function () {
        $(".select2-single").select2();
        $(document).on('click', '.delete_modal', function () {
            let id = $(this).attr('data-id');
            $('#delete_modal').find('.delete-link').attr('href', '<?= base_url() ?>expense/delete/' + id);
        });

        
        $(document).on('click', '.view_modal', function () {
            let id = $(this).attr('data-id');
            $.ajax({
                type: "POST",
                url: `<?=base_url()?>Expense/getAllExpenses/${id}`,
                dataType: "json",
                success: function (response) {
                    if(response.status == 'success'){
                        $('#view-container').html(response.html);
                    } else {
                        $('#view-container').html("<p>Something went wrong, Try again</p>");
                    }
                }
            });
        });

    });

</script>
<script>
    function toggleSection(type) {
    document.getElementById('capital_section').style.display = (type === 'capital') ? 'block' : 'none';
    document.getElementById('running_section').style.display = (type === 'running') ? 'block' : 'none';
    document.getElementById('income_section').style.display = (type === 'income') ? 'block' : 'none';
   }
</script>