<div class="m-3 row">
    <div class="col-md-4 mb-3">
        <label for="mode_of_transfer" class="form-label">Payee Account Number</label>
        <select class="form-select form-control" name="mode_of_transfer" id="payee_account_number" required>
            <option selected value="">Select Payee Account Number</option>
            <?php
            foreach ($accusedAccountNumbers as $accusedAccountNumber) {
            ?>
                <option value="<?php echo $accusedAccountNumber['id']; ?>">
                    <?php echo $accusedAccountNumber['acc_number']; ?></option>
            <?php
            } ?>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="mode_of_transfer" class="form-label">Payee Bank Name</label>
        <select class="form-select form-control" name="mode_of_transfer" id="payee_bank_name" required>
            <option selected value="">Select Payee Bank Name</option>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="amount" class="form-label">Payee IFSC Code</label>
        <input type="number" class="form-control" name="amount" id="amount" required>
    </div>
    <div class="col-md-4 mb-3">
        <label for="amount" class="form-label">Amount</label>
        <input type="number" class="form-control" name="amount" id="amount" required>
    </div>
    <div class="col-md-4 mb-3">
        <label for="amount" class="form-label">RRN</label>
        <input type="number" class="form-control" name="amount" id="amount" required>
    </div>
    <div class="col-md-4 mb-3">
        <label for="amount" class="form-label">Payer Account No</label>
        <input type="number" class="form-control" name="amount" id="amount" required>
    </div>
    <div class="col-md-4 mb-3">
        <label for="amount" class="form-label">Transaction Date</label>
        <input type="number" class="form-control" name="amount" id="amount" required>
    </div>
</div>
<div class="row m-3">
    <div class="col-md-12">
        <table class="table table-bordered dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Payee Account Number</th>
                    <th>Payee Bank Name</th>
                    <th>Payee IFSC Code</th>
                    <th>Amount</th>
                    <th>RRN</th>
                    <th>Payer Account No</th>
                    <th>Transaction Date</th>
                    <th>Action</th>
                </tr>
            </thead>

        </table>
    </div>
</div>