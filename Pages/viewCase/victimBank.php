<div class="mt-3">
    <form method="post" action="functions/ViewcaseFunction.php">
        <input type="hidden" name="record_id" value="<?php echo $recordId; ?>">
        <input type="hidden" name="request_type" value="victim_bank">

        <div class="row">
            <div class="mb-3 col-md-4">
                <label for="account_no" class="form-label">Account Number <span style="color: red;">*</span></label>
                <input type="number" class="form-control" name="account_no" id="account_no"
                    value="<?php echo $victimBank[0]['account_no'] ? $victimBank[0]['account_no'] : ''; ?>" required>
            </div>

            <div class="mb-3 col-md-4">
                <label for="account_name" class="form-label">Account Holder Name <span
                        style="color: red;">*</span></label>
                <input type="text" class="form-control" name="account_name" id="account_name"
                    value="<?php echo $victimBank[0]['account_name'] ? $victimBank[0]['account_name'] : ''; ?>"
                    required>
            </div>

            <div class="mb-3 col-md-4">
                <label for="bank_name" class="form-label">Bank Name <span style="color: red;">*</span></label>
                <input type="text" class="form-control" name="bank_name" id="bank_name"
                    value="<?php echo $victimBank[0]['bank_name'] ? $victimBank[0]['bank_name'] : ''; ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="mb-3 col-md-4">
                <label for="ifsc_code" class="form-label">IFSC Code <span style="color: red;">*</span></label>
                <input type="text" class="form-control" name="ifsc_code" id="ifsc_code"
                    value="<?php echo $victimBank[0]['ifsc_code'] ? $victimBank[0]['ifsc_code'] : ''; ?>" required>
            </div>

            <div class="mb-3 col-md-4">
                <label for="branch" class="form-label">Branch Name <span style="color: red;">*</span></label>
                <input type="text" class="form-control" name="branch" id="branch"
                    value="<?php echo $victimBank[0]['branch'] ? $victimBank[0]['branch'] : ''; ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="mb-3">
                <label for="submit" class="form-label" style="visibility: hidden;">Submit</label>
                <button type="submit" class="btn btn-primary w-100">Save</button>
            </div>
        </div>
    </form>
</div>