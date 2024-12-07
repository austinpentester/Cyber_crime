<?php

include 'conn/conn.php';
include_once 'function.php';
include_once 'fun.php';

session_start();

if (isset($_COOKIE['role']) && $_COOKIE['role'] == 'user') {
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

$current_user = $_SESSION['user_id'];
$current_district = $_SESSION['district'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $csr_no = $_POST['csr_no'];
    $ncrp_no = $_POST['ncrp_no'];
    $place_of_Occurance = $_POST['place_of_Occurance'];
    $date_of_Occurance = $_POST['date_of_Occurance'];
    $DIR = $_POST['DIR'];
    $money_lost = $_POST['money_lost'];
    $year_of_recod = $_POST['year_of_recod'];
    $complint_type = $_POST['complint_type'];
    $merg = $csr_no . "/" . $year_of_recod;
    $sub_category = $_POST['sub_category'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO `csr` (csr_no, ncrp_no, place_of_Occurance, date_of_Occurance, DIR, complint_type, money_lost, year_of_recod, investigator, district,case_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    $bind = $stmt->bind_param("sssssssssss", $merg, $ncrp_no, $place_of_Occurance, $date_of_Occurance, $DIR, $complint_type, $money_lost, $year_of_recod, $current_user, $current_district, $sub_category);
    if ($bind === false) {
        die('Bind failed: ' . htmlspecialchars($stmt->error));
    }

    // Execute the query
    if ($stmt->execute()) {
        $_SESSION['message'] = ['type' => 'success', 'text' => $merg . ' CSR Created Successfully'];
        // Redirect to avoid resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => $stmt->error];
    }

    $stmt->close();
}

if (isset($_POST['value'])) {

    $value = $_POST['value'];
    $sql = "SELECT * FROM sub_category WHERE `complint_type` = '$value'";
    $result = $conn->query($sql);
    $response = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response[] = $row['sub_Category']; // Fix the correct column name here
        }
    }

    echo json_encode($response);
    $conn->close();
    exit;
}
$sub_types = fetch_all('sub_category');

$conn->close();
?>



<?php include 'include/head.php'; ?>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include 'include/sidebar.php'; ?>
        <!-- End of Sidebar -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <?php include 'include/topbar.php'; ?>
                <!-- End of Topbar -->
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">CSR Details</h1>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary mb-3">CSR Details</h6>
                            <?php
                            if (isset($_SESSION['message'])) {
                                $messageType = $_SESSION['message']['type'];
                                $messageText = $_SESSION['message']['text'];
                                echo '<div class="text-center alert alert-' . $messageType . '" role="alert">' . $messageText . '</div>';
                                unset($_SESSION['message']);
                            }
                            ?>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="csr_no">CSR NO <span style="color: red;">*</span></label>
                                        <input type="number" class="form-control" id="csr_no" name="csr_no"
                                            placeholder="Enter CSR No" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="ncrp_no">NCRP NO <span style="color: red;">*</span></label>
                                        <input type="number" class="form-control" id="ncrp_no" name="ncrp_no"
                                            placeholder="Enter NCRP No" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="place_of_Occurance">Place Of Occurrence <span
                                                style="color: red;">*</span></label>
                                        <input type="text" class="form-control" id="place_of_Occurance"
                                            name="place_of_Occurance" placeholder="Enter Place Of Occurrence" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="date_of_Occurance">Date Of Occurrence <span
                                                style="color: red;">*</span></label>
                                        <input type="date" class="form-control" id="date_of_Occurance"
                                            name="date_of_Occurance" placeholder="Enter Date Of Occurrence" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="DIR">DIR <span style="color: red;">*</span></label>
                                        <input type="date" class="form-control" id="DIR" name="DIR"
                                            placeholder="Enter DIR" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="year_of_recod">Year Of Record <span
                                                style="color: red;">*</span></label>
                                        <input type="text" class="form-control" id="year_of_recod" name="year_of_recod"
                                            value="<?php echo date('Y'); ?>" placeholder="Enter Year Of Record"
                                            required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="complint_type">Complaint Type <span
                                                style="color: red;">*</span></label>
                                        <select class="form-control" id="complint_type" name="complint_type" required>
                                            <option selected>Select Sub Category</option>
                                            <option value="Financial">Financial</option>
                                            <option value="Non Financial">Non Financial</option>
                                            <option value="Social Media">Social Media</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="sub_category">Sub Category <span
                                                style="color: red;">*</span></label>
                                        <select class="form-control" id="sub_category" name="sub_category" required>
                                            <option selected>Select Sub Category</option>
                                            <?php
                                            foreach ($sub_types as $sub_type) {
                                            ?>
                                                <option value="<?= $sub_type['sub_Category'] ?>">
                                                    <?= $sub_type['sub_Category'] ?></option>
                                            <?php
                                            } ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6" id="moneyloss">
                                        <label for="money_lost">Money Lost <span style="color: red;">*</span></label>
                                        <input type="text" class="form-control" id="money_lost" name="money_lost"
                                            placeholder="Enter Money Lost">
                                    </div>


                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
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
            <?php include 'include/footer.php'; ?>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>



    <script>
        $(document).ready(function() {
            $("#moneyloss").hide();
            $("#complint_type").change(function() {
                var selected = $('#complint_type').val();
                console.log(selected);

                if (selected === 'Financial') {
                    $("#moneyloss").show();
                    $("#money_lost").attr("required", "required");
                } else {
                    $("#moneyloss").hide();
                    $("#money_lost").removeAttr("required");


                }

            });
        });
    </script>

</body>

</html>