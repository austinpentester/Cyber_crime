<?php

include_once 'fun.php';
// Verifying session
if (isset($_COOKIE['role']) && in_array($_COOKIE['role'], ['user', 'admin', 'super_admin'])) {
    if (isset($_COOKIE['user'], $_COOKIE['district'], $_COOKIE['token'])) {
        $user = htmlspecialchars($_COOKIE['user']);
        $district = htmlspecialchars($_COOKIE['district']);
        $role = htmlspecialchars($_COOKIE['role']);
        $token = htmlspecialchars($_COOKIE['token']);

        if (!verfi_session($user, $token, $district, $role)) {
            header('Location: logout.php');
            exit();
        }
    } else {
        header('Location: logout.php');
        exit();
    }
} else {
    header('Location: logout.php');
    exit();
}
include 'conn/conn.php';
include 'function.php';
$results = fetchAndMatch('numbers', 'number');
$accResults = fetchAndMatch('acc_numbers', 'Account_number');
$smsResults = fetchAndMatch('sms', 'sms');
$upiResults = fetchAndMatch('upi', 'upi');
$emailResults = fetchAndMatch('email', 'email');
$dominResults = fetchAndMatch('domin', 'domin');
$socialResults = fetchAndMatch('social_media', 'social_media');
$imei = fetchAndMatch('imei', 'imei');

?>

<?php include 'include/head.php';?>


<body id="page-top">
    <div id="wrapper">
        <?php include 'include/sidebar.php';?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'include/topbar.php';?>
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800 mb-3">Matching List</h1>
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="fir-tab" data-toggle="tab" href="#fir" role="tab"
                                aria-controls="fir" aria-selected="true">Mobile Number</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="csr-tab" data-toggle="tab" href="#csr" role="tab"
                                aria-controls="csr" aria-selected="false">Account Number</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="sms-tab" data-toggle="tab" href="#sms" role="tab"
                                aria-controls="sms" aria-selected="false">SMS</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="upi-tab" data-toggle="tab" href="#upi" role="tab"
                                aria-controls="upi" aria-selected="false">UPI</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="email-tab" data-toggle="tab" href="#email" role="tab"
                                aria-controls="email" aria-selected="false">Email</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="domin-tab" data-toggle="tab" href="#domin" role="tab"
                                aria-controls="domin" aria-selected="false">Domin</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="social-tab" data-toggle="tab" href="#social" role="tab"
                                aria-controls="social" aria-selected="false">Social Media</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="imei-tab" data-toggle="tab" href="#imei" role="tab"
                                aria-controls="imei" aria-selected="false">IMEI</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="fir" role="tabpanel" aria-labelledby="fir-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Mobile Number</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>S.NO</th>
                                                <th>Matching Cases</th>
                                                <th>Number</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
$matchedNumbers = []; // To track already matched numbers
$counter = 1; // Counter for S.NO
foreach ($results as $row) {
    // Check if the number is already matched
    if (!in_array($row['number'], $matchedNumbers)) {
        ?>
                                            <tr>
                                                <td><?php echo $counter++; ?></td>
                                                <td>
                                                    <?php
$matchingCases = [];
        // Loop through results to find matching cases for the current number
        foreach ($results as $innerRow) {
            if ($innerRow['number'] == $row['number']) {
                $matchingCases[] = '<a href="view.php?id=' . $innerRow['case_no'] . '&case=' . $innerRow['case'] . '">' . $innerRow['case'] . $innerRow['FOC_no'] . '</a>';
            }
        }
        echo implode(', ', $matchingCases); // Display matching cases
        ?>
                                                </td>
                                                <td><?php echo $row['number']; ?></td>
                                            </tr>
                                            <?php
// Add the current number to the list of matched numbers
        $matchedNumbers[] = $row['number'];
    }
}
?>
                                        </tbody>
                                    </table>


                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="csr" role="tabpanel" aria-labelledby="csr-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Account Number</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable2" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>Matching Cases</th>
                                                    <th>Account Number</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
$matchedNumbers = []; // To track already matched numbers
$counter = 1; // Counter for S.NO
foreach ($accResults as $row) {
    // Check if the number is already matched
    if (!in_array($row['Account_number'], $matchedNumbers)) {
        ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <?php
$matchingCases = [];
        // Loop through results to find matching cases for the current number
        foreach ($accResults as $innerRow) {
            if ($innerRow['Account_number'] == $row['Account_number']) {
                $matchingCases[] = '<a href="view.php?id=' . $innerRow['case_no'] . '&case=' . $innerRow['case'] . '">' . $innerRow['case'] . $innerRow['FOC_no'] . '</a>';
            }
        }
        echo implode(', ', $matchingCases); // Display matching cases
        ?>
                                                    </td>
                                                    <td><?php echo $row['Account_number']; ?></td>
                                                </tr>
                                                <?php
// Add the current number to the list of matched numbers
        $matchedNumbers[] = $row['Account_number'];
    }
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="sms" role="tabpanel" aria-labelledby="sms-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">SMS</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable3" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>Matching Cases</th>
                                                    <th>SMS</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
$matchedNumbers = []; // To track already matched numbers
$counter = 1; // Counter for S.NO
foreach ($smsResults as $row) {
    // Check if the number is already matched
    if (!in_array($row['sms'], $matchedNumbers)) {
        ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <?php
$matchingCases = [];
        // Loop through results to find matching cases for the current number
        foreach ($smsResults as $innerRow) {
            if ($innerRow['sms'] == $row['sms']) {
                $matchingCases[] = '<a href="view.php?id=' . $innerRow['case_no'] . '&case=' . $innerRow['case'] . '">' . $innerRow['case'] . $innerRow['FOC_no'] . '</a>';
            }
        }
        echo implode(', ', $matchingCases); // Display matching cases
        ?>
                                                    </td>
                                                    <td><?php echo $row['sms']; ?></td>
                                                </tr>
                                                <?php
// Add the current number to the list of matched numbers
        $matchedNumbers[] = $row['sms'];
    }
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="upi" role="tabpanel" aria-labelledby="upi-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">UPI</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable4" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>Matching Cases</th>
                                                    <th>UPI</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
$matchedNumbers = []; // To track already matched numbers
$counter = 1; // Counter for S.NO
foreach ($upiResults as $row) {
    // Check if the number is already matched
    if (!in_array($row['upi'], $matchedNumbers)) {
        ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <?php
$matchingCases = [];
        // Loop through results to find matching cases for the current number
        foreach ($upiResults as $innerRow) {
            if ($innerRow['upi'] == $row['upi']) {
                $matchingCases[] = '<a href="view.php?id=' . $innerRow['case_no'] . '&case=' . $innerRow['case'] . '">' . $innerRow['case'] . $innerRow['FOC_no'] . '</a>';
            }
        }
        echo implode(', ', $matchingCases); // Display matching cases
        ?>
                                                    </td>
                                                    <td><?php echo $row['upi']; ?></td>
                                                </tr>
                                                <?php
// Add the current number to the list of matched numbers
        $matchedNumbers[] = $row['upi'];
    }
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="email" role="tabpanel" aria-labelledby="email-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Email</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable5" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>Matching Cases</th>
                                                    <th>Email</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
$matchedNumbers = []; // To track already matched numbers
$counter = 1; // Counter for S.NO
foreach ($emailResults as $row) {
    // Check if the number is already matched
    if (!in_array($row['email'], $matchedNumbers)) {
        ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <?php
$matchingCases = [];
        // Loop through results to find matching cases for the current number
        foreach ($emailResults as $innerRow) {
            if ($innerRow['email'] == $row['email']) {
                $matchingCases[] = '<a href="view.php?id=' . $innerRow['case_no'] . '&case=' . $innerRow['case'] . '">' . $innerRow['case'] . $innerRow['FOC_no'] . '</a>';
            }
        }
        echo implode(', ', $matchingCases); // Display matching cases
        ?>
                                                    </td>
                                                    <td><?php echo $row['email']; ?></td>
                                                </tr>
                                                <?php
// Add the current number to the list of matched numbers
        $matchedNumbers[] = $row['email'];
    }
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="domin" role="tabpanel" aria-labelledby="domin-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Domin</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable6" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>Matching Cases</th>
                                                    <th>Domin</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
$matchedNumbers = []; // To track already matched numbers
$counter = 1; // Counter for S.NO
foreach ($dominResults as $row) {
    // Check if the number is already matched
    if (!in_array($row['domin'], $matchedNumbers)) {
        ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <?php
$matchingCases = [];
        // Loop through results to find matching cases for the current number
        foreach ($dominResults as $innerRow) {
            if ($innerRow['domin'] == $row['domin']) {
                $matchingCases[] = '<a href="view.php?id=' . $innerRow['case_no'] . '&case=' . $innerRow['case'] . '">' . $innerRow['case'] . $innerRow['FOC_no'] . '</a>';
            }
        }
        echo implode(', ', $matchingCases); // Display matching cases
        ?>
                                                    </td>
                                                    <td><?php echo $row['domin']; ?></td>
                                                </tr>
                                                <?php
// Add the current number to the list of matched numbers
        $matchedNumbers[] = $row['domin'];
    }
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Social Media</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable7" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>Matching Cases</th>
                                                    <th>Social Media</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
$matchedNumbers = []; // To track already matched numbers
$counter = 1; // Counter for S.NO
foreach ($socialResults as $row) {
    // Check if the number is already matched
    if (!in_array($row['social_media'], $matchedNumbers)) {
        ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <?php
$matchingCases = [];
        // Loop through results to find matching cases for the current number
        foreach ($socialResults as $innerRow) {
            if ($innerRow['social_media'] == $row['social_media']) {
                $matchingCases[] = '<a href="view.php?id=' . $innerRow['case_no'] . '&case=' . $innerRow['case'] . '">' . $innerRow['case'] . $innerRow['FOC_no'] . '</a>';
            }
        }
        echo implode(', ', $matchingCases); // Display matching cases
        ?>
                                                    </td>
                                                    <td><?php echo $row['social_media']; ?></td>
                                                </tr>
                                                <?php
// Add the current number to the list of matched numbers
        $matchedNumbers[] = $row['social_media'];
    }
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="imei" role="tabpanel" aria-labelledby="imei-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">IMEI</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable8" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>Matching Cases</th>
                                                    <th>IMEI</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
$matchedNumbers = []; // To track already matched numbers
$counter = 1; // Counter for S.NO
foreach ($imei as $row) {
    // Check if the number is already matched
    if (!in_array($row['imei'], $matchedNumbers)) {
        ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>
                                                    <td>
                                                        <?php
$matchingCases = [];
        // Loop through results to find matching cases for the current number
        foreach ($smsResults as $innerRow) {
            if ($innerRow['imei'] == $row['imei']) {
                $matchingCases[] = '<a href="view.php?id=' . $innerRow['case_no'] . '&case=' . $innerRow['case'] . '">' . $innerRow['case'] . $innerRow['FOC_no'] . '</a>';
            }
        }
        echo implode(', ', $matchingCases); // Display matching cases
        ?>
                                                    </td>
                                                    <td><?php echo $row['imei']; ?></td>
                                                </tr>
                                                <?php
// Add the current number to the list of matched numbers
        $matchedNumbers[] = $row['imei'];
    }
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include 'include/footer.php';?>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script>
    $(document).ready(function() {
        $('#dataTable1').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    $(document).ready(function() {
        $('#dataTable2').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    $(document).ready(function() {
        $('#dataTable3').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    $(document).ready(function() {
        $('#dataTable4').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    $(document).ready(function() {
        $('#dataTable5').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    $(document).ready(function() {
        $('#dataTable6').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    $(document).ready(function() {
        $('#dataTable7').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    $(document).ready(function() {
        $('#dataTable8').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    </script>

</body>

</html>