<?php
include_once '../../function.php';

$recordId = isset($_GET['recordId']) ? $_GET['recordId'] : null;

$recordDetails = selectWhere('record', ['id' => $recordId]);
$victimBank = selectWhere('victim_bank', ['record_id' => $recordId]);
$victimDetails = selectWhere('victim_info', ['record_id' => $recordId]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamil Nadu Police</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-2">
    <div class="container-fluid border p-4">
        <div class="text-center mb-4">
            <h5 class="fw-bold">TAMILNADU POLICE</h5>
            <h6>PETITION RECEIPT</h6>
        </div>

        <!-- Start of Form Fields -->
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Police Station:</div>
            <div class="col-md-6 col-sm-6">TIRUNELVELI</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">District:</div>
            <div class="col-md-6 col-sm-6">CCD - III</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">CSR No.:</div>
            <div class="col-md-6 col-sm-6"><?= $recordDetails ? $recordDetails[0]['case_no'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Date & Time of Receipt:</div>
            <div class="col-md-6 col-sm-6">10-09-2024 17:00</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Place of Occurrence:</div>
            <div class="col-md-6 col-sm-6 ">ONLINE</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Petitioner:</div>
            <div class="col-md-6 col-sm-6 ">MUTHUVEL [25] (S/O) RAMASUBRAMANIYAN, 871A/48, SELVA NAGAR (A), KTC NAGAR,
                TIRUNELVELI
                - 627011, PH - 9894907235</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 fw-bold col-sm-6 ">Counter Petitioner:</div>
            <div class="col-md-6 col-sm-6">Unknown</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Counter Petitioner Description:</div>
            <div class="col-md-6 col-sm-6">PH - 9589939907, HTTPS://CEXIOX522.CC/H/MINE, TELEGRAM ID - @AKANKSHA
                SAXENA20, UPI ID
                - SUMANTATHELA143-4@OKICICI, SUBRATPATEL150@IBL, BABYJ4506@OKHDFCBANK ETC.,</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Nature of the Petition:</div>
            <div class="col-md-6 col-sm-6">MISCELLANEOUS</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6  col-sm-6 fw-bold">Mode of Information:</div>
            <div class="col-md-6 col-sm-6">WRITTEN</div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Gist of the Petition:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['gist_of_case'] : '' ?></div>
        </div>

        <!-- Victim Details -->
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Name:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['name'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Father Name:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['father_name'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Address:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['address'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Village Name:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['village_name'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Pin Code:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['pincode'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Phone Number:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['phone_no'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6  col-sm-6 fw-bold">Age:</div>
            <div class="col-md-6  col-sm-6"><?= $victimDetails ? $victimDetails[0]['age'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6  col-sm-6 fw-bold">Gender:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['gender'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Sub Division:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['sub_division'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Station Limit:</div>
            <div class="col-md-6 col-sm-6"><?= $victimDetails ? $victimDetails[0]['station_limit'] : '' ?></div>
        </div>

        <!-- Victim Bank Details -->
        <h5 class="text-center">Victim Bank Details</h5>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Account Number:</div>
            <div class="col-md-6 col-sm-6"><?= $victimBank ? $victimBank[0]['account_no'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Account Holder Name:</div>
            <div class="col-md-6 col-sm-6"><?= $victimBank ? $victimBank[0]['account_name'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Bank Name:</div>
            <div class="col-md-6 col-sm-6"><?= $victimBank ? $victimBank[0]['bank_name'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">IFSC Code:</div>
            <div class="col-md-6 col-sm-6"><?= $victimBank ? $victimBank[0]['ifsc_code'] : '' ?></div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6 col-sm-6 fw-bold">Branch:</div>
            <div class="col-md-6 col-sm-6"><?= $victimBank ? $victimBank[0]['branch'] : '' ?></div>
        </div>
    </div>
</body>

</html>