<div class="row mt-3">
    <div class="col-md-6">
        <form action="" method="POST">
            <div class="form-group">
                <label for="action_taken">Status</label>
                <select class="form-select form-control" aria-label="Default select example" id="action_taken"
                    name="action_taken">
                    <option value="under_investigation"
                        <?php echo ($recordDetails[0]['action_taken'] == 'under_investigation') ? 'selected' : ''; ?>>
                        Under Investigation</option>
                    <option value="completed"
                        <?php echo ($recordDetails[0]['action_taken'] == 'completed') ? 'selected' : ''; ?>>Completed
                    </option>
                    <option value="yet_to_be_arrested"
                        <?php echo ($recordDetails[0]['action_taken'] == 'yet_to_be_arrested') ? 'selected' : ''; ?>>Yet
                        to be Arrested</option>
                    <option value="action_in_process"
                        <?php echo ($recordDetails[0]['action_taken'] == 'action_in_process') ? 'selected' : ''; ?>>
                        Action in Process</option>
                    <option value="mistake_of_fact"
                        <?php echo ($recordDetails[0]['action_taken'] == 'mistake_of_fact') ? 'selected' : ''; ?>>
                        Mistake of Fact</option>
                    <option value="accused_arrested"
                        <?php echo ($recordDetails[0]['action_taken'] == 'accused_arrested') ? 'selected' : ''; ?>>
                        Accused Arrested</option>
                    <option value="unidentified"
                        <?php echo ($recordDetails[0]['action_taken'] == 'unidentified') ? 'selected' : ''; ?>>
                        Unidentified</option>
                    <option value="closed"
                        <?php echo ($recordDetails[0]['action_taken'] == 'closed') ? 'selected' : ''; ?>>Closed</option>
                </select>

            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-dark">Submit</button>
            </div>
        </form>
    </div>
    <div class="col-md-6">
        <div class="input-group mt-4">
            <input type="hidden" id="record-id"
                value="<?php echo isset($_GET['record_id']) ? $_GET['record_id'] : null ?>">
            <input id="public-access-key" value="<?= $publicLink ?>" type="text" class="form-control"
                placeholder="Create Link" disabled>
            <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" id="create-link">Create</button>
                <button class="btn btn-outline-secondary" type="button" id="copy-public-key">Copy</button>
            </div>
        </div>
    </div>
</div>