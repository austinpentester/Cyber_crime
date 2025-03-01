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
        <div class="col-md-4 form-check mt-4 text-center on-track-social-media">
            <input class="form-check-input" type="checkbox" value="" id="on-track-social-media"
                data-name="track_socialMedia" <?php echo $trackSocialMedia == '1' ? 'checked' : '' ?>>
            <label class="form-check-label" for="on-track-social-media">
                On Track
            </label>
        </div>

        <div class="col-md-12">
            <button type="submit" name="socialMediaRequest" class="btn btn-primary">Add</button>
        </div>
    </div>
</form>
<div class="row m-3">
    <div class="col-md-12">
        <table class="table table-bordered dataTable">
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
                                <a target="_blank"
                                    href="./Pages/Export/SocialMediaRequestExport.php?record_id=<?= isset($_GET['record_id']) && !empty($_GET['record_id']) ? $_GET['record_id'] : '' ?>&applicationId=<?= $socialRequeste['application_id'] ?>"
                                    class="btn btn-dark btn-sm">View</a>
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php $id++;
                } ?>
            </tbody>
        </table>
    </div>
</div>