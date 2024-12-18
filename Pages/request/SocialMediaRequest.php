<form method="POST">
    <input type="hidden" name="record_id" value="<?= $recordId ?>">
    <div class="m-3 row">
        <div class="col-md-4 mb-3">
            <label for="request-application" class="form-label">Application</label>
            <select class="form-select form-control" name="application_id" id="request-application" required>
                <option selected value="">Select Social Media</option>
                <?php
                foreach ($socialapps as $socialapp) {
                ?>
                    <option value="<?php echo $socialapp['id']; ?>">
                        <?php echo $socialapp['social_media']; ?></option>
                <?php
                } ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label for="victim_social_application" class="form-label">Victim Social Media Details</label>
            <input type="text" class="form-control" name="victim_social_media" id="victim_social_application" required>
        </div>

        <div class="col-md-12">
            <button type="submit" name="socialMediaRequest" class="btn btn-primary">Add</button>
            <?php if (!isset($_GET['public_key'])) {
            ?>
                <a target="_blank"
                    href="./Pages/Export/beneficiaryRequest.php?record_id=<?= isset($_GET['record_id']) && !empty($_GET['record_id']) ? $_GET['record_id'] : '' ?>"
                    class="btn btn-dark">Print</a>
            <?php } ?>
        </div>
    </div>
</form>
<div class="row m-3">
    <div class="col-md-12">
        <table class="table table-bordered dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Application</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $id = 1;
                foreach ($socialRequestes as $socialRequeste) { ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?php echo $socialRequeste['social_media'] ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="social_media_request_delete"
                                    value="<?= $socialRequeste['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                <button type="submit" class="btn btn-success btn-sm">View</button>
                                <a target="_blank"
                                    href="./Pages/Export/beneficiaryRequest.php?record_id=<?= isset($_GET['record_id']) && !empty($_GET['record_id']) ? $_GET['record_id'] : '' ?>"
                                    class="btn btn-dark btn-sm">Download</a>
                            </form>
                        </td>
                    </tr>
                <?php $id++;
                } ?>
            </tbody>
        </table>
    </div>
</div>