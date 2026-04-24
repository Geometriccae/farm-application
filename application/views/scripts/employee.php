<script>
    $(document).ready(function () {
        $(".select2-single").select2();

        
         // Validate and enable/disable submit button
         $('#employee-form input, #employee-form select').on('change', function () {
                let isValid = true;
                $('#employee-form input, #employee-form select').each(function () {
                    if (!this.checkValidity()) {
                        isValid = false;
                    }
                });
                $('button[type="submit"]').prop('disabled', !isValid);
            });

            // Aadhar number validation
            $('input[name="aadhar_number"]').on('input', function () {
                const aadharNumber = $(this).val();
                const errorLabel = $('#lblErrorAadhar');
                if (aadharNumber.length !== 12 || isNaN(aadharNumber)) {
                    errorLabel.text('Aadhar number must be a 12-digit integer.');
                    $(this).addClass('is-invalid');
                } else {
                    errorLabel.text('');
                    $(this).removeClass('is-invalid');
                }
            });

            // Date validation
            $('input[name="joining_date"], input[name="resigning_date"]').on('change', function () {
                const joiningDate = new Date($('input[name="joining_date"]').val());
                const resigningDate = $('input[name="resigning_date"]').val()
                    ? new Date($('input[name="resigning_date"]').val())
                    : null;

                if (resigningDate && joiningDate > resigningDate) {
                    $('#lblErrorJoinDate').text('Resigning date must be after joining date.');
                    $('input[name="resigning_date"]').addClass('is-invalid');
                } else {
                    $('#lblErrorJoinDate').text('');
                    $('input[name="resigning_date"]').removeClass('is-invalid');
                }
            });
 


    
       
        // Delete Modal
        $(document).on('click', '.delete_modal', function () {
            let id = $(this).attr('data-id');
            $('#delete_modal').find('.delete-link').attr('href', '<?= base_url() ?>employee/delete/' + id);
        });

        // View Modal
        $(document).on('click', '.view_modal', function () {
            let id = $(this).attr('data-id');
            $.ajax({
                type: "POST",
                url: `<?=base_url()?>Employee/getAllEmployees/${id}`,
                dataType: "json",
                success: function (response) {
                    if (response.status === 'success') {
                        $('#view-container').html(response.html);
                    } else {
                        $('#view-container').html("<p>Something went wrong, Try again</p>");
                    }
                },
                error: function () {
                    $('#view-container').html("<p>Failed to fetch data. Please try again later.</p>");
                }
            });
        });

        
        
        $("#quantity, #rate").on("change", function() {
            let quantity = $("#quantity").val();
            let rate = $("#rate").val();
            $("#total_income").val(parseInt(quantity) * parseInt(rate));
        });

    });
</script>
