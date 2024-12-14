<div class="mt-3">
    <div class="row">
        <div class="col-md-6">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Number</label>
                    <input type="text" class="form-control" aria-describedby="emailHelp" name="key_value" id="email"
                        required>
                    <input type="hidden" name="key_type" value="email">
                </div>
                <button type="submit" name="key_info" class="btn btn-primary">Add</button>
            </form>
        </div>
        <div class="col-md-6">
            <table class="table table-bordered" id="email-table-crime-section" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($emails as $email) { ?>
                        <tr>
                            <td><?php echo $email["key_value"]; ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="key_delete" value="<?= $email["id"]; ?>">
                                    <input type="hidden" name="key_type" value="email">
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