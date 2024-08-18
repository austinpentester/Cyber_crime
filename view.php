<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conn/conn.php';
include 'function.php';
include 'fun.php';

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

// Fetch data from Database
$id = $_GET['id'];
$case = ($_GET['case'] == 'FIR') ? 'fir' : 'csr';

$caseString = ($_GET['case'] == 'FIR') ? 'FIR' : 'CSR';

// Prepare and execute the SQL statement to fetch case details
$sql = "SELECT * FROM $case WHERE id = $id";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {

        $name = $row['name'];
        $father_name = $row['father_name'];
        $phone_no = $row['phone_no'];
        $village_name = $row['village_name'];
        $pincode = $row['pincode'];
        $sub_div = $row['sub_div'];
        $station_limit = $row['station_limit'];
        $address = $row['address'];
        $action_taken = $row['action_taken'];

        //complainant info
        $are_You_Not_Victim = $row['Are_You_Not_Victim'];
        $complainant_Name = $row['Complainant_Name'];
        $complainant_Father_Name = $row['Complainant_Father_Name'];
        $complainant_Phone_Number = $row['Complainant_Phone_Number'];
        $complainant_Address = $row['Complainant_Address'];

        $action_taken = $row['action_taken'];

        $age = $row['age'];
        $gender = $row['gender'];
        $gist = $row['gist_of_case'];

        // this info are if accused arrested
        $arrested_date = $row['Arrested_Date'];
        $arrested_place = $row['Arrested_Place'];
        $accused_name = $row['Accused_Name'];
        $acccused_address = $row['Accused_Address'];
        $acccused_phone = $row['Accused_Phone'];
        $acccused_passport = $row['Accused_Passport'];
        $acccused_IMEI = $row['Accused_IMEI'];
        $acccused_UPI = $row['Accused_UPI'];

        // this info are FOC inforamition
        //  $csr_no = $row['csr_no'];
        $ncrp_no = $row['ncrp_no'];
        $place_of_Occurance = $row['place_of_Occurance'];
        $date_of_Occurance = $row['date_of_Occurance'];
        $dir = $row['DIR'];
        $complint_type = $row['complint_type'];
        $money_lost = $row['money_lost'];
        $case_type = $row['case_type'];
        $remark = $row['remark'];
        $investigator = $row['investigator'];

        if (isset($_GET['case']) && $_GET['case'] == 'FIR') {
            $case = "FIR " . $row['fir_no'];
        } elseif (isset($_GET['case']) && $_GET['case'] == 'CSR') {
            $case = "CSR " . $row['csr_no'];
        }
    }
}

// user information

$sql = "SELECT * FROM `users` WHERE id = '$investigator'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {

        $user_number = $row['phone_number'];
        $full_name = $row['full_name'];
        $station_Limit = $row['station_Limit'];
        $sub_division = $row['sub_division'];
    }
}

?>



<?php include 'include/head.php';
?>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php
// include 'include/sidebar.php';
?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php
include 'include/topbar.php';
?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Case Details</h1>


                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary mb-3">Case View</h6>
                        </div>
                        <div class="card-body">
                            <h1 class="h3 mb-4 text-gray-800">Investigator Information</h1>
                            <div class="row">


                                <div class="col-md-4 mt-2">
                                    <div class="card border-left-danger shadow py-2">
                                        <div class="card-body">
                                            <div class="font-weight-bold text-danger text-uppercase mb-1">
                                                Investigator Name</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?=$full_name?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 mt-2">
                                    <div class="card border-left-danger shadow py-2">
                                        <div class="card-body">
                                            <div class="font-weight-bold text-danger text-uppercase mb-1">
                                                Sub Division</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?=$sub_division?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-2">
                                    <div class="card border-left-danger shadow py-2">
                                        <div class="card-body">
                                            <div class="font-weight-bold text-danger text-uppercase mb-1">
                                                Station Limit</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"> <?=$station_Limit?>
                                            </div>
                                        </div>
                                    </div>
                                </div>




                                <div class="col-md-4 mt-2">
                                    <div class="card border-left-danger shadow py-2">
                                        <div class="card-body">
                                            <div class="font-weight-bold text-danger text-uppercase mb-1">
                                                Investigator Phone Number</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?=$user_number?></div>
                                        </div>
                                    </div>
                                </div>





                            </div>
                            <!-- investigator row end -->
                            <h1 class="h3 mb-4 text-gray-800 mt-5">Case Information</h1>

                            <div class="row mb-5">
                                <div class="col-md-4 mt-2">
                                    <div class="card border-left-danger shadow py-2">
                                        <div class="card-body">
                                            <div class="font-weight-bold text-danger text-uppercase mb-1">
                                                Case Status</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?=$action_taken?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mt-2">
                                    <div class="card border-left-danger shadow py-2">
                                        <div class="card-body">
                                            <div class="font-weight-bold text-danger text-uppercase mb-1">
                                                Case No</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $case; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 mt-2">
                                    <div class="card border-left-danger shadow py-2">
                                        <div class="card-body">
                                            <div class="font-weight-bold text-danger text-uppercase mb-1">
                                                NCRP NO</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?=$ncrp_no?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>




                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Data</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Place Of Occurance</td>
                                                <td><?=$place_of_Occurance?></td>
                                            </tr>
                                            <tr>
                                                <td>Date Of Occurance</td>
                                                <td><?=$date_of_Occurance?></td>
                                            </tr>
                                            <tr>
                                                <td>DIR</td>
                                                <td><?=$dir?></td>
                                            </tr>
                                            <tr>
                                                <td>Complint Type</td>
                                                <td><?=$complint_type?></td>
                                            </tr>
                                            <tr>
                                                <td>Case Type</td>
                                                <td><?=$case_type?></td>
                                            </tr>

                                            <tr>
                                                <td>Money Lost</td>
                                                <td><?=$money_lost?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Sub Division</th>
                                                <td> <?=$sub_div?></td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Station Limit</th>
                                                <td> <?=$station_limit?></td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Remark</th>
                                                <td> <?=$remark?></td>

                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Victim Info</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">Name</th>
                                                <td><?=$name?></td>

                                            </tr>

                                            <tr>
                                                <th scope="row">Father Name</th>
                                                <td> <?=$father_name?></td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Age</th>
                                                <td> <?=$age?></td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Gender</th>
                                                <td> <?=$gender?></td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Phone</th>
                                                <td> <?=$phone_no?></td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Village Name</th>
                                                <td> <?=$village_name?></td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Pincode</th>
                                                <td> <?=$pincode?></td>

                                            </tr>

                                            <tr>
                                                <th scope="row">Address</th>
                                                <td> <?=$address?></td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Gist Of Case</th>
                                                <td> <?=$gist?></td>

                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>


                            <!-- row for complinder data -->
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <td>Complainant Info</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="col">Complainant Name</th>
                                                <td><?=$complainant_Name?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Complainant Father Name</th>
                                                <td><?=$complainant_Father_Name?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Complainant Phone</th>
                                                <td><?=$complainant_Phone_Number?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Complainant Address</th>
                                                <td><?=$complainant_Address?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <td>Accused Info</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="col">Arrested Name</th>
                                                <td><?=$accused_name?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Arrested Date</th>
                                                <td><?=$arrested_date?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Arrested Place</th>
                                                <td><?=$arrested_place?></td>
                                            </tr>

                                            <tr>
                                                <th scope="col">Accused Address</th>
                                                <td><?=$acccused_address?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Accused Phone</th>
                                                <td><?=$acccused_phone?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Accused Passport</th>
                                                <td><?=$acccused_passport?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Accused IMEI</th>
                                                <td><?=$acccused_IMEI?></td>
                                            </tr>
                                            <tr>
                                                <th scope="col">Accused UPI</th>
                                                <td><?=$acccused_UPI?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- row for complinder row End............ -->

                            <h1 class="h3 mb-4 text-gray-800 mt-5">Accused Information</h1>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">Number</th>


                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$numbers = fetch_data('numbers', $id, $caseString);

foreach ($numbers as $number) {

    echo "<tr>
                                                <td>" . $number['number'] . "</td>


                                                </tr>";
}

?>
                                        </tbody>
                                    </table>
                                </div>


                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">UPI ID</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$numbers = fetch_data('upi', $id, $caseString);

foreach ($numbers as $number) {

    echo "<tr>
                                                <td>" . $number['upi'] . "</td>


                                                </tr>";
}

?>
                                        </tbody>
                                    </table>
                                </div>


                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">SMS Header</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$numbers = fetch_data('sms', $id, $caseString);

foreach ($numbers as $number) {

    echo "<tr>
                                                <td>" . $number['sms'] . "</td>


                                                </tr>";
}

?>

                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">Email</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$numbers = fetch_data('email', $id, $caseString);

foreach ($numbers as $number) {

    echo "<tr>
                                                <td>" . $number['email'] . "</td>


                                                </tr>";
}

?>

                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">Account Number</th>
                                                <th scope="col">Account Holder Name</th>
                                                <th scope="col">Bank Name</th>
                                                <th scope="col">Branch Name</th>
                                                <th scope="col">IFSC COde</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$numbers = fetch_data('acc_numbers', $id, $caseString);

foreach ($numbers as $number) {

    echo "<tr>
                                                <td>" . $number['Account_number'] . "</td>
                                                <td>" . $number['account_holder'] . "</td>
                                                <td>" . $number['bank_name'] . "</td>
                                                <td>" . $number['branch_Name'] . "</td>
                                                <td>" . $number['ifsc_code'] . "</td>


                                                </tr>";
}

?>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">Application</th>
                                                <th scope="col">Social Media</th>
                                                <th scope="col">Profile Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$numbers = fetch_data('social_media', $id, $caseString);

foreach ($numbers as $number) {

    echo "<tr>
                                                <td>" . $number['app'] . "</td>
                                                <td>" . $number['social_media'] . "</td>
                                                <td>" . $number['profile'] . "</td>


                                                </tr>";
}

?>
                                        </tbody>
                                    </table>
                                </div>





                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">Domin</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$numbers = fetch_data('domin', $id, $caseString);

foreach ($numbers as $number) {

    echo "<tr>
                                                <td>" . $number['domin'] . "</td>


                                                </tr>";
}

?>

                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-6">
                                    <table class="table table-hover table-bordered ">
                                        <thead>
                                            <tr>
                                                <th scope="col">IMEI Number</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
$numbers = fetch_data('imei', $id, $caseString);

foreach ($numbers as $number) {

    echo "<tr>
                                                <td>" . $number['imei'] . "</td>


                                                </tr>";
}

?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row mt-5">
                                <div class="col d-flex justify-content-center">
                                    <button type="button" class="btn btn-dark" onclick="window.print()">Print</button>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->


            </div>
            <!-- End of Main Content -->
            <script>
            // Hide the alert after 3 seconds
            setTimeout(function() {
                var alertElement = document.getElementById('alertMessage');
                if (alertElement) {
                    alertElement.style.display = 'none';
                }
            }, 3000); // 3000 milliseconds = 3 seconds
            </script>
            <!-- Footer -->
            <?php
include 'include/footer.php';
?>
            <!-- End of Footer -->