<?php

include_once '../../function.php';
include_once '../../helperFunction/Helper.php';
$recordId = isset($_GET['record_id'])  ? $_GET['record_id'] : '';
$applicationId = isset($_GET['applicationId'])  ? $_GET['applicationId'] : '';
$socialMediaName = selectWhere('add_application', ['id' => $applicationId]);
$recordDetails = selectWhere('record', ['id' => $recordId]);
$victimDetails = selectWhere('victim_info', ['record_id' => $recordId]);
$socialMediaRequestaccounts = selectWhere('social_media', ['record_id' => $recordId, 'add_application_id' => $applicationId]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Police Department Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .body {
            background-color: #f4f4f9;
            color: #333;
            line-height: 1.6;
        }

        .export-container {
            max-width: 1200px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .export-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }

        .header-text p {
            margin-bottom: 10px;
        }

        .header-logo img {
            max-width: 100px;
        }

        .export-title {
            text-align: center;
            margin-bottom: 20px;
            color: #222;
        }

        .export-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .export-table th,
        .export-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .export-table th {
            background: #f4f4f9;
        }

        .export-table tr:nth-child(even) {
            background: #f9f9f9;
        }

        .export-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9em;
            color: #555;
        }
    </style>
</head>
<?php
include_once '../../include/head.php';
?>

<body class="body">
    <div class="export-container">
        <!-- Header Section -->
        <h3 class="export-title">TAMILNADU POLICE DEPARTMENT</h3>

        <header class="export-header">
            <div class="header-text">
                <p><strong>From:</strong><br>
                    Inspector of Police,<br>
                    Cyber Crime Police Station,<br>
                    District Police Office,<br>
                    Tirunelveli District-627002<br>
                    Email: shoccpstnv.dgp@tn.gov.in</p>
            </div>
            <div class="header-logo">
                <img src="../../logo.png" alt="Police Logo">
            </div>
            <div class="header-text" style="width: 250px;">
                <p><strong>To:</strong><br>
                    The Nodal officer <?= $socialMediaName[0]['social_media'] ?></p>

            </div>
        </header>

        <!-- Reference Section as Table -->
        <section class="reference-section">
            <h4>References:</h4>
            <table class="export-table">
                <thead>
                    <tr>
                        <th>CSR No</th>
                        <th>NCRP Ack No</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Cyber Crime Police station
                            <?php
                            if ($recordDetails && isset($recordDetails[0])) {
                                $caseType = $recordDetails[0]['case_type'] === 'csr' ? 'CSR' : 'FIR';
                                $caseNo = $recordDetails[0]['case_no'] ?? 'N/A';
                                $yearOfRecord = $recordDetails[0]['year_of_recod'] ?? 'N/A';
                                echo "$caseType NO: $caseNo/$yearOfRecord";
                            }
                            ?></td>
                        <td><?= $recordDetails[0]['ncrp_no'] ?></td>
                    </tr>
                </tbody>
            </table>
        </section>
        <section>
            <h3 style="margin-top: 15px;" class="export-title">U/s 94 BNSS</h3>
            <p><?= $victimDetails[0]['gist_of_case'] ?>
                <strong>“<?= idTOValue($conn, 'sub_Category', 'sub_category', 'id', $recordDetails[0]['sub_type']) ?>.”</strong>
            </p>
        </section>
        <!-- Details Section -->
        <section class="details-section">
            <table class="export-table">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Suspect Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($socialMediaRequestaccounts as $socialMediaRequestaccount) {
                    ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?php echo $socialMediaRequestaccount['link'] ?></td>
                        </tr>
                    <?php $i++;
                    } ?>
                </tbody>
            </table>
        </section>
    </div>
</body>

</html>