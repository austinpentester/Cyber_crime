<?php
session_start();
include 'conn/conn.php'; // Include your database connection file

include_once 'fun.php';
// Verifying session
if (isset($_COOKIE['role']) && in_array($_COOKIE['role'], ['user', 'admin'])) {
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form inputs
    $current_user = $_COOKIE['user'];
    $currentPassword = mysqli_real_escape_string($conn, $_POST['currentPassword']);
    $newPassword = mysqli_real_escape_string($conn, $_POST['newPassword']);
    $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);

    // Check if new password and confirm password match
    if ($newPassword !== $confirmPassword) {
        $_SESSION['message'] = [
            'type' => 'danger',
            'text' => 'New password and confirm password do not match.'
        ];
        header("Location: change_password_page.php");
        exit();
    }

    // Fetch the current password from the database
    $role = $_COOKIE['role'];
    if($role === 'user'){
        $sql = "SELECT password FROM users WHERE id = '$current_user'";
    }else if($role === 'admin'){
        $sql = "SELECT password FROM admin WHERE id = '$current_user'";
    }
    
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $hashedPassword = $row['password'];

        // Verify the current password
        if ($currentPassword === $hashedPassword) {
            if($role === 'user'){
                $updateSql = "UPDATE users SET password = '$confirmPassword' WHERE id = '$current_user'";
            }elseif($role === 'admin'){
                $updateSql = "UPDATE admin SET password = '$confirmPassword' WHERE id = '$current_user'";

            }
            if (mysqli_query($conn, $updateSql)) {
                $_SESSION['message'] = [
                    'type' => 'success',
                    'text' => 'Password changed successfully.'
                ];
            } else {
                $_SESSION['message'] = [
                    'type' => 'danger',
                    'text' => 'Error updating password. Please try again.'
                ];
            }
        } else {
            $_SESSION['message'] = [
                'type' => 'danger',
                'text' => 'Current password is incorrect.'
            ];
        }
    } else {
        $_SESSION['message'] = [
            'type' => 'danger',
            'text' => 'User not found.'
        ];
    }

    // Redirect back to the change password page
    header("Location: ChangePassword.php");
    exit();
}
?>
<?php include 'include/head.php'; ?>


<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php
        include 'include/sidebar.php';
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



                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary mb-3">Change Password</h6>
                            <?php
                            if (isset($_SESSION['message'])) {
                                $messageType = $_SESSION['message']['type']; // e.g., 'success', 'danger', 'warning', 'info'
                                $messageText = $_SESSION['message']['text'];
                                echo '<div class="alert alert-' . $messageType . '" role="alert">' . $messageText . '</div>';
                                unset($_SESSION['message']); // Clear the message after displaying it
                            }
                            ?>
                        </div>
                        <div class="card-body">
                            <form id="changePasswordForm" method="post" action="ChangePassword.php">
                                <!-- Form Row-->
                                <div class="row gx-3 mb-3">
                                    <!-- Form Group (current password)-->
                                    <div class="col-md-12 mt-3">
                                        <label class="mb-1" for="currentPassword">Current Password <span style="color: red;">*</span></label>
                                        <input class="form-control" id="currentPassword" name="currentPassword" type="password" placeholder="Enter your current password" required>
                                    </div>
                                    <!-- Form Group (new password)-->
                                    <div class="col-md-12 mt-3">
                                        <label class="mb-1" for="newPassword">New Password <span style="color: red;">*</span></label>
                                        <input class="form-control" id="newPassword" name="newPassword" type="password" placeholder="Enter your new password" required>
                                    </div>
                                    <!-- Form Group (confirm password)-->
                                    <div class="col-md-12 mt-3">
                                        <label class="mb-1" for="confirmPassword">Confirm Password <span style="color: red;">*</span></label>
                                        <input class="form-control" id="confirmPassword" name="confirmPassword" type="password" placeholder="Confirm your new password" required>
                                    </div>
                                </div>
                                <!-- Save changes button-->
                                <button class="btn btn-dark" type="button" onclick="validatePassword()">Change Password</button>
                            </form>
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

                function validatePassword() {
                    var currentPassword = document.getElementById("currentPassword").value;
                    var newPassword = document.getElementById("newPassword").value;
                    var confirmPassword = document.getElementById("confirmPassword").value;

                    if (!currentPassword || !newPassword || !confirmPassword) {
                        alert("All fields are required.");
                        return false;
                    }

                    if (newPassword !== confirmPassword) {
                        alert("New password and confirm password do not match.");
                        return false;
                    }

                    document.getElementById("changePasswordForm").submit();
                }
            </script>
            <!-- Footer -->
            <?php
            include 'include/footer.php';
            ?>
            <!-- End of Footer -->

</body>

</html>
