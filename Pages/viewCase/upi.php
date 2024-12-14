<div class="mt-3">
    <div class="row">
        <div class="col-md-6">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="upi" class="form-label">UPI Number</label>
                    <input type="text" class="form-control" name="key_value" id="upi" required>
                    <input type="hidden" name="key_type" value="upi">
                </div>
                <button type="submit" name="key_info" class="btn btn-primary">Add</button>
            </form>
        </div>

        <div class="col-md-6">
            <table class="table table-bordered" id="upi-table-crime-section" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>UPI Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($upis as $upi) { ?>
                        <tr>
                            <td><?php echo $upi["key_value"]; ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="key_delete" value="<?php echo $upi["id"]; ?>">
                                    <input type="hidden" name="key_type" value="upi">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php  } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>