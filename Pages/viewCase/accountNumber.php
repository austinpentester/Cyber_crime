<div class="mt-3">
    <form method="POST" action="">
        <input type="hidden" name="key_type" value="account_number">
        <input type="hidden" name="slug" value="account_number">
        <div class="row">
            <div class="mb-3 col-md-4">
                <label for="account_number" class="form-label">Account Number <span style="color: red;">*</span></label>
                <input type="number" class="form-control" name="acc_number" id="account_number" required>
            </div>
            <div class="mb-3 col-md-4">
                <label for="acc_holder_name" class="form-label">Account Holder Name</label>
                <input type="text" id="acc_holder_name" class="form-control" name="account_holder">
            </div>
            <div class="mb-3 col-md-4">
                <label for="bank_name" class="form-label">Bank Name</label>
                <input type="text" class="form-control" name="bank_name" id="bank_name">
            </div>
        </div>
        <div class="row">
            <div class="mb-3 col-md-4">
                <label for="ifsc_code" class="form-label">IFSC Code</label>
                <input type="text" class="form-control" name="ifsc_code" id="ifsc_code">
            </div>
            <div class="mb-3 col-md-4">
                <label for="branch_name" class="form-label">Branch Name</label>
                <input type="text" class="form-control" name="branch_Name" id="branch_name">
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-end">
                <button type="submit" name="key_info" class="btn btn-primary">Add</button>
            </div>
        </div>
    </form>
</div>
<div class="mt-5">
    <table class="table table-bordered" id="ac-table-crime-section" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>Account Number</th>
                <th>Account Holder Name</th>
                <th>Bank Name</th>
                <th>IFSC Code</th>
                <th>Branch Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($bankNumbers as $bankNumber) {
            ?>
                <tr>
                    <td><?php echo $bankNumber["acc_number"] ?></td>
                    <td><?php echo $bankNumber["account_holder"] ?></td>
                    <td><?php echo $bankNumber["bank_name"] ?></td>
                    <td><?php echo $bankNumber["ifsc_code"] ?></td>
                    <td><?php echo $bankNumber["branch_Name"] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="acc_delete" value="<?= $bankNumber['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>