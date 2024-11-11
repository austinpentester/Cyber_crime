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
                                            <tr>
                                                <td>test</td>
                                                <td>
                                                    test
                                                </td>
                                                <td>test</td>
                                            </tr>
                                        </tbody>
                                    </table>


                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="csr" role="tabpanel" aria-labelledby="csr-tab">

                        </div>
                        <div class="tab-pane fade" id="sms" role="tabpanel" aria-labelledby="sms-tab">

                        </div>
                        <div class="tab-pane fade" id="upi" role="tabpanel" aria-labelledby="upi-tab">

                        </div>

                        <div class="tab-pane fade" id="email" role="tabpanel" aria-labelledby="email-tab">

                        </div>
                        <div class="tab-pane fade" id="domin" role="tabpanel" aria-labelledby="domin-tab">

                        </div>


                        <div class="tab-pane fade" id="social" role="tabpanel" aria-labelledby="social-tab">

                        </div>

                        <div class="tab-pane fade" id="imei" role="tabpanel" aria-labelledby="imei-tab">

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