<?php
// Include database configuration
// Check if the user is logged in
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'conn/conn.php';
include_once 'fun.php';
include_once 'function.php';
include_once './helperFunction/Helper.php';

// Verifying session
if (isset($_COOKIE['role']) && in_array($_COOKIE['role'], ['super_admin'])) {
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

// Start session
session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['Register'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $district = $_POST['district'];
    $data = [
        'username' => $email,
        'password' => $password,
        'district' => $district,
        'status' => 1,

    ];
    // Check if the email and district already exist
    $check_sql = "SELECT * FROM `admin` WHERE `username` = '$email' or `district` = '$district'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['message'] = 'Email and District already exist.';
    } else {
        if (insertData('admin', $data)) {
            $_SESSION['message'] = 'Admin Created successfully.';
        } else {
            $_SESSION['message'] = 'Error creating user.';
        }
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
    if (deleteWhere($_POST['user_id'], 'admin')) {
        $_SESSION['message'] = 'Admin Delete successfully.';
    } else {
        $_SESSION['message'] = 'Failed to Delete user.';
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Fetch users data from the database
$query = "SELECT * FROM `admin`";
$result = mysqli_query($conn, $query);

$new_users = [];
$users = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['status'] == 1) {
            $new_users[] = $row;
        } else {
            $users[] = $row;
        }
    }
} else {
    // Handle query failure
    $_SESSION['message'] = 'Failed to fetch user data.';
}

$districts = selectAll('districts')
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
                    <h1 class="h3 mb-2 text-gray-800 mb-3">Admin's</h1>
                    <?php
                    if (isset($_SESSION['message'])) {
                        echo '<div class="alert alert-success  text-center" role="alert">' . $_SESSION['message'] . '</div>';
                        unset($_SESSION['message']);
                    }
                    ?>
                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="fir-tab" data-toggle="tab" href="#fir" role="tab"
                                aria-controls="fir" aria-selected="true">New Admin</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="csr-tab" data-toggle="tab" href="#csr" role="tab"
                                aria-controls="csr" aria-selected="false">Admin's</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="fir" role="tabpanel" aria-labelledby="fir-tab">
                            <!-- New User Table -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Create Admin</h6>
                                </div>
                                <div class="card-body">
                                    <form class="user" action="users.php" method="POST">
                                        <div class="row">

                                            <div class="form-group col-md-6">
                                                <label for="email">Email address <span
                                                        style="color: red;">*</span></label>
                                                <input type="email" name="email" class="form-control" id="email"
                                                    placeholder="Enter email" required>
                                            </div>


                                            <div class="form-group col-md-6">
                                                <label for="district1">District <span
                                                        style="color: red;">*</span></label>
                                                <select class="form-control" id="district1" name="district" required>
                                                    <option value="">Select Your District</option>
                                                    <?php foreach ($districts as $district): ?>
                                                        <option value="<?php echo $district['id']; ?>">
                                                            <?php echo $district['district_name']; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="password">Password <span
                                                        style="color: red;">*</span></label>
                                                <input type="password" name="password" class="form-control"
                                                    id="password" placeholder="Password" required>
                                            </div>
                                            <input type="hidden" name="Register" value="Register">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Create</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="csr" role="tabpanel" aria-labelledby="csr-tab">
                            <!-- Existing User Table -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Admin's</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable2" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Email</th>
                                                    <th>District</th>
                                                    <th>Password</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $id = 1;
                                                foreach ($new_users as $user): ?>
                                                    <tr>
                                                        <td><?php echo $id ?></td>
                                                        <td><?php echo $user['username']; ?></td>
                                                        <td><?php echo idTOValue($conn, 'district_name', 'districts', 'id', $user['district']) ?>
                                                        <td><?php echo $user['password']; ?></td>
                                                        <td>
                                                            <form method="post" style="display:inline;">
                                                                <input type="hidden" name="user_id"
                                                                    value="<?php echo $user['id']; ?>">
                                                                <button type="submit" name="delete"
                                                                    class="btn btn-danger btn-sm">Delete</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php
                                                    $id++;
                                                endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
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
            $('#dataTable').DataTable();
            $('#dataTable2').DataTable();
            // JavaScript to hide the alert after 3 seconds
            setTimeout(function() {
                $(".alert-success").fadeOut("slow", function() {
                    $(this).remove();
                });
            }, 2000); // Time in milliseconds (2000 ms = 2 seconds)
        });
    </script>

    <script src="js/custom_scripts/users.js"></script>
</body>

</html>