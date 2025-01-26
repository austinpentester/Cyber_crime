<div class="m-3 row">
    <div class="col-md-12 mb-4">
        <form method="POST" action="">
            <div class="row">
                <input type="hidden" id="hiddden-record-id" name="record_id" value="<?= $recordId ?>">
                <div class="col-md-4 mb-3">
                    <label for="mode_of_transfer" class="form-label">Mode of Transfer</label>
                    <select class="form-select form-control" name="mode_of_transfer" id="mode_of_transfer" required>
                        <option selected value="">Select Mode of Transfer</option>
                        <?php foreach ($paymentModes as $paymentMode) { ?>
                            <option value="<?= $paymentMode['id'] ?>"><?= $paymentMode['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="form_account_number" class="form-label">From Account Number</label>
                    <input type="number" class="form-control" name="form_account_number" id="form_account_number"
                        required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="ifsc_code" class="form-label">IFSC Code</label>
                    <input type="text" class="form-control" name="ifsc_code" id="ifsc_code" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="to_account" class="form-label">To Account</label>
                    <input type="text" class="form-control" name="to_account" id="to_account" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="transaction_id" class="form-label">Transaction ID</label>
                    <input type="text" class="form-control" name="transaction_id" id="transaction_id" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" name="date" id="date" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" class="form-control" name="amount" id="amount" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-1">
                    <button type="submit" name="beneficiaryRequest" class="btn btn-primary">Add</button>
                </div>
                <div class="col-md-1">
                    <?php if (!isset($_GET['public_key'])) {
                    ?>
                        <a target="_blank"
                            href="./Pages/Export/beneficiaryRequest.php?record_id=<?= isset($_GET['record_id']) && !empty($_GET['record_id']) ? $_GET['record_id'] : '' ?>"
                            class="btn btn-dark">Print</a>
                    <?php } ?>
                </div>

                <div class="col-md-5 form-check mt-2">
                    <input class="form-check-input" type="checkbox" value="" id="on-track-beneficiary"
                        data-name="track_beneficiary" <?php echo $trackBeneficiary == '1' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="on-track-beneficiary">
                        On Track
                    </label>
                </div>
            </div>

        </form>
    </div>
    <div class="col-md-12">
        <table class="table table-bordered dataTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Mode of Transfer</th>
                    <th>From Account Number</th>
                    <th>IFSC Code</th>
                    <th>To Account</th>
                    <th>Transaction ID</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1;
                foreach ($beneficiaryRequests as $beneficiaryRequest) { ?>
                    <tr>
                        <td><?php echo $i++ ?></td>
                        <td><?php echo idTOValue($conn, 'name', 'payment_mode', 'id', $beneficiaryRequest["mode_of_transfer"]) ?>
                        </td>
                        <td><?php echo $beneficiaryRequest["form_account_number"]; ?></td>
                        <td><?php echo $beneficiaryRequest["ifsc_code"]; ?></td>
                        <td><?php echo $beneficiaryRequest["to_account"]; ?></td>
                        <td><?php echo $beneficiaryRequest["transaction_id"]; ?></td>
                        <td><?php echo $beneficiaryRequest["date"]; ?></td>
                        <td><?php echo $beneficiaryRequest["amount"]; ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="beneficiary_delete" value="<?= $beneficiaryRequest["id"]; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php  } ?>
            </tbody>
        </table>
    </div>
</div>