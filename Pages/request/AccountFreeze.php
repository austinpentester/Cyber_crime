<div class="row m-3">
    <div class="col-md-5 form-check m-4">
        <input class="form-check-input" type="checkbox" value="" id="on-track-account-freeze" data-name="track_bank"
            <?php echo $trackBank == '1' ? 'checked' : '' ?>>
        <label class="form-check-label" for="on-track-account-freeze">
            On Track
        </label>
    </div>
    <div class="col-md-12">
        <table class="table table-bordered dataTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Payee Bank Name</th>
                    <th>IFSC Code</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $id = 1;
                foreach ($bankRequests as $bankRequest) { ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $bankRequest['bank_name'] ?></td>
                        <td><?= $bankRequest['ifsc_code'] ?></td>
                        <td><a target="_blank"
                                href="./Pages/Export/BankRequestExport.php?record_id=<?= $recordId ?>&ifsc_code=<?= $bankRequest['ifsc_code'] ?>"
                                class="btn btn-dark">Print</a></td>
                    </tr>
                <?php
                    $id++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>