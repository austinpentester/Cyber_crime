<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conn/conn.php';
include_once './helperFunction/SessionHelper.php';

// Start session
session_start();

if (isset($_COOKIE['role']) || isset($_COOKIE['user']) || isset($_COOKIE['token']) || isset($_COOKIE['district'])) {
    header('Location: logout.php');
    exit();
}

// Check if form is submitted
{
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Retrieve form data
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $password = trim($_POST['password']);
        $ipv6 = $_POST['ipv6'];
        $ipv4 = $_POST['ipv4'];

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die('Invalid email format');
        }

        // Prepare statement to retrieve user
        $stmt = $conn->prepare('SELECT id, email, password, full_name, status, district FROM users WHERE email = ?');
        if ($stmt === false) {
            die('Prepare failed: ' . htmlspecialchars($conn->error));
        }

        $stmt->bind_param('s', $email);
        if ($stmt->execute() === false) {
            die('Execute failed: ' . htmlspecialchars($stmt->error));
        }

        $stmt->store_result();
        if ($stmt->errno) {
            die('Store result failed: ' . htmlspecialchars($stmt->error));
        }

        // Check if user exists
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $email, $stored_password, $full_name, $status, $district);
            $stmt->fetch();

            if ($status == 1) {
                // Verify password
                if ($password === $stored_password) { // For demonstration purposes only. Use password_hash in production.
                    // Set session and cookie
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $full_name;
                    $_SESSION['district'] = $district;

                    $token = pwdencode(rand(100000, 999999));
                    $expiry = time() + (86400 * 60);
                    $role = 'user';
                    add_session($user_id, $token, $expiry, $role, $district, $ipv4, $ipv6);
                    setcookie('username', $full_name, time() + (86400 * 30), "/");

                    // Debug: Check if session is set properly
                    if (isset($_SESSION['user_id'])) {
                        header('Location: index.php');
                        exit();
                    } else {
                        $_SESSION['message'] = 'Session not set properly.';
                    }
                } else {
                    $_SESSION['message'] = 'Invalid Password';
                }
            } else {
                $_SESSION['message'] = 'You are Not Approved By Admin';
            }
        } else {
            $_SESSION['message'] = 'No user found';
        }

        $stmt->close();
        $conn->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Cyber Crime</title>
    <link rel="icon" href="./img/logo/logo.png" type="image/x-icon">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .custom-color {
            background-color: rgb(255, 255, 255);
        }

        img {
            vertical-align: middle;
            border-style: none;
            width: 350px;
            height: 350px;
        }
    </style>
</head>

<body class="custom-color">
    <div class="container">
        <!-- Outer Row -->
        <div class="row justify-content-center mt-5">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block text-center">
                                <img class="mt-5" src="./img/logo/logo.png" alt="">
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Investigator Login</h1>
                                        <?php
                                        if (isset($_SESSION['message'])) {
                                            echo '<div class="alert alert-danger" role="alert">' . $_SESSION['message'] . '</div>';
                                            unset($_SESSION['message']);
                                        }
                                        ?>
                                    </div>
                                    <form class="user" action="login.php" method="POST">
                                        <div class="form-group">
                                            <input type="email" class="form-control form-control-user" name="email"
                                                placeholder="Enter Email..." required>
                                        </div>
                                        <input type="hidden" id="ipv6" name="ipv6">
                                        <input type="hidden" id="ipv4" name="ipv4">

                                        <div class="form-group">
                                            <input type="password" id="password" class="form-control form-control-user"
                                                name="password" placeholder="Password" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="checkbox" id="showPassword"> <label for="showPassword">Show
                                                Password</label>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-user btn-block">Login</button>
                                        <hr>
                                    </form>

                                    <div class="text-center">
                                        <a class="small" href="register.php">Create an Account!</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="js/custom_js/login.js">
    </script>
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
</body>

</html>