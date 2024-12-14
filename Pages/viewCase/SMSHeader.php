<div class="row mt-3">
    <div class="col-md-6">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="sms_header" class="form-label">SMS Header</label>
                <input type="hidden" name="key_type" value="sms_header">
                <input type="text" class="form-control" name="key_value" id="sms_header" required>
                <div id="emailHelp" class="form-text">
                </div>
            </div>
            <button type="submit" name="key_info" class="btn btn-primary">Add</button>
        </form>
    </div>
    <div class="col-md-6">
        <table class="table table-bordered" id="sms-table-crime-section" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>SMS Header</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($smsHeaders as $smsHeader) { ?>
                    <tr>
                        <td><?php echo $smsHeader["key_value"] ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="key_delete" value="<?= $smsHeader['id'] ?>">
                                <input type="hidden" name="key_type" value="sms_header">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>