<?php
// Include database configuration
// Check if the user is logged in

include 'conn/conn.php';
include 'fun.php';

// Verifying session
if (isset($_COOKIE['role']) && in_array($_COOKIE['role'], ['admin'])) {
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

// if(isset($_COOKIE['']))

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['approve'])) {
        $userId = $_POST['user_id'];
        $query = "UPDATE `users` SET `status` = 1 WHERE `id` = $userId";
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = 'User approved successfully.';
        } else {
            $_SESSION['message'] = 'Failed to approve user.';
        }
    }

    if (isset($_POST['delete'])) {
        $userId = $_POST['user_id'];
        $query = "DELETE FROM `users` WHERE `id` = $userId";
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = 'User deleted successfully.';
        } else {
            $_SESSION['message'] = 'Failed to delete user.';
        }
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_COOKIE['district'])) {
    $district = $_COOKIE['district'];
}

// Fetch users data from the database
$query = "SELECT * FROM `users` WHERE `district`='$district'";

$result = mysqli_query($conn, $query);

$new_users = [];
$users = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['status'] == 0) {
            $new_users[] = $row;
        } else {
            $users[] = $row;
        }
    }
} else {
    // Handle query failure
    $_SESSION['message'] = 'Failed to fetch user data.';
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
                    <h1 class="h3 mb-2 text-gray-800 mb-3">Users</h1>
                    <?php
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-success text-center" role="alert">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
}
?>
                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="fir-tab" data-toggle="tab" href="#fir" role="tab"
                                aria-controls="fir" aria-selected="true">New User</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="csr-tab" data-toggle="tab" href="#csr" role="tab"
                                aria-controls="csr" aria-selected="false">User</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="fir" role="tabpanel" aria-labelledby="fir-tab">
                            <!-- New User Table -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">New User</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Full Name</th>
                                                    <th>Email</th>
                                                    <th>District</th>
                                                    <th>Phone Number</th>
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
                                                    <td><?php echo $user['full_name']; ?></td>
                                                    <td><?php echo $user['email']; ?></td>
                                                    <td><?php echo $user['district']; ?></td>

                                                    <td><?php echo $user['phone_number']; ?></td>
                                                    <td><?php echo $user['password']; ?></td>
                                                    <td>
                                                        <form method="post" style="display:inline;">
                                                            <input type="hidden" name="user_id"
                                                                value="<?php echo $user['id']; ?>">
                                                            <button type="submit" name="approve"
                                                                class="btn btn-success btn-sm">Approve</button>
                                                        </form>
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
endforeach;?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="csr" role="tabpanel" aria-labelledby="csr-tab">
                            <!-- Existing User Table -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">User</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable2" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Full Name</th>
                                                    <th>Email</th>
                                                    <th>District</th>
                                                    <th>Phone Number</th>
                                                    <th>Password</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
$id = 1;
foreach ($users as $user): ?>
                                                <tr>
                                                    <td><?php echo $id ?></td>

                                                    <td><?php echo $user['full_name']; ?></td>
                                                    <td><?php echo $user['email']; ?></td>
                                                    <td><?php echo $user['district']; ?></td>

                                                    <td><?php echo $user['phone_number']; ?></td>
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
endforeach;?>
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
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
</body>

</html>