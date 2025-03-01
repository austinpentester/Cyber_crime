<form method="post" action="">
    <input type="hidden" name="record_id" value="<?= $recordId ?>">
    <input type="hidden" name="request_type" value="save">
    <div class="form-check form-group mt-3">
        <?php if (isset($victimDetails[0]['is_victim']) && $victimDetails[0]['is_victim'] == 1) { ?>
            <input class="form-check-input" type="checkbox" id="is_victim" checked>

        <?php } else {
        ?>
            <input class="form-check-input" type="checkbox" id="is_victim">

        <?php
        } ?>
        <label class="form-check-label" for="is_victim">
            Are You Not Victim
        </label>
    </div>
    <div id="complainant" class="d-none mt-4 ">
        <div class="form-group">
            <label for="complainant-name">Complainant Name <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="complainant-name" name="complainant_name"
                placeholder="Enter Complainant Name"
                value="<?php echo $victimDetails ? $victimDetails[0]['complainant_name'] : ''; ?>">
        </div>

        <div class="form-group">
            <label for="complainant-father-name">Complainant Father Name <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="complainant-father-name" name="complainant_father_name"
                placeholder="Enter Complainant Father Name"
                value="<?php echo $victimDetails ? $victimDetails[0]['complainant_father_name'] : ''; ?>">
        </div>

        <div class="form-group">
            <label for="complainant-phone-number">Complainant Phone Number <span style="color: red;">*</span></label>
            <input type="tel" class="form-control" id="complainant-phone-number" name="complainant_phone_number"
                placeholder="Enter Complainant Phone Number"
                value="<?php echo $victimDetails ?  $victimDetails[0]['complainant_phone_number'] : ''; ?>">
        </div>

        <div class="form-group">
            <label for="subDivision">Complainant Relation <span style="color: red;">*</span></label>
            <select class="form-control" name="complainant_relation" id="Complainant_relation">
                <option selected value="<?php echo $Complainant_relation; ?>">
                    <?php echo !empty($victimDetails) ? $victimDetails[0]['complainant_phone_number'] : 'Select Relation'; ?>
                </option>

                <option value="Parent">Parent</option>
                <option value="Child">Child</option>
                <option value="Sibling">Sibling</option>
                <option value="Grandparent">Grandparent</option>
                <option value="Husband">Husband</option>
                <option value="Wife">Wife</option>
                <option value="Friends">Friend</option>
                <option value="Other">Other</option>

            </select>
        </div>
        <div class="form-group mb-5">
            <label for="complainant-address">Complainant Address <span style="color: red;">*</span></label>
            <textarea class="form-control" id="victim-address" name="complainant_address"
                rows="3"><?php echo $victimDetails ? $victimDetails[0]['complainant_address'] : ''; ?></textarea>

        </div>
        <h5 class="text-center h3">Victim Information</h5>
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            <label for="victim-name">Name <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="victim-name" name="name" placeholder="Enter Name"
                value="<?php echo $victimDetails ? $victimDetails[0]['name'] : '';  ?>" required>
        </div>
        <div class="form-group col-md-6">
            <label for="victim-father-name">Father Name <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="victim-father-name" name="father_name"
                placeholder="Enter Father Name"
                value="<?php echo $victimDetails ? $victimDetails[0]['father_name'] : '';  ?>" required>
        </div>

        <div class="form-group col-md-6">
            <label for="victim-address">Address <span style="color: red;">*</span></label>
            <textarea class="form-control" id="victim-address" name="address" rows="3"
                required><?php echo $victimDetails ? $victimDetails[0]['address'] : '';  ?></textarea>
        </div>
        <div class="form-group col-md-6">
            <label for="victim-village-name">Village Name <span style="color: red;">*</span></label>
            <input type="text" class="form-control" id="victim-village-name" name="village_name"
                placeholder="Enter Village Name"
                value="<?php echo $victimDetails ? $victimDetails[0]['village_name'] : ''; ?>" required>
        </div>
        <div class="form-group col-md-6">
            <label for="victim-pin-code">Pin Code <span style="color: red;">*</span></label>
            <input type="number" class="form-control" id="victim-pin-code" name="pincode" placeholder="Enter Pin Code"
                value="<?php echo $victimDetails ? $victimDetails[0]['pincode'] : ''; ?>" required>
        </div>
        <div class="form-group col-md-6">
            <label for="victim-phone-number">Phone Number <span style="color: red;">*</span></label>
            <input type="number" class="form-control" id="victim-phone-number" name="phone_no"
                placeholder="Enter Phone Number"
                value="<?php echo $victimDetails ? $victimDetails[0]['phone_no'] : ''; ?>" required>
        </div>
        <div class="form-group col-md-6">
            <label for="victim-age">Age <span style="color: red;">*</span></label>
            <input type="number" class="form-control" id="victim-age" name="age" placeholder="Age"
                value="<?php echo $victimDetails ? $victimDetails[0]['age'] : ''; ?>" required>
        </div>

        <div class="form-check form-check-inline mt-3 mb-3">

            <input class="form-check-input" type="radio" name="gender" id="male" value="male"
                <?php echo ($victimDetails[0]['gender'] ?? '') === 'male' ? 'checked' : ''; ?> <label
                class="form-check-label" for="male">
            Male
            </label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="gender" id="female" value="female"
                <?php echo ($victimDetails[0]['gender'] ?? '') == 'female' ? 'checked' : ''; ?>>
            <label class="form-check-label" for="female">
                Female
            </label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="gender" id="Transgender" value="Transgender"
                <?php echo ($victimDetails[0]['gender'] ?? '') == 'Transgender' ? 'checked' : ''; ?>>
            <label class="form-check-label" for="Transgender">
                Transgender
            </label>
        </div>
        <div class="form-group col-md-6">
            <label for="sub-division-fetch">Sub Division <span style="color: red;">*</span></label>
            <select class="form-select form-control select-to" name="sub_division" id="sub-division-fetch" required>
                <option selected value="<?php echo $victimDetails ? $victimDetails[0]['sub_division'] : ''; ?>">
                    <?php echo $victimDetails ? idTOValue($conn, 'Division', 'sub_division', 'id', $victimDetails[0]['sub_division']) : ''; ?>
                </option>
                <?php
                foreach ($subDivisions as $subDivision) {
                ?>
                    <option value="<?php echo $subDivision['id']; ?>">
                        <?php echo idTOValue($conn, 'Division', 'sub_division', 'id', $subDivision['id']) ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group  col-md-6">
            <label for="station-Limit">Station Limit <span style="color: red;">*</span></label>
            <select class="form-select form-control select-to" id="station-Limit" name="station_limit" required>
                <option selected value="<?php echo $victimDetails ? $victimDetails[0]['station_limit'] : ''; ?>">
                    <?php echo $victimDetails ? idTOValue($conn, 'station_limit', 'station_limit', 'id', $victimDetails[0]['station_limit']) : ''; ?>
                </option>
            </select>
        </div>
        <div class="form-group  col-md-12">
            <label for="victim-gist">Gist Of Case <span style="color: red;">*</span></label>
            <textarea class="form-control" id="victim-gist" name="gist_of_case" rows="5"
                required><?php echo $victimDetails ? $victimDetails[0]['gist_of_case'] : ''; ?></textarea>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>