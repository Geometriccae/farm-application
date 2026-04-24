<script>
    $(document).ready(function() {
        // Initialize select2 dropdown (if necessary)
        $(".select2-single").select2();

        // Existing delete modal code
        $(document).on('click', '.delete_modal', function() {
            let id = $(this).attr('data-id');
            $('#delete_modal').find('.delete-link').attr('href', '<?= base_url() ?>sales_record/delete/' + id);
        });

        // Existing view modal functionality (AJAX)
        // $(document).on('click', '.view_modal', function() {
        //     let id = $(this).attr('data-id');
        //     $.ajax({
        //         type: "POST",
        //         url: `<?= base_url() ?>Sales_record/getAllSalesItemsRecord/${id}`,
        //         dataType: "json",
        //         success: function(response) {
        //             console.log(response);
        //             if (response.status == 'success') {
        //                 $('#view-container').html(response.html);
        //             } else {
        //                 $('#view-container').html("<p>No records found</p>");
        //             }
        //         },
        //         error: function() {
        //             $('#view-container').html("<p>Something went wrong. Try again.</p>");
        //         }
        //     });
        // });

        $(document).on('click', '.view_modal', function() {
            let id = $(this).attr('data-id');
            $('#sales-items-table-body').html('<tr><td colspan="6" class="text-center">Loading...</td></tr>');

            $.ajax({
                type: "POST",
                url: `<?= base_url() ?>Sales_record/getAllSalesItemsRecord/${id}`,
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    if (response.status === 'success') {
                        let rows = '';
                        let i = 1;
                        response.sales_items.forEach(item => {
                            rows += `<tr>
                        <td>${i++}</td>
                        <td>${item.plant_name}</td>
                        <td>${item.plant_variety_code}</td>
                        <td>${item.plant_yield_quality}</td>
                        <td>${item.quantity}</td>
                        <td>${item.rate}</td>
                        <td>${item.sub_total}</td>
                    </tr>`;
                        });
                        $('#sales-items-table-body').html(rows);
                    } else {
                        $('#sales-items-table-body').html('<tr><td colspan="6" class="text-center">No Items Found</td></tr>');
                    }
                }
            });
        });

    });
</script>

<script>
    // Initialize calculation on page load
    document.getElementById("quantity").addEventListener("input", calculateTotal);
    document.getElementById("rate").addEventListener("input", calculateTotal);
    document.getElementById("transport").addEventListener("input", calculateTotal);

    function calculateTotal() {
        let quantity = parseFloat(document.getElementById("quantity").value) || 0;
        let rate = parseFloat(document.getElementById("rate").value) || 0;
        let transport = parseFloat(document.getElementById("transport").value) || 0;

        console.log("Quantity:", quantity, "Rate:", rate, "Transport:", transport);

        let subTotal = quantity * rate;
        let total = subTotal + transport;

        console.log("SubTotal:", subTotal, "Total:", total);

        document.getElementById("sub_total").value = subTotal.toFixed(2);
        document.getElementById("total_income").value = total.toFixed(2);
    }
</script>

<!-- get plant yield quality based on crop code using ajex -->
<script>
    $(document).ready(function() {
        let cropList = [];

        // Handle crop selection
        $("#crop_id").change(function() {
            const cropId = $(this).val();
            const cropCode = $(this).find(":selected").data("crop-code");

            if (cropId) {
                $.ajax({
                    url: "<?= base_url('sales_record/get_crops_details_ajax') ?>",
                    type: "POST",
                    data: {
                        crop_id: cropId
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            $("#plant_yield_quality").val(response.plant_yield_quality);
                            $("#plant_yield_value").val(response.plant_yield_value);
                        } else {
                            $("#plant_yield_quality, #plant_yield_value").val('');
                        }
                    }
                });
            } else {
                $("#plant_yield_quality, #plant_yield_value").val('');
            }
        });

        // Add crop to list
        $("#addCrop").click(function() {
            const cropName = $("#crop_name").val();
            const varietyCode = $("#variety_code").val();
           // const season = $("#season").val();
            const quality = $("#quality").val();
            const availableYield = parseFloat($("#available_yield").val()) || 0;
            const quantity = parseFloat($("#quantity").val());
            const rate = parseFloat($("#rate").val());

            // Validation
            if (!cropName || !varietyCode || !quality) {
                alert("Please select all crop details (Crop, Variety, Quality)");
                return;
            }
            // if (!cropName || !varietyCode || !season || !quality) {
            //     alert("Please select all crop details (Crop, Variety, Season, Quality)");
            //     return;
            // }

            if (isNaN(quantity) || quantity <= 0) {
                alert("Please enter a valid quantity");
                return;
            }

            if (isNaN(rate) || rate <= 0) {
                alert("Please enter a valid rate");
                return;
            }

            if (quantity > availableYield) {
                alert("Quantity cannot exceed available yield of " + availableYield);
                return;
            }

            const subTotal = quantity * rate;

            // Check if this exact crop combination already exists in the list
            const existingIndex = cropList.findIndex(item =>
                item.crop_name === cropName &&
                item.variety_code === varietyCode &&
              //  item.season === season &&
                item.plant_yield_quality === quality
            );

            if (existingIndex >= 0) {
                // Update existing entry
                cropList[existingIndex].quantity += quantity;
                cropList[existingIndex].sub_total = cropList[existingIndex].quantity * cropList[existingIndex].rate;
            } else {
                // Add new entry
                cropList.push({
                    crop_name: cropName,
                    variety_code: varietyCode,
                  //  season: season,
                    plant_yield_quality: quality,
                    quantity: quantity,
                    rate: rate,
                    sub_total: subTotal.toFixed(2)
                });
            }

            updateCropTable();
            resetCropFields();
            updateAvailableYield(); // Update available yield after adding to cart
        });

        // Update available yield when crop details change
        function updateAvailableYield() {
            const cropName = $("#crop_name").val();
            const varietyCode = $("#variety_code").val();
          //  const season = $("#season").val();
            const quality = $("#quality").val();

            // && season
            if (cropName && varietyCode  && quality) {
                $.post("<?= base_url('sales_record/get_available_yield') ?>", {
                    crop_name: cropName,
                    variety_code: varietyCode,
                 //   season: season,
                    quality: quality
                }, function(data) {
                    const available = parseFloat(data) || 0;

                    // Subtract any quantities already in the cart for this exact combination
                    const usedInCart = cropList
                        .filter(item =>
                            item.crop_name === cropName &&
                            item.variety_code === varietyCode &&
                  //          item.season === season &&
                            item.plant_yield_quality === quality
                        )
                        .reduce((sum, item) => sum + parseFloat(item.quantity), 0);

                    const remaining = available - usedInCart;
                    $("#available_yield").val(remaining > 0 ? remaining : 0);

                    // Update max attribute for quantity input
                    $("#quantity").attr("max", remaining);
                });
            }
        }

        // Update available yield when crop details change
        $("#crop_name, #variety_code,  #quality").change(function() {
            updateAvailableYield();
        });
        // $("#crop_name, #variety_code, #season, #quality").change(function() {
        //     updateAvailableYield();
        // });


        // Validate quantity against available yield
        $("#quantity").on("input", function() {
            const available = parseFloat($("#available_yield").val()) || 0;
            const entered = parseFloat($(this).val()) || 0;

            if (entered > available) {
                alert("Quantity cannot exceed available yield of " + available);
                $(this).val(available);
                updateSubTotal();
            }
        });
        // Update subtotal live
        $("#quantity, #rate").on("input", updateSubTotal);

        function updateSubTotal() {
            const qty = parseFloat($("#quantity").val()) || 0;
            const rate = parseFloat($("#rate").val()) || 0;
            $("#sub_total").val((qty * rate).toFixed(2));
        }

        // Update table and recalculate total
        function updateCropTable() {
            let total = 0;
            $("#crop_list").empty();

            cropList.forEach((crop, index) => {
                total += parseFloat(crop.sub_total);
                $("#crop_list").append(`
            <tr class="table-bordered border border-dark">
                <td>${crop.crop_name}</td>
                <td>${crop.variety_code}</td>
                <td>${crop.plant_yield_quality}</td>
                <td>${crop.quantity}</td>
                <td>${crop.rate}</td>
                <td>${crop.sub_total}</td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeCrop(${index})">X</button></td>
            </tr>
        `);
            });

            calculateTotalIncome(total);
            saveCropsData();
        }

        // Remove a crop and update available yield
        window.removeCrop = function(index) {
            const removedCrop = cropList[index];
            cropList.splice(index, 1);
            updateCropTable();

            // Update available yield if viewing the same crop
            if ($("#quality").val() === removedCrop.plant_yield_quality) {
                updateAvailableYield();
            }
        };

        // Transport cost updates total
        $("#transport").on("input", () => {
            const cropTotal = cropList.reduce((sum, crop) => sum + parseFloat(crop.sub_total), 0);
            calculateTotalIncome(cropTotal);
        });

        function calculateTotalIncome(cropsTotal) {
            const transport = parseFloat($("#transport").val()) || 0;
            $("#total_income").val((cropsTotal + transport).toFixed(2));
        }

        // Clear input fields
        // function resetCropFields() {
        //     $("#crop_id").val('');
        //     $("#plant_yield_quality").val('');
        //     $("#plant_yield_value").val('');
        //     $("#quantity").val('');
        //     $("#rate").val('');
        //     $("#sub_total").val('');
        //     $("#available_yield").val('');
        //     $("#quality").val('');
        //     $("#variety_code").val('');
        //     $("#season").val('');
        //     $("#crop_name").val('');
        // }

        // Clear input fields
        function resetCropFields() {
            $("#quantity").val('');
            $("#rate").val('');
            $("#sub_total").val('');
            updateSubTotal();
        }

        // Save to hidden input before submit
        function saveCropsData() {
            $("#crops_data").val(JSON.stringify(cropList));
        }

        $("#salesForm").submit(function(e) {
            if (cropList.length === 0) {
                e.preventDefault();
                alert("Please add at least one crop to the sale");
                return false;
            }
            saveCropsData();
            return true;
        });
    });
</script>