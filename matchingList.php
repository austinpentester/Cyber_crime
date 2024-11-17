<?php
include_once './helperFunction/Helper.php';
include_once 'fun.php';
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


function matchingList($conn, $slug, $table, $keyValue)
{
    $sql = "SELECT record_id, $keyValue FROM $table WHERE slug='$slug'";
    $result = mysqli_query($conn, $sql);

    $groupedByValue = [];

    while ($row = mysqli_fetch_assoc($result)) {
        if (!isset($groupedByValue[$row[$keyValue]])) {
            $groupedByValue[$row[$keyValue]] = [];
        }
        $groupedByValue[$row[$keyValue]][] = $row['record_id'];
    }

    $matches = [];
    foreach ($groupedByValue as $keyValue => $recordIds) {
        if (count($recordIds) > 1) {
            $matches[$keyValue] = $recordIds;
        }
    }
    return $matches;
}

$numbers = matchingList($conn, 'number', 'key_informations', 'key_value');
$smsHeader = matchingList($conn, 'sms_header', 'key_informations', 'key_value');
$upiIds = matchingList($conn, 'upi', 'key_informations', 'key_value');
$emailIds = matchingList($conn, 'email', 'key_informations', 'key_value');
$domainIds = matchingList($conn, 'domain', 'key_informations', 'key_value');
$imeiIds = matchingList($conn, 'imei', 'key_informations', 'key_value');
$accountNumbers = matchingList($conn, 'account_number', 'acc_numbers', 'acc_number');
$socialMedia = matchingList($conn, 'social_media', 'social_media', 'link');



?>

<?php include 'include/head.php'; ?>


<body id="page-top">
    <div id="wrapper">
        <?php include 'include/sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'include/topbar.php'; ?>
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
                                aria-controls="domin" aria-selected="false">Domain</a>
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
                            <?php include_once './Pages/matchingList/numbersTab.php' ?>
                        </div>
                        <div class="tab-pane fade" id="csr" role="tabpanel" aria-labelledby="csr-tab">
                            <?php include_once './Pages/matchingList/accountNumberTab.php' ?>
                        </div>
                        <div class="tab-pane fade" id="sms" role="tabpanel" aria-labelledby="sms-tab">
                            <?php include_once './Pages/matchingList/smsTab.php' ?>
                        </div>
                        <div class="tab-pane fade" id="upi" role="tabpanel" aria-labelledby="upi-tab">
                            <?php include_once './Pages/matchingList/upiIds.php' ?>
                        </div>

                        <div class="tab-pane fade" id="email" role="tabpanel" aria-labelledby="email-tab">
                            <?php include_once './Pages/matchingList/emailIds.php' ?>
                        </div>
                        <div class="tab-pane fade" id="domin" role="tabpanel" aria-labelledby="domin-tab">
                            <?php include_once './Pages/matchingList/domainTab.php' ?>
                        </div>

                        <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">
                            <?php include_once './Pages/matchingList/socialMediaTab.php' ?>
                        </div>

                        <div class="tab-pane fade" id="imei" role="tabpanel" aria-labelledby="imei-tab">
                            <?php include_once './Pages/matchingList/imeiTab.php' ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php include 'include/footer.php'; ?>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script src="js/custom_scripts/matchinglist.js"> </script>

</body>

</html>