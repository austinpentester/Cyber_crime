<!-- adding mobile number code start here -->
<div class="row mt-3">
    <div class="col-md-6">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="mobilenumber" class="form-label">Mobile
                    Number</label>
                <input type="hidden" name="key_type" value="number">
                <input type="number" class="form-control" name="key_value" id="mobilenumber" required>
            </div>
            <button type="submit" name="key_info" class="btn btn-primary">Add</button>
        </form>
    </div>
    <div class="col-md-6">
        <table class="table table-bordered" id="mobilenumber-table-crime-section" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>Mobile Number</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($numbers as $number) {
                ?>
                    <tr>
                        <td><?php echo $number["key_value"] ?></td>

                        <td>
                            <form method="post">
                                <input type="hidden" name="key_delete" value="<?= $number['id']; ?>">
                                <input type="hidden" name="key_type" value="number">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>


    </div>
</div>