<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
// Include database configuration
include 'conn/conn.php';

// Separate handling for form submission and AJAX request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['full_name'])) {
        // Handle form submission
        $full_name = htmlspecialchars(trim($_POST['full_name']));
        $gender = htmlspecialchars(trim($_POST['gender']));
        // $station_Limit = htmlspecialchars(trim($_POST['station_Limit']));
        // $sub_division = htmlspecialchars(trim($_POST['sub_division']));
        $district = htmlspecialchars(trim($_POST['district']));
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $phone_number = htmlspecialchars(trim($_POST['phone_number']));
        $password = trim($_POST['password']);
        $repeat_password = trim($_POST['repeat_password']);

        if ($password === $repeat_password) {
            // Check if email already exists
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                die('Email already registered');
            }
            $stmt->close();

            // Insert user into database
            $stmt = $conn->prepare('INSERT INTO users (full_name, email, phone_number, password, gender,district) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssss', $full_name, $email, $phone_number, $password, $gender, $district);
            if ($stmt->execute()) {
                $_SESSION['message'] = 'Registration successful!';
                $_SESSION['status'] = "success";
                header("Location: " . $_SERVER['PHP_SELF']);
                exit();
            } else {
                echo 'Error: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = 'Password and Confirm Password Not Match';
            $_SESSION['status'] = "danger";
        }
    } else if (isset($_POST['value'])) {
        // Handle AJAX request for station_Limit
        $value = $_POST['value'];
        $sql = "SELECT station_Limit FROM station_limit WHERE `Sub Division` = '$value'";
        $result = $conn->query($sql);
        $response = [];

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $response[] = $row['station_Limit'];
            }
        }

        echo json_encode($response);
        $conn->close();
        exit;
    } else if (isset($_POST['value1'])) {
        // Handle AJAX request for sub_division
        $value = $_POST['value1'];
        $sql = "SELECT * FROM sub_division WHERE `district` = '$value'";
        $result = $conn->query($sql);
        $response = [];

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $response[] = $row['Division']; // Fix the correct column name here
            }
        }

        echo json_encode($response);
        $conn->close();
        exit;
    }
}

// Fetch data from the districts
$query = "SELECT * FROM `districts`";
$result = $conn->query($query);
$districts = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Crime</title>
    <link rel="icon" href="logo.png" type="image/x-icon">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
    .custom-color {
        background-color: rgb(255, 255, 255);
    }

    .form-control-user {
        font-size: 1rem;
        border-radius: 10rem;
        padding-left: 1.5rem;
    }

    .form-check-inline {
        display: inline-block;
        margin-right: 10px;
    }

    img {
        vertical-align: middle;
        border-style: none;
        width: 400px;
        height: 400px;
        padding-top: 20px;
    }
    </style>
</head>

<body class="custom-color">
    <div class="container">
        <div class="card o-hidden border-0 shadow-lg my-5 mt-5">
            <div class="card-body p-0">
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block text-center">
                        <img class="mt-5" src="logo.png" alt="">
                    </div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                                <?php
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-' . $_SESSION['status'] . '" role="alert">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
    unset($_SESSION['status']);
}
?>
                            </div>
                            <form class="user" action="register.php" method="POST">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="fullName">Full Name <span style="color: red;">*</span></label>
                                        <input type="text" name="full_name" class="form-control" id="fullName"
                                            placeholder="Enter Full Name" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="email">Email address <span style="color: red;">*</span></label>
                                        <input type="email" name="email" class="form-control" id="email"
                                            placeholder="Enter email" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="phoneNumber">Phone Number <span style="color: red;">*</span></label>
                                        <input type="tel" name="phone_number" class="form-control" id="phoneNumber"
                                            placeholder="Enter Phone Number" required>
                                    </div>
                                    <div class="form-group col-md-6 mt-4">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="male"
                                                value="male" checked>
                                            <label class="form-check-label" for="male">Male</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="female"
                                                value="female">
                                            <label class="form-check-label" for="female">Female</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="other"
                                                value="other">
                                            <label class="form-check-label" for="other">Transgender</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="district1">District <span style="color: red;">*</span></label>
                                        <select class="form-control" id="district1" name="district" required>
                                            <option value="">Select Your District</option>
                                            <?php foreach ($districts as $district): ?>
                                            <option value="<?php echo $district['district_name']; ?>">
                                                <?php echo $district['district_name']; ?></option>
                                            <?php endforeach;?>
                                        </select>
                                    </div>
                                    <!-- <div class="form-group col-md-6">
                                        <label for="sub_division">Sub Division <span style="color: red;">*</span></label>
                                        <select class="form-control" id="sub_division" name="sub_division"></select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="stationLimit">Station Limit <span style="color: red;">*</span></label>
                                        <select class="form-control" id="stationLimit" name="station_Limit" required>
                                            <option value="">Select Station Limit</option>
                                        </select>
                                    </div> -->
                                    <div class="form-group col-md-6">
                                        <label for="password">Password <span style="color: red;">*</span></label>
                                        <input type="password" name="password" class="form-control" id="password"
                                            placeholder="Password" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="confirmPassword">Confirm Password <span
                                                style="color: red;">*</span></label>
                                        <input type="password" name="repeat_password" class="form-control"
                                            id="confirmPassword" placeholder="Confirm Password" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="checkbox" id="showPassword"> <label for="showPassword">Show
                                        Password</label>
                                </div>
                                <button type="submit" class="btn btn-primary">Register</button>
                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="login.php">Already have an account? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
include 'include/footer.php';
?>
    <script>
    $(document).ready(function() {
        // $('#district1').change(function() {
        //     var selectedValue = $(this).val();
        //     console.log(selectedValue);
        //     $.ajax({
        //         url: window.location.href,
        //         type: 'POST',
        //         data: { value1: selectedValue },
        //         success: function(response) {
        //             try {
        //                 var data = JSON.parse(response);
        //                 console.log(data);
        //                 var options = '<option value="">Select Sub Division</option>';
        //                 for (var i = 0; i < data.length; i++) {
        //                     options += '<option value="' + data[i] + '">' + data[i] + '</option>';
        //                 }
        //                 $('#sub_division').html(options);
        //             } catch (e) {
        //                 console.error('Parsing error:', e);
        //                 console.error('Response:', response);
        //             }
        //         },
        //         error: function(xhr, status, error) {
        //             console.log('Error:', error);
        //         }
        //     });
        // });

        // $('#sub_division').change(function() {
        //     var selectedValue = $(this).val();
        //     console.log(selectedValue);
        //     $.ajax({
        //         url: window.location.href,
        //         type: 'POST',
        //         data: { value: selectedValue },
        //         success: function(response) {
        //             try {
        //                 var data = JSON.parse(response);
        //                 console.log(data);
        //                 var options = '<option value="">Select Station Limit</option>';
        //                 for (var i = 0; i < data.length; i++) {
        //                     options += '<option value="' + data[i] + '">' + data[i] + '</option>';
        //                 }
        //                 $('#stationLimit').html(options);
        //             } catch (e) {
        //                 console.error('Parsing error:', e);
        //                 console.error('Response:', response);
        //             }
        //         },
        //         error: function(xhr, status, error) {
        //             console.log('Error:', error);
        //         }
        //     });
        // });

        document.getElementById("showPassword").addEventListener("change", function() {
            var passwordField = document.getElementById("password");
            var confirmPassword = document.getElementById("confirmPassword");
            if (passwordField.type === "password") {
                passwordField.type = "text";
                confirmPassword.type = "text";
            } else {
                passwordField.type = "password";
                confirmPassword.type = "password";
            }
        });
    });
    </script>
</body>

</html>