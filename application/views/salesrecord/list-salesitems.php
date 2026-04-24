<!-- <div class="modal fade" id="view-modal">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-demo">
            <div id='view-container'></div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Crop Name1</th>
                        <th>Plant Yield Quality</th>
                        <th>Quantity</th>
                        <th>Rate</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($sales_items)) {
                        $i = 1;
                        foreach ($sales_items as $item) { ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= $item['plant_name'] ?></td>
                                <td><?= $item['plant_yield_quality'] ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td><?= $item['rate'] ?></td>
                                <td><?= $item['sub_total'] ?></td>
                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">No Items Found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div> -->