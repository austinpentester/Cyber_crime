<div class="mt-3">
    <div class="row">
        <div class="col-md-6">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="domain" class="form-label">Domain</label>
                    <input type="text" class="form-control" name="key_value" id="domain" required>
                    <input type="hidden" name="key_type" value="domain">
                </div>
                <button type="submit" name="key_info" class="btn btn-primary">Add</button>
            </form>
        </div>
        <div class="col-md-6">
            <table class="table table-bordered" id="domain-table-crime-section" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Domain Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($domains as $domain) { ?>
                        <tr>
                            <td><?php echo $domain["key_value"]; ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="key_delete" value="<?php echo $domain["id"]; ?>">
                                    <input type="hidden" name="key_type" value="domain">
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