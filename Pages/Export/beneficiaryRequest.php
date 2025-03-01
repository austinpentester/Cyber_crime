<?php

include_once '../../function.php';
include_once '../../helperFunction/Helper.php';
$recordId = isset($_GET['record_id'])  ? $_GET['record_id'] : '';
$recordDetails = selectWhere('record', ['id' => $recordId]);
$beneficiaryRequest = selectWhere('beneficiary_request', ['record_id' => $recordId]);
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
            <div class="header-text">
                <p><strong>To:</strong><br>
                    The Nodal Officer,<br>
                    NPCI Nodal Officer,<br>
                    1001 A B Wing 10th Floor,<br>
                    The Capital, Mumbai, Maharashtra 400051<br>
                    Email: lea@npci.org.in</p>
            </div>
        </header>

        <!-- Title -->

        <!-- Subject Section -->
        <section>
            <h3 class="export-title">U/s 94 BNSS</h3>
            <p><strong>Sub:</strong> Police - Tirunelveli - Cyber Crime Police station – Requisition to Provide the
                Beneficiary Account Detail for the UPI Transaction – Details --Regarding.</p>
        </section>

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

        <!-- Details Section -->
        <section class="details-section">
            <p>With the above reference cited, received a complaint related to
                <strong>“<?= idTOValue($conn, 'sub_Category', 'sub_category', 'id', $recordDetails[0]['sub_type']) ?>.”</strong>
            </p>
            <table class="export-table">
                <thead>
                    <tr>
                        <th>Complaint No</th>
                        <th>Mode of Transfer</th>
                        <th>From Account Number</th>
                        <th>To Account</th>
                        <th>Transaction ID</th>
                        <th>Date</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($beneficiaryRequest as $beneficiary) {
                    ?>
                        <tr>
                            <td>
                                <?php
                                if ($recordDetails && isset($recordDetails[0])) {
                                    $caseType = $recordDetails[0]['case_type'] === 'csr' ? 'CSR' : 'FIR';
                                    $caseNo = $recordDetails[0]['case_no'] ?? 'N/A';
                                    $yearOfRecord = $recordDetails[0]['year_of_recod'] ?? 'N/A';
                                    echo "$caseType NO: $caseNo/$yearOfRecord";
                                }
                                ?>


                            </td>
                            <td><?= idTOValue($conn, 'name', 'payment_mode', 'id', $beneficiary['mode_of_transfer']) ?></td>
                            <td><?= $beneficiary['form_account_number'] ?><br><?= $beneficiary['ifsc_code'] ?></td>
                            <td><?= $beneficiary['to_account'] ?></td>
                            <td><?= $beneficiary['transaction_id'] ?></td>
                            <td><?= $beneficiary['date'] ?></td>
                            <td>₹<?= $beneficiary['amount'] ?></td>
                        </tr>
                    <?php } ?>

                    <!-- Add other rows here -->
                </tbody>
            </table>
        </section>

        <!-- Footer -->
        <footer class="export-footer">
            <p><strong>Kindly provide the above transaction beneficiary account and branch details.</strong></p>
        </footer>
    </div>
</body>

</html>