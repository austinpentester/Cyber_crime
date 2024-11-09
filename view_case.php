<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'function.php';
include 'fun.php';
session_start();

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



$recordId = isset($_GET['record_id'])  ? $_GET['record_id'] : '';
$district = $_COOKIE['district'];
$victimDetails = selectWhere('victim_info', ['record_id' => $recordId]);
$subDivisions = selectWhere('sub_division', ['district' => $district]);
$Current_user = $_COOKIE['user'];


if (isset($_POST['key_info'])) {
    $keyType = $_POST['key_type'];
    $keyValue = mysqli_real_escape_string($conn, $_POST['key_value']);

    if (checkExists('key_informations', 'key_value', $keyType, $keyValue)) {
        $message = "This " . $keyType . " already exists with some cases";
        $_SESSION['message'] = $message;
    }
    $data = [
        'record_id' => $recordId,
        'slug' => $keyType,
        'key_value' => $keyValue
    ];

    if (insertData('key_informations', $data)) {
        $message = $keyType . " Stored Successfully";
        $_SESSION['message'] = $message;
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch Key Value Code Sections
$numbers = selectWhere('key_informations', ['record_id' => $recordId, 'slug' =>  'number']) ?? null;
$upis = selectWhere('key_informations', ['record_id' => $recordId, 'slug' =>  'upi']) ?? null;
$smsHeaders = selectWhere('key_informations', ['record_id' => $recordId, 'slug' =>  'sms_header']) ?? null;
$domains = selectWhere('key_informations', ['record_id' => $recordId, 'slug' =>  'domain']) ?? null;
$imeis = selectWhere('key_informations', ['record_id' => $recordId, 'slug' =>  'imei']) ?? null;
$emails = selectWhere('key_informations', ['record_id' => $recordId, 'slug' =>  'email']) ?? null;


// Delete Code Section in here

if (isset($_POST['key_delete'])) {
    if (deleteData('key_informations', $_POST['key_delete'])) {
        $_SESSION['message'] = 'Deleted Sucessfully';
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST"  && isset($_POST['vbank'])) {

    $number = mysqli_real_escape_string($conn, $_POST['Account_number']);
    $bank_name = mysqli_real_escape_string($conn, $_POST['bank_name']);
    $ifsc_code = mysqli_real_escape_string($conn, $_POST['ifsc_code']);
    $branch_Name = mysqli_real_escape_string($conn, $_POST['branch_Name']);
    $account_holder = mysqli_real_escape_string($conn, $_POST['account_holder']);

    $caseId = mysqli_real_escape_string($conn, $_GET['id']);
    $case = mysqli_real_escape_string($conn, $_GET['case']);
    $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);

    if ($case == "CSR") {
        $sql = "UPDATE csr SET `v_account_no`='$number', `v_acc_name`='$account_holder', `v_bank`='$bank_name', `v_ifsc_code`='$ifsc_code', `branch`='$branch_Name' WHERE `id`=$caseId";
    } else {
        $sql = "UPDATE fir SET `v_account_no`='$number', `v_acc_name`='$account_holder', `v_bank`='$bank_name', `v_ifsc_code`='$ifsc_code', `branch`='$branch_Name' WHERE `id`=$caseId";
    }

    if (mysqli_query($conn, $sql)) {
        // Success message or redirect to a success page
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit(); // Stop further execution
    } else {
        // Handle errors
        echo "Error: " . mysqli_error($conn);
    }
}





if (isset($_POST['status'])) {
    $id = $_GET['id'];
    $value = $_POST['status'];

    // this info are if accused arrested
    $arrested_date = $_POST['Arrested-Date'];
    $arrested_place = $_POST['Arrested-place'];
    $accused_name = $_POST['Accused-name'];
    $accused_address = $_POST['Accused_address'];
    $accused_phone = $_POST['Accused-Phone'];
    $accused_passport = $_POST['Accused-Passport'];
    $accused_IMEI = $_POST['Accused-IMEI'];
    $accused_UPI = $_POST['Accused-UPI'];

    // Handle empty arrested_date
    if (empty($arrested_date)) {
        $arrested_date = 'NULL';
    } else {
        $arrested_date = "'" . mysqli_real_escape_string($conn, $arrested_date) . "'";
    }

    $table = ($_GET['case'] == 'FIR') ? 'fir' : 'csr';
    $sql = "UPDATE `$table` SET
                `action_taken`='$value',
                `Accused_UPI`='$accused_UPI',
                `Accused_IMEI`='$accused_IMEI',
                `Accused_Passport`='$accused_passport',
                `Accused_Phone`='$accused_phone',
                `Accused_Address`='$accused_address',
                `Accused_Name`='$accused_name',
                `Arrested_Place`='$arrested_place',
                `Arrested_Date`=$arrested_date
            WHERE `id`='$id';";

    if (mysqli_query($conn, $sql)) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accused_name'])) {
    $accused_name = mysqli_real_escape_string($conn, $_POST['accused_name']);
    $arrested_Date = mysqli_real_escape_string($conn, $_POST['arrested_Date']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $arrested_place = mysqli_real_escape_string($conn, $_POST['arrested_place']);
    $passport = mysqli_real_escape_string($conn, $_POST['passport']);

    // Image upload handling
    $uploadDir = 'uploads/';
    $uploadFile = $uploadDir . basename($_FILES['image']['name']);
    $fileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
    $allowedTypes = array('jpg', 'jpeg', 'png', 'gif');

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            $imagePath = $uploadFile;
        } else {
            echo "Error: There was a problem uploading the image.";
            exit();
        }
    } else {
        echo "Error: Only JPG, JPEG, PNG, and GIF files are allowed.";
        exit();
    }

    // Sanitize GET parameters
    $caseId = mysqli_real_escape_string($conn, $_GET['id']);
    $case = mysqli_real_escape_string($conn, $_GET['case']);
    $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);

    // Insert data into database
    $sql = "INSERT INTO `accused_data` ( `accused_name`, `arrested_Date`, `address`, `arrested_place`, `passport`, `image`,`case`, `case_no`, `FOC_no`)
            VALUES ('$accused_name', '$arrested_Date', '$address', '$arrested_place', '$passport', '$imagePath', '$case', '$caseId', '$foc')";

    if (mysqli_query($conn, $sql)) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit(); // Stop further execution
    } else {
        // Handle errors
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<?php include 'include/head.php';
?>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include 'include/sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <?php include 'include/topbar.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->


                    <h1 class="h3 mb-4 text-gray-800">FIR Details</h1>

                    <div id="alert-message" class="alert d-none text-center" role="alert">
                    </div>

                    <?php
                    if (isset($_SESSION['message'])) {
                    ?>
                        <div class="alert alert-success text-center" role="alert">
                            <?php echo $_SESSION['message']; ?>
                        </div>
                    <?php
                        unset($_SESSION['message']);
                    }
                    ?>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <?php
                            $foc = $_GET['FOC_no'];
                            if ($_GET['case'] == 'FIR') {
                            ?>
                                <h6 class="m-0 font-weight-bold text-primary">FIR NO : <?= $foc ?></h6>
                            <?php
                            } else { ?>
                                <h6 class="m-0 font-weight-bold text-primary">CSR NO : <?= $foc ?></h6>
                            <?php
                            }
                            ?>

                        </div>
                        <div class="card-body">
                            <nav>
                                <div class="nav nav-tabs" id="outer-nav-tab" role="tablist">
                                    <a class="nav-item nav-link active" id="outer-nav-home-tab" data-toggle="tab"
                                        href="#outer-nav-home" role="tab" aria-controls="outer-nav-home"
                                        aria-selected="true">Victim Details</a>
                                    <a class="nav-item nav-link" id="outer-nav-vbank-tab" data-toggle="tab"
                                        href="#outer-nav-vbank" role="tab" aria-controls="outer-nav-vbank"
                                        aria-selected="false">Victim Bank Details</a>
                                    <a class="nav-item nav-link" id="outer-nav-profile-tab" data-toggle="tab"
                                        href="#outer-nav-profile" role="tab" aria-controls="outer-nav-profile"
                                        aria-selected="false">Criminal Details</a>
                                    <a class="nav-item nav-link" id="outer-nav-Additional-tab" data-toggle="tab"
                                        href="#outer-nav-Additional" role="tab" aria-controls="outer-nav-Additional"
                                        aria-selected="false">Additional Options</a>
                                </div>
                            </nav>
                            <div class="tab-content" id="outer-nav-tabContent">

                                <div class="tab-pane fade show active" id="outer-nav-home" role="tabpanel"
                                    aria-labelledby="outer-nav-home-tab">
                                    <?php include_once './Pages/viewCase/victimdetails.php' ?>
                                </div>
                                <!-- victime bank account number -->
                                <div class="tab-pane fade" id="outer-nav-vbank" role="tabpanel"
                                    aria-labelledby="outer-nav-vbank-tab">

                                    <!-- adding account number code start here -->
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <form id="victim-bank-details">
                                                <input type="hidden" name="record_id" value="<?php $recordId ?>">
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">Account Number
                                                        <span style="color: red;">*</span></label>
                                                    <input type="number" class="form-control" name="account_no"
                                                        id="account_no" value="<?php echo $v_account_no ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">Account Holder
                                                        Name <span style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" name="account_name"
                                                        id="account_name" value="<?php echo $v_acc_name ?>" required>

                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">Bank Name <span
                                                            style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" name="bank_name"
                                                        id="bank_name" value="<?php echo $v_bank ?>" required>

                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">IFSC Code <span
                                                            style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" name="ifsc_code"
                                                        id="ifsc_code" value="<?php echo $v_ifsc_code ?>" required>

                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">Branch
                                                        Name <span style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" name="branch" id="branch""
                                                        value=" <?php echo $branch ?>" required>

                                                </div>

                                                <button type="submit" name="vbank" class="btn btn-primary">Save</button>
                                            </form>
                                        </div>
                                    </div>



                                </div>

                                <div class="tab-pane fade" id="outer-nav-profile" role="tabpanel"
                                    aria-labelledby="outer-nav-profile-tab">
                                    <nav class="mt-3">
                                        <div class="nav nav-tabs" id="inner-nav-tab" role="tablist">
                                            <a class="nav-item nav-link active" id="inner-nav-home-tab"
                                                data-toggle="tab" href="#inner-nav-home" role="tab"
                                                aria-controls="inner-nav-home" aria-selected="true">Phone Number</a>
                                            <a class="nav-item nav-link" id="inner-nav-profile-tab" data-toggle="tab"
                                                href="#inner-nav-profile" role="tab" aria-controls="inner-nav-profile"
                                                aria-selected="false">Account Number</a>
                                            <a class="nav-item nav-link" id="inner-nav-contact-tab" data-toggle="tab"
                                                href="#inner-nav-contact" role="tab" aria-controls="inner-nav-contact"
                                                aria-selected="false">Social Media</a>
                                            <a class="nav-item nav-link" id="inner-nav-upi-tab" data-toggle="tab"
                                                href="#inner-nav-upi" role="tab" aria-controls="inner-nav-upi"
                                                aria-selected="false">UPI ID</a>
                                            <a class="nav-item nav-link" id="inner-nav-sms-tab" data-toggle="tab"
                                                href="#inner-nav-sms" role="tab" aria-controls="inner-nav-sms"
                                                aria-selected="false">SMS Header</a>
                                            <a class="nav-item nav-link" id="inner-nav-email-tab" data-toggle="tab"
                                                href="#inner-nav-email" role="tab" aria-controls="inner-nav-email"
                                                aria-selected="false">Email</a>
                                            <a class="nav-item nav-link" id="inner-nav-domin-tab" data-toggle="tab"
                                                href="#inner-nav-domin" role="tab" aria-controls="inner-nav-domin"
                                                aria-selected="false">Domain</a>
                                            <a class="nav-item nav-link" id="inner-nav-imei-tab" data-toggle="tab"
                                                href="#inner-nav-imei" role="tab" aria-controls="inner-nav-imei"
                                                aria-selected="false">IMEI</a>
                                            <a class="nav-item nav-link" id="inner-nav-accused-tab" data-toggle="tab"
                                                href="#inner-nav-accused" role="tab" aria-controls="inner-nav-accused"
                                                aria-selected="false">Accused Detials</a>

                                        </div>
                                    </nav>
                                    <div class="tab-content" id="inner-nav-tabContent">
                                        <div class="tab-pane fade show active" id="inner-nav-home" role="tabpanel"
                                            aria-labelledby="inner-nav-home-tab">
                                            <?php include_once './Pages/viewCase/number.php'; ?>
                                        </div>
                                        <div class="tab-pane fade" id="inner-nav-profile" role="tabpanel"
                                            aria-labelledby="inner-nav-profile-tab">




                                        </div>
                                        <div class="tab-pane fade" id="inner-nav-contact" role="tabpanel"
                                            aria-labelledby="inner-nav-contact-tab">
                                        </div>

                                        <div class="tab-pane fade" id="inner-nav-upi" role="tabpanel"
                                            aria-labelledby="inner-nav-upi-tab">
                                            <?php include './Pages/viewCase/upi.php' ?>
                                        </div>
                                        <div class="tab-pane fade" id="inner-nav-sms" role="tabpanel"
                                            aria-labelledby="inner-nav-sms-tab">
                                            <?php include './Pages/viewCase/SMSHeader.php' ?>
                                        </div>


                                        <div class="tab-pane fade" id="inner-nav-email" role="tabpanel"
                                            aria-labelledby="inner-nav-sms-tab">
                                            <?php include './Pages/viewCase/email.php' ?>
                                        </div>


                                        <div class="tab-pane fade" id="inner-nav-domin" role="tabpanel"
                                            aria-labelledby="inner-nav-domin-tab">
                                            <?php include './Pages/viewCase/domain.php' ?>
                                        </div>

                                        <div class="tab-pane fade" id="inner-nav-imei" role="tabpanel"
                                            aria-labelledby="inner-nav-imei-tab">
                                            <?php include './Pages/viewCase/imei.php' ?>
                                        </div>

                                        <div class="tab-pane fade" id="inner-nav-accused" role="tabpanel"
                                            aria-labelledby="inner-nav-accused-tab">


                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="outer-nav-Additional" role="tabpanel"
                                    aria-labelledby="outer-nav-Additional-tab">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>

            <?php

            ?>


            <!-- The Modal for image view -->
            <div id="myModal" class="c_modal">
                <span class="close">&times;</span>
                <img class="modal-content" id="img01">
                <div id="caption"></div>
            </div>


            <div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel"
                aria-hidden="true">

            </div>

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
        // Get the modal
        // var modal = document.getElementById("myModal");

        // // Get the modal image and caption
        // var modalImg = document.getElementById("img01");
        // var captionText = document.getElementById("caption");

        // // Get all elements with the class 'myImg'
        // var images = document.getElementsByClassName("myImg");

        // // Loop through all images and add a click event
        // for (var i = 0; i < images.length; i++) {
        //     images[i].onclick = function() {
        //         modal.style.display = "block";
        //         modalImg.src = this.src;
        //         captionText.innerHTML = this.alt;
        //     }
        // }

        // // Get the <span> element that closes the modal
        // var span = document.getElementsByClassName("close")[0];

        // // When the user clicks on <span> (x), close the modal
        // span.onclick = function() {
        //     modal.style.display = "none";
        // }



        // this function is use to grap a cooki from browswer
        function getCookie(name) {
            let value = `; ${document.cookie}`;
            let parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        }


        $(document).ready(function() {
            // this function is use to check user role
            let role = getCookie('role');
            console.log(role);
            if (role == 'admin' || role == 'super_admin') {
                $(':input').prop('disabled', true);
            }
        });


        $(document).ready(function() {
            $('#subDivision').change(function() {
                var selectedValue = $(this).val();
                console.log(selectedValue);
                $.ajax({
                    url: 'register.php',
                    type: 'POST',
                    data: {
                        value: selectedValue
                    },
                    success: function(response) {
                        try {
                            var data = JSON.parse(response);
                            var options = '<option value="">Select Station Limit</option>';
                            for (var i = 0; i < data.length; i++) {
                                options += '<option value="' + data[i] + '">' + data[i] +
                                    '</option>';
                            }
                            $('#stationLimit').html(options);
                        } catch (e) {
                            console.error('Parsing error:', e);
                            console.error('Response:', response);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error:', error);
                    }
                });
            });



        });
        $(document).ready(function() {
            $('#victim-station-limit').select2();
        });

        $(document).ready(function() {
            // Check initial state of checkbox
            if ($('#Victim').is(':checked')) {
                $('.complainant').css('display', 'block');
            } else {
                $('.complainant').css('display', 'none');
            }

            // Toggle visibility on checkbox click
            $('#Victim').on('click', function() {
                if ($(this).is(':checked')) {
                    $('.complainant').css('display', 'block');
                } else {
                    $('.complainant').css('display', 'none');
                }
            });
        });
    </script>

    <script src="js/custom_scripts/view_case.js"></script>
</body>

</html>