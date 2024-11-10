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

    <div class="col-md-12 ">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <a href="view.php?id=" class="btn btn-dark" target="_blank">Print</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#formModal"
                        disabled>Already FIR Convented</button>
                </div>
            </div>
        </div>
    </div>
</div>