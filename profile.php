<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'conn/conn.php';
include_once 'fun.php';

session_start();

/// verfing session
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

// fetch data from database
$sql = "SELECT * FROM users WHERE id = $current_user";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $fullName = $row['full_name'];
        $phoneNumber = $row['phone_number'];
        $gender = $row['gender'];
        $station_Limit = $row['station_Limit'];
        $subDivision = $row['sub_division'];
        $email = $row['email'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    // Get form data
    $fullName = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phoneNumber = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $station_Limit = mysqli_real_escape_string($conn, $_POST['station_Limit']);
    $subDivision = mysqli_real_escape_string($conn, $_POST['sub_division']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Update query
    $updateSql = "UPDATE users SET full_name='$fullName', phone_number='$phoneNumber', gender='$gender', email='$email' WHERE id=$current_user";

    if (mysqli_query($conn, $updateSql)) {
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Profile updated successfully'];
        header("Location: profile.php");
        exit;
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Error updating profile: ' . mysqli_error($conn)];
    }
}

if (isset($_POST['value'])) {
    // Handle AJAX request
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
}
?>


<?php include 'include/head.php'; ?>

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
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary mb-3">Your Profile</h6>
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
                            <form method="POST" action="">
                                <!-- Form Row-->
                                <div class="row gx-3 mb-3">
                                    <!-- Form Group (first name)-->
                                    <div class="col-md-6">
                                        <label class="small mb-1" for="inputFirstName">First name</label>
                                        <input class="form-control" id="inputFirstName" name="full_name" type="text" value="<?= $fullName ?>">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="small mb-1" for="inputLastName">Phone Number</label>
                                        <input class="form-control" id="inputLastName" name="phone_number" type="number" value="<?= $phoneNumber ?>">
                                    </div>
                                </div>

                                <!-- Form Group (email address)-->
                                <div class="mb-3">
                                    <label class="small mb-1" for="inputEmailAddress">Email address</label>
                                    <input class="form-control" id="inputEmailAddress" name="email" type="email" value="<?= $email ?>">
                                </div>

              

                                <div class="col">
                                    <div class="form-check form-check-inline mt-3 mb-3">
                                        <input class="form-check-input" type="radio" name="gender" id="male" value="male" <?= ($gender == 'male') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="male">Male</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="female" value="female" <?= ($gender == 'female') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="female">Female</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="Transgender" value="Transgender" <?= ($gender == 'Transgender') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="Transgender">Transgender</label>
                                    </div>
                                </div>

                                <!-- Save changes button-->
                                <button class="btn btn-primary" type="submit" name="update_profile">Save changes</button>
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
            </script>
            <!-- Footer -->
            <?php include 'include/footer.php'; ?>
            <!-- End of Footer -->

            <script>
                $(document).ready(function() {
                    $('#subDivision').change(function() {
                        var selectedValue = $(this).val();
                        console.log(selectedValue);
                        $.ajax({
                            url: 'profile.php',
                            type: 'POST',
                            data: {
                                value: selectedValue
                            },
                            success: function(response) {
                                try {
                                    var data = JSON.parse(response);
                                    var options = '<option value="">Select Station Limit</option>';
                                    for (var i = 0; i < data.length; i++) {
                                        options += '<option value="' + data[i] + '">' + data[i] + '</option>';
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
            </script>
        </div>
    </div>
    <?php

            ?>
</body>

</html>
