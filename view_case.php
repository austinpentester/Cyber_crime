<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the database connection file
include 'conn/conn.php';
include 'function.php';
include 'fun.php';
// Start the session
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

// All delete code

// Check if the form is submitted for deleting a phone number
if (isset($_POST['delete_id']) && isset($_POST['phone'])) {
    $data = $_POST['delete_id'];
    $table = 'numbers';
    delete_data($data, $table);
}

// Check if the form is submitted for deleting a account number
if (isset($_POST['delete_id']) && isset($_POST['acc'])) {
    $data = $_POST['delete_id'];
    $table1 = 'acc_numbers';
    delete_data($data, $table1);
}

// Check if the form is submitted for deleting a upi number
if (isset($_POST['delete_id']) && isset($_POST['upi'])) {
    $data = $_POST['delete_id'];
    $table1 = 'upi';
    delete_data($data, $table1);
    // echo 'hello';
}

// Check if the form is submitted for deleting a accused_data
if (isset($_POST['delete_id']) && isset($_POST['accused_name'])) {
    $data = $_POST['delete_id'];
    $table1 = 'accused_data';
    delete_data($data, $table1);
    // echo 'hello';
}

// Check if the form is submitted for deleting a SMS number
if (isset($_POST['delete_id']) && isset($_POST['sms'])) {
    $data = $_POST['delete_id'];
    $table1 = 'sms';
    delete_data($data, $table1);
    // echo 'hello';
}

// Check if the form is submitted for deleting a domin name
if (isset($_POST['delete_id']) && isset($_POST['domin'])) {
    $data = $_POST['delete_id'];
    $table1 = 'domin';
    delete_data($data, $table1);
    // echo 'hello';
}

// Check if the form is submitted for deleting a Email
if (isset($_POST['delete_id']) && isset($_POST['email'])) {
    $data = $_POST['delete_id'];
    $table1 = 'email';
    delete_data($data, $table1);
    // echo 'hello';
}

// Check if the form is submitted for deleting a IMEI Number
if (isset($_POST['delete_id']) && isset($_POST['imei'])) {
    $data = $_POST['delete_id'];
    $table1 = 'imei';
    delete_data($data, $table1);
    // echo 'hello';
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['imei'])) {
    // Check if the form is submitted for adding a IMEI Numeber
    if (isset($_POST['imei'])) {
        // Validate and sanitize input
        $number = mysqli_real_escape_string($conn, $_POST['imei']);
        $caseId = mysqli_real_escape_string($conn, $_GET['id']);
        $case = mysqli_real_escape_string($conn, $_GET['case']);
        $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);
        // Check if the number already exists in the database
        $matches = check_exists('imei', 'imei', $number);
        if (!empty($matches)) {
            $message = "This Value already exists with the following details:<br>";
            foreach ($matches as $match) {
                $message .= "Case: " . $match['case'] . ", No: " . $match['FOC_no'] . "<br>";
            }
            $_SESSION['message'] = $message;
        }
        // Insert the number into the database
        $sql = "INSERT INTO `imei`(`imei`, `case`, `case_no`,`FOC_no`) VALUES ('$number','$case','$caseId','$foc')";
        if (mysqli_query($conn, $sql)) {
            // Success message or redirect to a success page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Submitemail'])) {
    // Check if the form is submitted for adding a email
    if (isset($_POST['Submitemail'])) {
        // Validate and sanitize input
        $number = mysqli_real_escape_string($conn, $_POST['email_match']);
        $caseId = mysqli_real_escape_string($conn, $_GET['id']);
        $case = mysqli_real_escape_string($conn, $_GET['case']);
        $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);
        // Check if the number already exists in the database
        $matches = check_exists('email', 'email', $number);
        if (!empty($matches)) {
            $message = "This Value already exists with the following details:<br>";
            foreach ($matches as $match) {
                $message .= "Case: " . $match['case'] . ", No: " . $match['FOC_no'] . "<br>";
            }
            $_SESSION['message'] = $message;
        }
        // Insert the number into the database
        $sql = "INSERT INTO `email`(`email`, `case`, `case_no`,`FOC_no`) VALUES ('$number','$case','$caseId','$foc')";
        if (mysqli_query($conn, $sql)) {
            // Success message or redirect to a success page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Submitdomin'])) {
    // Check if the form is submitted for adding a domin
    if (isset($_POST['Submitdomin'])) {
        // Validate and sanitize input
        $number = mysqli_real_escape_string($conn, $_POST['domin']);
        $caseId = mysqli_real_escape_string($conn, $_GET['id']);
        $case = mysqli_real_escape_string($conn, $_GET['case']);
        $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);
        // Check if the number already exists in the database
        $matches = check_exists('domin', 'domin', $number);
        if (!empty($matches)) {
            $message = "This Value already exists with the following details:<br>";
            foreach ($matches as $match) {
                $message .= "Case: " . $match['case'] . ", No: " . $match['FOC_no'] . "<br>";
            }
            $_SESSION['message'] = $message;
        }
        // Insert the number into the database
        $sql = "INSERT INTO `domin`(`domin`, `case`, `case_no`,`FOC_no`) VALUES ('$number','$case','$caseId','$foc')";
        if (mysqli_query($conn, $sql)) {
            // Success message or redirect to a success page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Get the current user ID from the session
//$Current_user = $_SESSION['user_id'];
$Current_user = $_COOKIE['user'];

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the form is submitted for adding a phone number
    if (isset($_POST['Submitnumber'])) {

        // Validate and sanitize input
        $number = mysqli_real_escape_string($conn, $_POST['number']);

        $caseId = mysqli_real_escape_string($conn, $_GET['id']);
        $case = mysqli_real_escape_string($conn, $_GET['case']);
        $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);

        $matches = check_exists('numbers', 'number', $number);

        if (!empty($matches)) {
            $message = "This Mobile Number already exists with the following details:<br>";
            foreach ($matches as $match) {
                $message .= "Case: " . $match['case'] . ", No: " . $match['FOC_no'] . "<br>";
            }
            $_SESSION['message'] = $message;
        }

        // Insert the number into the database
        $sql = "INSERT INTO `numbers`(`number`, `case`, `case_no`,`FOC_no`) VALUES ('$number','$case','$caseId','$foc')";
        if (mysqli_query($conn, $sql)) {
            // Success message or redirect to a success page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the form is submitted for adding a account number
    if (isset($_POST['Submitacc'])) {
        // Validate and sanitize input
        $number = mysqli_real_escape_string($conn, $_POST['Account_number']);

        // extra feilds
        $bank_name = mysqli_real_escape_string($conn, $_POST['bank_name']);
        $ifsc_code = mysqli_real_escape_string($conn, $_POST['ifsc_code']);
        $branch_Name = mysqli_real_escape_string($conn, $_POST['branch_Name']);
        $account_holder = mysqli_real_escape_string($conn, $_POST['account_holder']);

        $caseId = mysqli_real_escape_string($conn, $_GET['id']);
        $case = mysqli_real_escape_string($conn, $_GET['case']);
        $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);
        // Check if the number already exists in the database
        $matches = check_exists('acc_numbers', 'Account_number', $number);
        if (!empty($matches)) {
            $message = "This Value already exists with the following details:<br>";
            foreach ($matches as $match) {
                $message .= "Case: " . $match['case'] . ", No: " . $match['FOC_no'] . "<br>";
            }
            $_SESSION['message'] = $message;
        }

        // Insert the number into the database
        $sql = "INSERT INTO `acc_numbers`(`Account_number`, `case`, `case_no`,`FOC_no`,`bank_name`,`ifsc_code`,`branch_Name`,`account_holder`) VALUES ('$number','$case','$caseId','$foc','$bank_name','$ifsc_code','$branch_Name','$account_holder')";
        if (mysqli_query($conn, $sql)) {
            // Success message or redirect to a success page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the form is submitted for adding a UPI number
    if (isset($_POST['Submitupi'])) {
        // Validate and sanitize input
        $number = mysqli_real_escape_string($conn, $_POST['upi_number']);
        $caseId = mysqli_real_escape_string($conn, $_GET['id']);
        $case = mysqli_real_escape_string($conn, $_GET['case']);
        $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);
        // Check if the number already exists in the database
        $matches = check_exists('upi', 'upi', $number);
        if (!empty($matches)) {
            $message = "This Value already exists with the following details:<br>";
            foreach ($matches as $match) {
                $message .= "Case: " . $match['case'] . ", No: " . $match['FOC_no'] . "<br>";
            }
            $_SESSION['message'] = $message;
        }
        // Insert the number into the database
        $sql = "INSERT INTO `upi`(`upi`, `case`, `case_no`,`FOC_no`) VALUES ('$number','$case','$caseId','$foc')";
        if (mysqli_query($conn, $sql)) {
            // Success message or redirect to a success page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the form is submitted for adding a sms number
    if (isset($_POST['Submitsms'])) {
        // Validate and sanitize input
        $number = mysqli_real_escape_string($conn, $_POST['sms_Header']);
        $caseId = mysqli_real_escape_string($conn, $_GET['id']);
        $case = mysqli_real_escape_string($conn, $_GET['case']);
        $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);
        // Check if the number already exists in the database
        $matches = check_exists('sms', 'sms', $number);
        if (!empty($matches)) {
            $message = "This Value already exists with the following details:<br>";
            foreach ($matches as $match) {
                $message .= "Case: " . $match['case'] . ", No: " . $match['FOC_no'] . "<br>";
            }
            $_SESSION['message'] = $message;
        }
        // Insert the number into the database
        $sql = "INSERT INTO `sms`(`sms`, `case`, `case_no`,`FOC_no`) VALUES ('$number','$case','$caseId','$foc')";
        if (mysqli_query($conn, $sql)) {
            // Success message or redirect to a success page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "Error: " . mysqli_error($conn);
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['SubmitSocialMedia'])) {
    // Check if the form is submitted for adding a social media link
    if (isset($_POST['SubmitSocialMedia'])) {
        // Validate and sanitize input
        $socialMedia = mysqli_real_escape_string($conn, $_POST['social_media']);
        $app = mysqli_real_escape_string($conn, $_POST['app']);
        $profile = mysqli_real_escape_string($conn, $_POST['profile']);
        $caseId = mysqli_real_escape_string($conn, $_GET['id']);
        $case = mysqli_real_escape_string($conn, $_GET['case']);
        $foc = mysqli_real_escape_string($conn, $_GET['FOC_no']);
        // Check if the number already exists in the database
        $matches = check_exists('social_media', 'social_media', $socialMedia);
        if (!empty($matches)) {
            $message = "This Value already exists with the following details:<br>";
            foreach ($matches as $match) {
                $message .= "Case: " . $match['case'] . ", No: " . $match['FOC_no'] . "<br>";
            }
            $_SESSION['message'] = $message;
        }

        // Insert the social media link into the database
        $sql = "INSERT INTO `social_media`(`social_media`, `app`, `case_no`, `case`,`FOC_no`,`profile`) VALUES ('$socialMedia','$app','$caseId','$case','$foc','$profile')";
        if (mysqli_query($conn, $sql)) {
            // Redirect back to the previous page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "Error: " . mysqli_error($conn);
        }
    }

}

// Check if the form is submitted for deleting a social media link
if (isset($_POST['social_media_action'])) {
    $deleteId = mysqli_real_escape_string($conn, $_POST['delete_id']);

    // Delete the social media link from the database
    $sql = "DELETE FROM `social_media` WHERE `id` = $deleteId";
    if (mysqli_query($conn, $sql)) {
        // Redirect back to the previous page
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit(); // Stop further execution
    } else {
        // Handle errors
        echo "Error: " . mysqli_error($conn);
    }
}

// Check if the form is submitted for updating FIR or CSR details
if (isset($_POST['update'])) {
    // Sanitize input
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
    $phone_no = mysqli_real_escape_string($conn, $_POST['phone_no']);
    $village_name = mysqli_real_escape_string($conn, $_POST['village_name']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $sub_div = mysqli_real_escape_string($conn, $_POST['sub_div']);
    $station_limit = mysqli_real_escape_string($conn, $_POST['station_limit']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    if (isset($_POST['Are_You_Not_Victim']) && $_POST['Are_You_Not_Victim'] == 'on') {
        $are_You_Not_Victim = 1;
    } else {
        $are_You_Not_Victim = 0;
    }
    //complainant info

    $complainant_Name = mysqli_real_escape_string($conn, $_POST['Complainant_Name']);
    $complainant_Father_Name = mysqli_real_escape_string($conn, $_POST['Complainant_Father_Name']);
    $complainant_Phone_Number = mysqli_real_escape_string($conn, $_POST['Complainant_Phone_Number']);
    $complainant_Address = mysqli_real_escape_string($conn, $_POST['Complainant_Address']);
    $Complainant_relation = mysqli_real_escape_string($conn, $_POST['Complainant_relation']);

    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $gist = mysqli_real_escape_string($conn, $_POST['gist']);

    // Determine the table based on the case type
    $table = ($_GET['case'] == 'FIR') ? 'fir' : 'csr';

    // Prepare an update statement
    $sql = "UPDATE $table SET name=?, father_name=?, phone_no=?, village_name=?, pincode=?, sub_div=?, station_limit=?, address=?, Are_You_Not_Victim=?, Complainant_Name=?, Complainant_Father_Name=?, Complainant_Phone_Number=?,Complainant_Address=?, gist_of_case=?, gender=?, age=?, Complainant_relation=? WHERE id=?";

    if ($stmt = $conn->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("ssssssssissssssisi", $name, $father_name, $phone_no, $village_name, $pincode, $sub_div, $station_limit, $address, $are_You_Not_Victim, $complainant_Name, $complainant_Father_Name, $complainant_Phone_Number, $complainant_Address, $gist, $gender, $age, $Complainant_relation, $id);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // Success message or redirect to a success page
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit(); // Stop further execution
        } else {
            // Handle errors
            echo "ERROR: Could not execute query: $sql. " . $conn->error;
        }

        // Close statement
        $stmt->close();
    } else {
        // Handle errors
        echo "ERROR: Could not prepare query: $sql. " . $conn->error;
    }
}

// victim bank data insert

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the form is submitted for adding a account number
    if (isset($_POST['vbank'])) {
        // Validate and sanitize input
        $number = mysqli_real_escape_string($conn, $_POST['Account_number']);

        // extra feilds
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
}

// Fetch data from Database
$id = mysqli_real_escape_string($conn, $_GET['id']);
$case = ($_GET['case'] == 'FIR') ? 'fir' : 'csr';

// Prepare and execute the SQL statement to fetch case details
$sql = "SELECT * FROM $case WHERE id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    // Assign fetched data to variables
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
    $Complainant_relation = $row['Complainant_relation'];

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

    // thsi is used for coverting CSR to fir
    $case_no = ($_GET['case'] == 'FIR') ? $row['fir_no'] : $row['csr_no'];
    $ncrp_no = $row['ncrp_no'];
    $date_of_occ = $row['date_of_Occurance'];
    $dir = $row['DIR'];
    $year_of_recod = $row['year_of_recod'];
    $place_of_occ = $row['place_of_Occurance'];
    $complint_type = $row['complint_type'];
    $case_type = $row['case_type'];
    $money_lost = $row['money_lost'];
    $year_of_recod = $row['year_of_recod'];
    $name = $row['name'];
    $case_active = $row['case_active'];
    $case_date = $row['case_date'];
    $remark = $row['remark'];
    $closed_date = $row['closed_date'];
    $investigator = $row['investigator'];
    $copycaseId = "";
    if ($_GET['case'] == 'FIR') {
        $copycaseId = $row['copy_csr'];
    }
    $copy_csr = $row['copy_csr'];

    // victim Bank Data

    $v_account_no = $row['v_account_no'];
    $v_acc_name = $row['v_acc_name'];
    $v_bank = $row['v_bank'];
    $v_ifsc_code = $row['v_ifsc_code'];
    $branch = $row['branch'];

    // Close statement
    $stmt->close();
} else {
    echo "ERROR: Could not prepare query: $sql. " . $conn->error;
}

// update case status
// update case status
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

//Convert CSR To FIR Code

if (isset($_POST['Convert'])) {

    $firno = $_POST['fir_no'];

    // $sql = "INSERT INTO fir (fir_no, ncrp_no, place_of_Occurance, date_of_Occurance, DIR, complint_type, case_type, money_lost, year_of_recod, name, father_name, phone_no, village_name, pincode, sub_div, station_limit, address, case_active, case_date, remark, closed_date, gist_of_case, action_taken, investigator, Are_You_Not_Victim, Complainant_Name, Complainant_Father_Name, Complainant_Phone_Number, Complainant_Address, Complainant_relation, age, gender, Arrested_Date, Arrested_Place, Accused_Name, Accused_Address, Accused_Phone, Accused_Passport, Accused_IMEI, Accused_UPI)
    //         VALUES ('$firno','$ncrp_no','$place_of_occ','$date_of_occ','$dir','$complint_type','$case_type','$money_lost','$year_of_recod','$name','$father_name','$phone_no','$village_name','$pincode','$sub_div','$station_limit','$address','$case_active','$case_date','$remark','$closed_date','$gist','$action_taken','$investigator','$are_You_Not_Victim','$complainant_Name','$complainant_Father_Name','$complainant_Phone_Number','$complainant_Address','$Complainant_relation',$age,'$gender','$arrested_date','$arrested_place','$accused_name','$acccused_address','$acccused_phone','$acccused_passport','$acccused_IMEI','$acccused_UPI');";
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "INSERT INTO fir (`fir_no`, `ncrp_no`, `place_of_Occurance`, `date_of_Occurance`, `DIR`, `complint_type`, `case_type`, `money_lost`, `year_of_recod`, `name`, `father_name`, `phone_no`, `village_name`, `pincode`, `sub_div`, `station_limit`, `address`, `case_active`, `case_date`, `remark`, `closed_date`, `gist_of_case`, `action_taken`, `investigator`, `Are_You_Not_Victim`, `Complainant_Name`, `Complainant_Father_Name`, `Complainant_Phone_Number`, `Complainant_Address`, `Complainant_relation`, `age`, `gender`, `Arrested_Date`, `Arrested_Place`, `Accused_Name`, `Accused_Address`, `Accused_Phone`, `Accused_Passport`, `Accused_IMEI`, `Accused_UPI`,`v_account_no`,`v_acc_name`,`v_bank`,`v_ifsc_code`,`branch`,`copy_csr`)
        SELECT '$firno', `ncrp_no`, `place_of_Occurance`, `date_of_Occurance`, `DIR`, `complint_type`, `case_type`, `money_lost`, `year_of_recod`, `name`, `father_name`, `phone_no`, `village_name`, `pincode`, `sub_div`, `station_limit`, `address`, `case_active`, `case_date`, `remark`, `closed_date`, `gist_of_case`, `action_taken`, `investigator`, `Are_You_Not_Victim`, `Complainant_Name`, `Complainant_Father_Name`, `Complainant_Phone_Number`, `Complainant_Address`, `Complainant_relation`, `age`, `gender`, `Arrested_Date`, `Arrested_Place`, `Accused_Name`, `Accused_Address`, `Accused_Phone`, `Accused_Passport`, `Accused_IMEI`, `Accused_UPI`,`v_account_no`,`v_acc_name`,`v_bank`,`v_ifsc_code`,`branch`,$id
        FROM csr
        WHERE id = $id;";

    if ($result = mysqli_query($conn, $sql)) {

        $sql = "UPDATE `csr` SET `copy_csr`=1 Where `id`=$id;";
        if ($result = mysqli_query($conn, $sql)) {

            $_SESSION['message'] = 'CSR To FIR Converting Successfully';
            header('Location: case.php'); // replace with your desired URL
            exit;
        }

    } else {
        echo "<script> alert('FIR Conversion Failed')</script>";
    }
}

// this is code to handle the accuset arrest data and etc no matching algorithem in here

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
        <?php include 'include/sidebar.php';?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <?php include 'include/topbar.php';?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->

                    <?php
if ($_GET['case'] == 'FIR') {
    ?>
                    <h1 class="h3 mb-4 text-gray-800">FIR Details</h1>
                    <?php
} else {?>
                    <h1 class="h3 mb-4 text-gray-800">CSR Details</h1>
                    <?php
}
?>
                    <?php
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-danger text-center" role="alert">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
}
?>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <?php
$foc = $_GET['FOC_no'];
if ($_GET['case'] == 'FIR') {
    ?>
                            <h6 class="m-0 font-weight-bold text-primary">FIR NO : <?=$foc?></h6>
                            <?php
} else {?>
                            <h6 class="m-0 font-weight-bold text-primary">CSR NO : <?=$foc?></h6>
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
                                    <!-- <a class="nav-item nav-link" id="outer-nav-contact-tab" data-toggle="tab" href="#outer-nav-contact" role="tab" aria-controls="outer-nav-contact" aria-selected="false">Matching List</a> -->
                                    <a class="nav-item nav-link" id="outer-nav-Additional-tab" data-toggle="tab"
                                        href="#outer-nav-Additional" role="tab" aria-controls="outer-nav-Additional"
                                        aria-selected="false">Additional Options</a>
                                </div>
                            </nav>
                            <div class="tab-content" id="outer-nav-tabContent">

                                <div class="tab-pane fade show active" id="outer-nav-home" role="tabpanel"
                                    aria-labelledby="outer-nav-home-tab">
                                    <form action="" method="post">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <div class="form-check form-group mt-3">
                                            <?php if ($are_You_Not_Victim == 1) {?>
                                            <input class="form-check-input" type="checkbox" name="Are_You_Not_Victim"
                                                id="Victim" checked>

                                            <?php } else {
    ?>
                                            <input class="form-check-input" type="checkbox" name="Are_You_Not_Victim"
                                                id="Victim">

                                            <?php
}?>
                                            <label class="form-check-label" for="Victim">
                                                Are You Not Victim
                                            </label>
                                        </div>
                                        <div class="complainant mt-4 ">
                                            <div class="form-group">
                                                <label for="complainant-name">Complainant Name <span
                                                        style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="complainant-name"
                                                    name="Complainant_Name" placeholder="Enter Complainant Name"
                                                    value="<?php echo $complainant_Name; ?>">
                                            </div>

                                            <div class="form-group">
                                                <label for="complainant-father-name">Complainant Father Name <span
                                                        style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="complainant-father-name"
                                                    name="Complainant_Father_Name"
                                                    placeholder="Enter Complainant Father Name"
                                                    value="<?php echo $complainant_Father_Name; ?>">
                                            </div>

                                            <div class="form-group">
                                                <label for="complainant-phone-number">Complainant Phone Number <span
                                                        style="color: red;">*</span></label>
                                                <input type="tel" class="form-control" id="complainant-phone-number"
                                                    name="Complainant_Phone_Number"
                                                    placeholder="Enter Complainant Phone Number"
                                                    value="<?php echo $complainant_Phone_Number; ?>">
                                            </div>

                                            <div class="form-group">
                                                <label for="subDivision">Complainant Relation <span
                                                        style="color: red;">*</span></label>
                                                <select class="form-control" name="Complainant_relation"
                                                    id="Complainant_relation">
                                                    <option selected value="<?php echo $Complainant_relation; ?>">
                                                        <?php echo !empty($Complainant_relation) ? $Complainant_relation : 'Select Relation'; ?>
                                                    </option>

                                                    <option value="Parent">Parent</option>
                                                    <option value="Child">Child</option>
                                                    <option value="Sibling">Sibling</option>
                                                    <option value="Grandparent">Grandparent</option>
                                                    <option value="Husband">Husband</option>
                                                    <option value="Wife">Wife</option>
                                                    <option value="Friends">Friend</option>
                                                    <option value="Other">Other</option>

                                                </select>
                                            </div>
                                            <div class="form-group mb-5">
                                                <label for="complainant-address">Complainant Address <span
                                                        style="color: red;">*</span></label>
                                                <textarea class="form-control" id="victim-address"
                                                    name="Complainant_Address"
                                                    rows="3"><?php echo $complainant_Address; ?></textarea>

                                            </div>
                                            <h5 class="text-center h3">Victim Information</h5>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="victim-name">Name <span style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="victim-name" name="name"
                                                    placeholder="Enter Name" value="<?php echo $name; ?>" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="victim-father-name">Father Name <span
                                                        style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="victim-father-name"
                                                    name="father_name" placeholder="Enter Father Name"
                                                    value="<?php echo $father_name; ?>" required>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="victim-address">Address <span
                                                        style="color: red;">*</span></label>
                                                <textarea class="form-control" id="victim-address" name="address"
                                                    rows="3" required><?php echo $address; ?></textarea>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="victim-village-name">Village Name <span
                                                        style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="victim-village-name"
                                                    name="village_name" placeholder="Enter Village Name"
                                                    value="<?php echo $village_name; ?>" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="victim-pin-code">Pin Code <span
                                                        style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="victim-pin-code"
                                                    name="pincode" placeholder="Enter Pin Code"
                                                    value="<?php echo $pincode; ?>" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="victim-phone-number">Phone Number <span
                                                        style="color: red;">*</span></label>
                                                <input type="number" class="form-control" id="victim-phone-number"
                                                    name="phone_no" placeholder="Enter Phone Number"
                                                    value="<?php echo $phone_no; ?>" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="victim-age">Age <span style="color: red;">*</span></label>
                                                <input type="number" class="form-control" id="victim-age" name="age"
                                                    placeholder="Age" value="<?php echo $age; ?>" required>
                                            </div>

                                            <div class="form-check form-check-inline mt-3 mb-3">

                                                <input class="form-check-input" type="radio" name="gender" id="male"
                                                    value="male" <?php echo ($gender == 'male') ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="male">
                                                    Male
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender" id="female"
                                                    value="female"
                                                    <?php echo ($gender == 'female') ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="female">
                                                    Female
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    id="Transgender" value="Transgender"
                                                    <?php echo ($gender == 'Transgender') ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="Transgender">
                                                    Transgender
                                                </label>
                                            </div>



                                            <div class="form-group col-md-6">
                                                <label for="subDivision">Sub Division <span
                                                        style="color: red;">*</span></label>
                                                <select class="form-control" name="sub_div" id="subDivision" required>
                                                    <option selected value="<?php echo $sub_div; ?>">
                                                        <?php echo $sub_div; ?></option>
                                                    <?php
$district = $_COOKIE['district'];
$sql = "SELECT * FROM sub_division WHERE `district`='$district'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<option value="' . $row['Division'] . '">' . $row['Division'] . '</option>';
    }
}
?>
                                                </select>
                                            </div>

                                            <div class="form-group  col-md-6">
                                                <label for="victim-station-limit">Station Limit <span
                                                        style="color: red;">*</span></label>
                                                <select class="form-control" id="stationLimit" name="station_limit"
                                                    required>
                                                    <option selected value="<?php echo $station_limit; ?>">
                                                        <?php echo $station_limit; ?></option>
                                                </select>
                                            </div>
                                            <div class="form-group  col-md-12">
                                                <label for="victim-gist">Gist Of Case <span
                                                        style="color: red;">*</span></label>
                                                <textarea class="form-control" id="victim-gist" name="gist" rows="5"
                                                    required><?php echo $gist; ?></textarea>
                                            </div>
                                        </div>
                                        <button type="submit" name="update" value="update"
                                            class="btn btn-primary">Submit</button>
                                    </form>

                                </div>

                                <!-- victime bank account number -->
                                <div class="tab-pane fade" id="outer-nav-vbank" role="tabpanel"
                                    aria-labelledby="outer-nav-vbank-tab">

                                    <!-- adding account number code start here -->
                                    <div class="row mt-3">
                                        <div class="col-md-12">
                                            <form method="POST" action="">
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">Account Number
                                                        <span style="color: red;">*</span></label>
                                                    <input type="number" class="form-control" name="Account_number"
                                                        id="exampleInputEmail1" aria-describedby="emailHelp"
                                                        value="<?php echo $v_account_no ?>" required>
                                                    <input type="hidden" name="vbank" value="vbank">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">Account Holder
                                                        Name <span style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" name="account_holder"
                                                        id="exampleInputEmail1" aria-describedby="emailHelp"
                                                        value="<?php echo $v_acc_name ?>" required>

                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">Bank Name <span
                                                            style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" name="bank_name"
                                                        id="exampleInputEmail1" aria-describedby="emailHelp"
                                                        value="<?php echo $v_bank ?>" required>

                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">IFSC Code <span
                                                            style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" name="ifsc_code"
                                                        id="exampleInputEmail1" aria-describedby="emailHelp"
                                                        value="<?php echo $v_ifsc_code ?>" required>

                                                </div>
                                                <div class="mb-3">
                                                    <label for="exampleInputEmail1" class="form-label">Branch
                                                        Name <span style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" name="branch_Name"
                                                        id="exampleInputEmail1" aria-describedby="emailHelp"
                                                        value="<?php echo $branch ?>" required>

                                                </div>

                                                <button type="submit" name="vbank"
                                                    class="btn btn-primary">Submit</button>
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


                                            <!-- adding mobile number code start here -->
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <form method="POST" action="">
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Mobile
                                                                Number</label>
                                                            <input type="number" class="form-control" name="number"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp"
                                                                required>

                                                        </div>


                                                        <button type="submit" name="Submitnumber"
                                                            class="btn btn-primary">Add</button>
                                                    </form>
                                                </div>
                                                <div class="col-md-6">

                                                    <table class="table table-bordered" id="dataTable" width="100%"
                                                        cellspacing="0">
                                                        <thead>
                                                            <tr>
                                                                <th>Mobile Number</th>

                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
// Fetch numbers from the database
$caseId = $_GET['id'];
$case = $_GET['case'];

// $copycaseId = '1';
$copycase = 'CSR';

//$sql = "SELECT * FROM `numbers` WHERE `case_no` = '$caseId' AND `case` = '$case'";
$sql = "SELECT * FROM `numbers`
                                                                WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";

$result = mysqli_query($conn, $sql);

// Check if any numbers are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                            <tr>
                                                                <td><?php echo $row["number"] ?></td>

                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="delete_id"
                                                                            value="<?=$id;?>">
                                                                        <input type="hidden" name="phone"
                                                                            value="delete">


                                                                        <button type="submit"
                                                                            class="btn btn-danger btn-sm">Delete</button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
}
}?>
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>
                                            <!-- adding mobile number code end here -->

                                        </div>
                                        <div class="tab-pane fade" id="inner-nav-profile" role="tabpanel"
                                            aria-labelledby="inner-nav-profile-tab">


                                            <!-- adding account number code start here -->
                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <form method="POST" action="">
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Account
                                                                Number <span style="color: red;">*</span></label>
                                                            <input type="number" class="form-control"
                                                                name="Account_number" id="exampleInputEmail1"
                                                                aria-describedby="emailHelp" required>

                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Account
                                                                Holder Name</label>
                                                            <input type="text" class="form-control"
                                                                name="account_holder" id="exampleInputEmail1"
                                                                aria-describedby="emailHelp">

                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Bank
                                                                Name</label>
                                                            <input type="text" class="form-control" name="bank_name"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp">

                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">IFSC
                                                                Code</label>
                                                            <input type="text" class="form-control" name="ifsc_code"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp">

                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Branch
                                                                Name</label>
                                                            <input type="text" class="form-control" name="branch_Name"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp">

                                                        </div>

                                                        <button type="submit" name="Submitacc"
                                                            class="btn btn-primary">Add</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-5">

                                                <table class="table table-bordered" id="dataTable" width="100%"
                                                    cellspacing="0">
                                                    <thead>
                                                        <tr>
                                                            <th>Account Number</th>
                                                            <th>Account Holder Name</th>
                                                            <th>Bank Name</th>
                                                            <th>IFSC Code</th>
                                                            <th>Branch Name</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
// Fetch numbers from the database
$caseId = $_GET['id'];
$case = $_GET['case'];
$sql = "SELECT * FROM `acc_numbers` WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";
$result = mysqli_query($conn, $sql);

// Check if any numbers are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                        <tr>
                                                            <td><?php echo $row["Account_number"] ?></td>
                                                            <td><?php echo $row["account_holder"] ?></td>
                                                            <td><?php echo $row["bank_name"] ?></td>
                                                            <td><?php echo $row["ifsc_code"] ?></td>
                                                            <td><?php echo $row["branch_Name"] ?></td>
                                                            <td>
                                                                <form method="post">
                                                                    <input type="hidden" name="delete_id"
                                                                        value="<?php echo $id; ?>">
                                                                    <input type="hidden" name="acc" value="delete">
                                                                    <button type="submit"
                                                                        class="btn btn-danger btn-sm">Delete</button>
                                                                </form>


                                                            </td>
                                                        </tr>
                                                        <?php
}
}?>
                                                    </tbody>
                                                </table>


                                            </div>

                                            <!-- adding mobile number code end here -->

                                        </div>
                                        <div class="tab-pane fade" id="inner-nav-contact" role="tabpanel"
                                            aria-labelledby="inner-nav-contact-tab">

                                            <!-- this is social media links code -->
                                            <!-- this is social media links code -->
                                            <div class="row mt-3">
                                                <div class="col-md-4">
                                                    <form method="POST" action="">
                                                        <div class="mb-3">
                                                            <label for="app" class="form-label">Application <span
                                                                    style="color: red;">*</span></label>
                                                            <select class="form-select form-control" name="app" id="app"
                                                                aria-label="Default select example" required>
                                                                <option selected disabled>Select Application</option>
                                                                <?php
// Fetch data from the database
$query = "SELECT * FROM `add_application`";
$result = $conn->query($query);
$socialapps = $result->fetch_all(MYSQLI_ASSOC);
foreach ($socialapps as $socialapp) {
    ?>
                                                                <option
                                                                    value="<?php echo $socialapp['social_media']; ?>">
                                                                    <?php echo $socialapp['social_media']; ?></option>
                                                                <?php
}?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="socialMedia" class="form-label">Social Media
                                                                (Link, ID, Etc)<span
                                                                    style="color: red;">*</span></label>
                                                            <input type="text" class="form-control" name="social_media"
                                                                id="socialMedia" aria-describedby="socialMediaHelp"
                                                                required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="socialMedia" class="form-label">Profile
                                                                Name</label>
                                                            <input type="text" class="form-control" name="profile"
                                                                id="socialMedia" aria-describedby="socialMediaHelp">
                                                        </div>
                                                        <button type="submit" name="SubmitSocialMedia"
                                                            class="btn btn-primary">Add</button>
                                                    </form>
                                                </div>
                                                <div class="col-md-8">
                                                    <table class="table table-bordered" id="dataTable" width="100%"
                                                        cellspacing="0">
                                                        <thead>
                                                            <tr>
                                                                <th>Social Media</th>
                                                                <th>Profile Name</th>
                                                                <th>App</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
// Fetch social media links from the database
$caseId = $_GET['id'];
$case = $_GET['case'];
$sql = "SELECT * FROM `social_media` WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";
$result = mysqli_query($conn, $sql);

// Check if any social media links are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                            <tr>

                                                                <td><?php echo htmlspecialchars($row["social_media"]); ?>
                                                                </td>
                                                                <td><?php echo htmlspecialchars($row["profile"]); ?>
                                                                </td>
                                                                <td><?php echo htmlspecialchars($row["app"]); ?></td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="delete_id"
                                                                            value="<?php echo $id; ?>">
                                                                        <input type="hidden" name="social_media_action"
                                                                            value="delete">
                                                                        <button type="submit"
                                                                            class="btn btn-danger btn-sm">Delete</button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
}
}?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>


                                        </div>

                                        <div class="tab-pane fade" id="inner-nav-upi" role="tabpanel"
                                            aria-labelledby="inner-nav-upi-tab">


                                            <!-- this is upi code -->
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <form method="POST" action="">
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">UPI
                                                                Number</label>
                                                            <input type="text" class="form-control" name="upi_number"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp"
                                                                required>
                                                            <div id="emailHelp" class="form-text">

                                                            </div>
                                                        </div>

                                                        <button type="submit" name="Submitupi"
                                                            class="btn btn-primary">Add</button>
                                                    </form>
                                                </div>
                                                <div class="col-md-6">

                                                    <table class="table table-bordered" id="dataTable" width="100%"
                                                        cellspacing="0">
                                                        <thead>
                                                            <tr>
                                                                <th>UPI Number</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
// Fetch numbers from the database
$caseId = $_GET['id'];
$case = $_GET['case'];
$sql = "SELECT * FROM `upi` WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";
$result = mysqli_query($conn, $sql);

// Check if any numbers are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                            <tr>
                                                                <td><?php echo $row["upi"] ?></td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="delete_id"
                                                                            value="<?php echo $id; ?>">
                                                                        <input type="hidden" name="upi" value="delete">
                                                                        <button type="submit"
                                                                            class="btn btn-danger btn-sm">Delete</button>
                                                                    </form>


                                                                </td>
                                                            </tr>
                                                            <?php
}
}?>
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>

                                        </div>
                                        <div class="tab-pane fade" id="inner-nav-sms" role="tabpanel"
                                            aria-labelledby="inner-nav-sms-tab">
                                            <!-- sms header code start -->
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <form method="POST" action="">
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">SMS
                                                                Header</label>
                                                            <input type="text" class="form-control" name="sms_Header"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp"
                                                                required>
                                                            <div id="emailHelp" class="form-text">

                                                            </div>
                                                        </div>

                                                        <button type="submit" name="Submitsms"
                                                            class="btn btn-primary">Add</button>
                                                    </form>
                                                </div>
                                                <div class="col-md-6">

                                                    <table class="table table-bordered" id="dataTable" width="100%"
                                                        cellspacing="0">
                                                        <thead>
                                                            <tr>
                                                                <th>SMS Header</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
// Fetch numbers from the database
$caseId = $_GET['id'];
$case = $_GET['case'];
$sql = "SELECT * FROM `sms` WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";
$result = mysqli_query($conn, $sql);

// Check if any numbers are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                            <tr>
                                                                <td><?php echo $row["sms"] ?></td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="delete_id"
                                                                            value="<?php echo $id; ?>">
                                                                        <input type="hidden" name="sms" value="delete">
                                                                        <button type="submit"
                                                                            class="btn btn-danger btn-sm">Delete</button>
                                                                    </form>


                                                                </td>
                                                            </tr>
                                                            <?php
}
}?>
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>
                                        </div>


                                        <div class="tab-pane fade" id="inner-nav-email" role="tabpanel"
                                            aria-labelledby="inner-nav-sms-tab">
                                            <!-- email header code start -->
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <form method="POST" action="">
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1"
                                                                class="form-label">Email</label>
                                                            <input type="email" class="form-control" name="email_match"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp"
                                                                required>
                                                            <div id="emailHelp" class="form-text">

                                                            </div>
                                                        </div>

                                                        <button type="submit" name="Submitemail"
                                                            class="btn btn-primary">Add</button>
                                                    </form>
                                                </div>
                                                <div class="col-md-6">

                                                    <table class="table table-bordered" id="dataTable" width="100%"
                                                        cellspacing="0">
                                                        <thead>
                                                            <tr>
                                                                <th>Email</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
// Fetch numbers from the database
$caseId = $_GET['id'];
$case = $_GET['case'];
$sql = "SELECT * FROM `email` WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";
$result = mysqli_query($conn, $sql);

// Check if any numbers are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                            <tr>
                                                                <td><?php echo $row["email"] ?></td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="delete_id"
                                                                            value="<?php echo $id; ?>">
                                                                        <input type="hidden" name="email"
                                                                            value="delete">
                                                                        <button type="submit"
                                                                            class="btn btn-danger btn-sm">Delete</button>
                                                                    </form>


                                                                </td>
                                                            </tr>
                                                            <?php
}
}?>
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>
                                        </div>


                                        <div class="tab-pane fade" id="inner-nav-domin" role="tabpanel"
                                            aria-labelledby="inner-nav-domin-tab">
                                            <!-- email header code start -->
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <form method="POST" action="">
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">Domin
                                                                Name</label>
                                                            <input type="text" class="form-control" name="domin"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp"
                                                                required>
                                                            <div id="emailHelp" class="form-text">

                                                            </div>
                                                        </div>

                                                        <button type="submit" name="Submitdomin"
                                                            class="btn btn-primary">Add</button>
                                                    </form>
                                                </div>
                                                <div class="col-md-6">

                                                    <table class="table table-bordered" id="dataTable" width="100%"
                                                        cellspacing="0">
                                                        <thead>
                                                            <tr>
                                                                <th>Domin</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
// Fetch numbers from the database
$caseId = $_GET['id'];
$case = $_GET['case'];
$sql = "SELECT * FROM `domin` WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";
$result = mysqli_query($conn, $sql);

// Check if any numbers are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                            <tr>
                                                                <td><?php echo $row["domin"] ?></td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="delete_id"
                                                                            value="<?php echo $id; ?>">
                                                                        <input type="hidden" name="domin"
                                                                            value="delete">
                                                                        <button type="submit"
                                                                            class="btn btn-danger btn-sm">Delete</button>
                                                                    </form>


                                                                </td>
                                                            </tr>
                                                            <?php
}
}?>
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="inner-nav-imei" role="tabpanel"
                                            aria-labelledby="inner-nav-imei-tab">


                                            <!-- adding mobile number code start here -->
                                            <div class="row mt-3">
                                                <div class="col-md-6">
                                                    <form method="POST" action="">
                                                        <div class="mb-3">
                                                            <label for="exampleInputEmail1" class="form-label">IMEI
                                                                Number</label>
                                                            <input type="text" class="form-control" name="imei"
                                                                id="exampleInputEmail1" aria-describedby="emailHelp"
                                                                required>

                                                        </div>

                                                        <button type="submit" class="btn btn-primary">Add</button>
                                                    </form>
                                                </div>
                                                <div class="col-md-6">

                                                    <table class="table table-bordered" id="dataTable" width="100%"
                                                        cellspacing="0">
                                                        <thead>
                                                            <tr>

                                                                <th>IMEI Number</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
// Fetch numbers from the database
$caseId = $_GET['id'];
$case = $_GET['case'];
$sql = "SELECT * FROM `imei` WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";

$result = mysqli_query($conn, $sql);

// Check if any numbers are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                            <tr>

                                                                <td><?php echo $row["imei"] ?></td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="delete_id"
                                                                            value="<?=$id;?>">
                                                                        <input type="hidden" name="imei" value="delete">


                                                                        <button type="submit"
                                                                            class="btn btn-danger btn-sm">Delete</button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
}
}?>
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>
                                            <!-- adding mobile number code end here -->




                                        </div>
                                        <!--
accused arrested  code  -->
                                        <div class="tab-pane fade" id="inner-nav-accused" role="tabpanel"
                                            aria-labelledby="inner-nav-accused-tab">


                                            <!-- adding mobile number code start here -->
                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <form method="POST" action="" enctype="multipart/form-data">
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="accused_name">Accused Name</label>
                                                                    <input type="text" class="form-control"
                                                                        id="accused_name" name="accused_name" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="arrested_Date">Accused Arrested
                                                                        Date</label>
                                                                    <input type="date" class="form-control"
                                                                        id="arrested_Date" name="arrested_Date"
                                                                        required>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="address">Accused Arrested
                                                                        Address</label>
                                                                    <textarea class="form-control" name="address"
                                                                        id="address" required></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="arrested_place">Accused Arrested
                                                                        Place</label>
                                                                    <input type="text" class="form-control"
                                                                        id="arrested_place" name="arrested_place">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="passport">Accused Passport</label>
                                                                    <input type="text" class="form-control"
                                                                        id="passport" name="passport">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="image">Accused Image</label>
                                                                    <input class="form-control" type="file" id="image"
                                                                        name="image" accept="image/*">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <button type="submit"
                                                                    class="btn btn-primary">Add</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="col-md-12">

                                                    <table class="table table-bordered mt-3" id="dataTable" width="100%"
                                                        cellspacing="0">
                                                        <thead>
                                                            <tr>

                                                                <th>Accused Name</th>
                                                                <th>Arrested Date</th>
                                                                <th>Arrested Address</th>
                                                                <th>Arrested Place</th>
                                                                <th>Accused Passport</th>
                                                                <th>File</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
// Fetch numbers from the database
$caseId = $_GET['id'];
$case = $_GET['case'];
$sql = "SELECT * FROM `accused_data` WHERE (`case_no` = '$caseId' AND `case` = '$case')
                                                                OR (`case_no` = '$copycaseId' AND `case` = '$copycase');";

$result = mysqli_query($conn, $sql);

// Check if any numbers are fetched
if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        ?>
                                                            <tr>

                                                                <td><?php echo $row["accused_name"] ?></td>
                                                                <td><?php echo $row["arrested_Date"] ?></td>
                                                                <td><?php echo $row["address"] ?></td>
                                                                <td><?php echo $row["arrested_place"] ?></td>
                                                                <td><?php echo $row["passport"] ?></td>
                                                                <td><img class="myImg" src="<?php echo $row["image"] ?>
" alt="<?php echo $row["accused_name"] ?>
" style="width: 100px;height:100px"></td>
                                                                <td>
                                                                    <form method="post">
                                                                        <input type="hidden" name="delete_id"
                                                                            value="<?=$id;?>">
                                                                        <input type="hidden" name="accused_name"
                                                                            value="delete">


                                                                        <button type="submit"
                                                                            class="btn btn-danger btn-sm">Delete</button>
                                                                    </form>
                                                                </td>
                                                            </tr>
                                                            <?php
}
}?>
                                                        </tbody>
                                                    </table>


                                                </div>
                                            </div>
                                            <!-- adding mobile number code end here -->




                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="outer-nav-Additional" role="tabpanel"
                                    aria-labelledby="outer-nav-Additional-tab">
                                    <form action="" method="POST">
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="status">Status</label>
                                                    <select class="form-select form-control"
                                                        aria-label="Default select example" id="status" name="status">
                                                        <option value="<?=$action_taken?>" selected>
                                                            <?=$action_taken?></option>
                                                        <option value="Under Investigation">Under Investigation</option>
                                                        <option value="Completed">Completed</option>
                                                        <option value="Yet to be Arrested">Yet to be Arrested</option>
                                                        <option value="Action in Process">Action in Process</option>
                                                        <option value="Mistake of Fact">Mistake of Fact</option>
                                                        <option value="Accused Arrested">Accused Arrested</option>
                                                        <option value="Unidentified">Unidentified</option>
                                                        <option value="Closed">Closed</option>
                                                    </select>
                                                </div>
                                            </div>





                                            <div class="col-md-12 ">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <button type="submit" class="btn btn-dark">Submit</button>
                                                        </div>
                                                    </div>

                                                    <?php

$id = $_GET['id'];

?>

                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <a href="view.php?id=<?php echo $id; ?>&case=<?php echo $case; ?>"
                                                                class="btn btn-dark" target="_blank">Print</a>
                                                        </div>
                                                    </div>
                                                    <?php
if (isset($_GET['case']) && $_GET['case'] == 'CSR') {
    // Check if $copy_csr variable is set and holds a value
    if (isset($copy_csr) && $copy_csr == 1) {
        // If $copy_csr equals 1, show the 'Already FIR Convented' button
        ?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <button type="button" class="btn btn-success"
                                                                data-toggle="modal" data-target="#formModal"
                                                                disabled>Already FIR Convented</button>
                                                        </div>
                                                    </div>
                                                    <?php
} else {
        // If $copy_csr is not equal to 1, show the 'Convent FIR' button
        ?>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <button type="button" class="btn btn-success"
                                                                data-toggle="modal" data-target="#formModal">Convent
                                                                FIR</button>
                                                        </div>
                                                    </div>
                                                    <?php
}
}

?>
                                                </div>
                                            </div>

                                        </div>
                                    </form>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
            <!-- Modal Structure -->

            <?php
// php csr to fir conventing

// INSERT INTO fir (id, column1, column2, column3, ...)
// SELECT id, column1, column2, column3, ...
// FROM csr
// WHERE id = your_row_id;

?>


            <!-- The Modal for image view -->
            <div id="myModal" class="c_modal">
                <span class="close">&times;</span>
                <img class="modal-content" id="img01">
                <div id="caption"></div>
            </div>


            <div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="formModalLabel">Give FIR Number</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="fir_no">FIR NO <span style="color: red;">*</span></label>
                                        <input type="text" class="form-control" id="fir_no" name="fir_no"
                                            placeholder="Enter FIR No" Value="<?=$case_no?>" required>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-center">
                                    <button type="submit" name="Convert" class="btn btn-dark">Convent CSR To
                                        FIR</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Footer -->
            <?php include 'include/footer.php';?>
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
    var modal = document.getElementById("myModal");

    // Get the modal image and caption
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");

    // Get all elements with the class 'myImg'
    var images = document.getElementsByClassName("myImg");

    // Loop through all images and add a click event
    for (var i = 0; i < images.length; i++) {
        images[i].onclick = function() {
            modal.style.display = "block";
            modalImg.src = this.src;
            captionText.innerHTML = this.alt;
        }
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }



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
    // this is use to if Accused_arested

    // $(document).ready(function() {
    //     $('#status').on('change', function() {
    //         if ($(this).val() == "Accused Arrested") {
    //             $('.Accused_arrested').css('display', 'block');
    //         } else {
    //             $('.Accused_arrested').css('display', 'none');
    //         }
    //     });
    // });
    </script>


</body>

</html>