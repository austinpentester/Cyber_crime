<?php

include_once '../../function.php';
include_once '../../helperFunction/Helper.php';
$recordId = isset($_GET['record_id'])  ? $_GET['record_id'] : '';
$bankId = isset($_GET['ifsc_code'])  ? $_GET['ifsc_code'] : '';
$recordDetails = selectWhere('record', ['id' => $recordId]);
$bankRequestaccounts = selectWhere('acc_numbers', ['record_id' => $recordId, 'ifsc_code' => $bankId]);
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
                    <?php echo $bankRequestaccounts[0]['to_address'] ?></p>
            </div>
        </header>

        <!-- Title -->

        <!-- Subject Section -->
        <section>
            <h3 class="export-title">U/s 94 BNSS</h3>
            <p><strong>Sub:</strong> Police - Tirunelveli - Cyber Crime Police station – – Requisition to Debit Freeze
                the account & Details --Regarding.</p>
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
                        <td>S.No</td>
                        <th>Transaction Date</th>
                        <th>Payer Account No</th>
                        <th>RRN</th>
                        <th>Amount</th>
                        <th>Payee Bank</th>
                        <th>Payee Account Number</th>
                        <th>Payee Ifsc</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach ($bankRequestaccounts as $bankRequestaccount) {
                    ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $bankRequestaccount['transaction_date'] ?></td>
                            <td><?= $bankRequestaccount['acc_number'] ?><br><?= $bankRequestaccount['ifsc_code'] ?></td>
                            <td><?= $bankRequestaccount['rrn'] ?></td>
                            <td>₹<?= $bankRequestaccount['amount'] ?></td>
                            <td><?= idTOValue($conn, 'bank_name', 'bank_names', 'id', $bankRequestaccount['bank_name']) ?>
                            </td>
                            <td><?= $bankRequestaccount['acc_number'] ?></td>
                            <td><?= $bankRequestaccount['ifsc_code'] ?></td>
                        </tr>
                    <?php $i++;
                    } ?>

                    <!-- Add other rows here -->
                </tbody>
            </table>
        </section>
    </div>
</body>

</html>