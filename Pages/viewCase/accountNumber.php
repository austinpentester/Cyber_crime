<div class="mt-3">
    <form method="POST" action="">
        <input type="hidden" name="key_type" value="account_number">
        <input type="hidden" name="slug" value="account_number">
        <input id="request-type-value" type="hidden" name="request_type" value="store">
        <input id="accountnumber-id" type="hidden" name="id_value" value="">
        <div class="row">
            <div class="mb-3 col-md-4">
                <label for="account_number" class="form-label">Account Number <span style="color: red;">*</span></label>
                <input type="number" class="form-control" name="acc_number" id="account_number" required>
            </div>
            <div class="mb-3 col-md-4">
                <label for="acc_holder_name" class="form-label">Account Holder Name</label>
                <input type="text" id="acc_holder_name" class="form-control" name="account_holder">
            </div>
            <div class="mb-3 col-md-4">
                <label for="bank_name" class="form-label">Payee Bank Name</label>
                <select class="form-select form-control select-to" name="bank_name" id="bank_name_value">
                    <option selected value="">Select Payee Bank Name</option>
                    <?php
                    foreach ($banks as $bank) {
                    ?>
                        <option value="<?php echo $bank['id']; ?>">
                            <?php echo $bank['bank_name']; ?></option>
                    <?php
                    } ?>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="mb-3 col-md-4">
                <label for="ifsc_code_value" class="form-label">IFSC Code</label>
                <input type="text" class="form-control" name="ifsc_code" id="ifsc_code_value">
            </div>
            <div class="mb-3 col-md-4">
                <label for="branch_Name_value" class="form-label">Branch Name</label>
                <input type="text" class="form-control" name="branch_Name" id="branch_Name_value">
            </div>
            <div class="mb-3 col-md-4">
                <label for="amount" class="form-label">Amount</label>
                <input type="text" class="form-control" name="amount" id="amount">
            </div>
        </div>

        <div class="row">
            <div class="mb-3 col-md-4">
                <label for="transaction_date" class="form-label">Transaction Date </label>
                <input type="date" class="form-control" name="transaction_date" id="transaction_date">
            </div>
            <div class="mb-3 col-md-4">
                <label for="rrn" class="form-label">RRN</label>
                <input type="number" class="form-control" name="rrn" id="rrn">
            </div>
            <div class="mb-3 col-md-4">
                <label for="to_address">Bank To Address</label>
                <textarea class="form-control" name="to_address" id="to_address" rows="3"></textarea>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-end">
                <button id="add-accountnumber-btn" type="submit" name="key_info" class="btn btn-primary">Add</button>
            </div>
        </div>
    </form>
</div>
<div class="mt-5">
    <table class="table table-bordered" id="ac-table-crime-section">
        <thead>
            <tr>
                <th>Account Number</th>
                <th>Account Holder Name</th>
                <th>Bank Name</th>
                <th>IFSC Code</th>
                <th>Branch Name</th>
                <th>Amount</th>
                <th>Transaction Date</th>
                <th>RRN</th>
                <th>Bank To Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $id = 1;
            foreach ($bankNumbers as $bankNumber) {
            ?>
                <tr>
                    <td class="accnumber"><?php echo $bankNumber["acc_number"] ?></td>
                    <td class="accountholder"><?php echo $bankNumber["account_holder"] ?></td>
                    <td class="bankname"><?php echo $bankNumber["bank_name"] ?></td>
                    <td class="ifsccode"><?php echo $bankNumber["ifsc_code"] ?></td>
                    <td class="branchName"><?php echo $bankNumber["branch_Name"] ?></td>
                    <td class="amount_text"><?php echo $bankNumber["amount"] ?></td>
                    <td class="transactiondate"><?php echo $bankNumber["transaction_date"] ?></td>
                    <td class="rrn_text"><?php echo $bankNumber["rrn"] ?></td>
                    <td class="to_address"><?php echo $bankNumber["to_address"] ?></td>
                    <td>
                        <div class="flex">
                            <form method="post">
                                <input type="hidden" name="acc_delete" value="<?= $bankNumber['id']; ?>">
                                <button title="delete" type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            <button title="edit" value="<?= $bankNumber["id"]; ?>"
                                class="edit-account-number btn btn-dark btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php $id++;
            } ?>
        </tbody>

    </table>
</div>