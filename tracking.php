<?php
// Include database configuration
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'conn/conn.php';
include 'function.php';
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

$from = date('Y-m-d 00:00:00');
$to = date('Y-m-d 23:59:59');
// Use the full date range for the entire day

if (isset($_GET['startDate']) && isset($_GET['endDate'])) {
    $from = $_GET['startDate'] . ' 00:00:00';
    $to = $_GET['endDate'] . ' 23:59:59';
}

// Function to fetch users with date range condition only
function sfetchUser_track($table, $from, $to, $col2, $user)
{
    global $conn;

    $users = [];
    $cdate = date('Y-m-d H:i:s'); // Current date and time

    // Start building the SQL query
    $sql = "SELECT * FROM $table WHERE district = '$user' AND `role`='user'";

    // Add conditions to the SQL query based on the provided parameters
    if (!empty($from)) {
        $sql .= " AND $col2 >= '$from'";
    }
    if (!empty($to)) {
        $sql .= " AND $col2 <= '$to'";
    } else {
        $sql .= " AND $col2 <= '$cdate'";
    }

    // Execute the SQL query
    $result = mysqli_query($conn, $sql);

    // Check if there are rows in the result set
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['formatted_timestamp'] = format_timestamp($row['timestamp']);
            $users[] = $row;
        }
    }

    return $users;
}
if (isset($_COOKIE['role']) && $_COOKIE['role'] === 'admin') {
    $district = $_COOKIE['district'];
    $csr_cases = fetchMyuserData($district, 'csr', 'investigator', $from, $to, 'timestamp');
    $fir_cases = fetchMyuserData($district, 'fir', 'investigator', $from, $to, 'timestamp');

    // for updateing record csr and fir
    $ucsr_cases = fetchMyuserData($district, 'csr', 'investigator', $from, $to, 'updated_at');
    $ufir_cases = fetchMyuserData($district, 'fir', 'investigator', $from, $to, 'updated_at');
    $users = fetchUser_track($district, $from, $to, 'timestamp');
    $u_users = fetchUser_track($district, $from, $to, 'updated_at');
    $sessions = sfetchUser_track('session', $from, $to, 'timestamp', $district);
    $u_sessions = sfetchUser_track('session', $from, $to, 'updated_at', $district);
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
                    <h1 class="h3 mb-2 text-gray-800 mb-3">Track User Actions</h1>
                    <?php
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-success" role="alert">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
}
?>
                    <!-- Table -->
                    <div class="card-body">

                        <form action="" method="GET">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="startDate">Start Date:</label>
                                        <input type="date" class="form-control" id="startDate" name="startDate">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="endDate">End Date:</label>
                                        <input type="date" class="form-control" id="endDate" name="endDate">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button type="submit" name="submit" id="submit"
                                            class="btn btn-dark">Filter</button>
                                        <a href="tracking.php" class="btn btn-danger">Reset</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Date/Time</th>
                                        <th>User Name</th>
                                        <th>Action</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
$id = 1;

// this is show CSR sections
foreach ($csr_cases as $csr):
    $investigator = $csr['investigator'];
    $sql = "SELECT * From users WHERE id = '$investigator';";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>
	                                    <tr class="w-5" data-toggle="tooltip" data-placement="top"
	                                        title="User Name: <?php echo $row['full_name']; ?> | Email: <?php echo $row['email']; ?> ">

	                                        <td><?php echo $id; ?></td>
	                                        <td><?php echo $csr['formatted_timestamp']; ?></td>


	                                        <td><?php echo $row['full_name']; ?></td>
	                                        <td>Creating New Record</td>
	                                        <td>Creating New CSR Record: <?php echo $csr['csr_no']; ?></td>
	                                    </tr>
	                                    <?php
    $id++;
endforeach;

// this is showing Fir section
foreach ($fir_cases as $fir):
    $investigator = $fir['investigator'];
    $sql = "SELECT * From users WHERE id = '$investigator';";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>
	                                    <tr class="w-5" data-toggle="tooltip" data-placement="top"
	                                        title="User Name: <?php echo $row['full_name']; ?> | Email: <?php echo $row['email']; ?> ">

	                                        <td><?php echo $id; ?></td>
	                                        <td><?php echo $fir['formatted_timestamp']; ?></td>


	                                        <td><?php echo $row['full_name']; ?></td>
	                                        <td>Creating New Record</td>
	                                        <td>Creating New FIR Record: <?php echo $fir['fir_no']; ?></td>
	                                    </tr>
	                                    <?php
    $id++;
endforeach;
// this is for Show New User
foreach ($users as $user):

?>
                                    <tr class="w-5" data-toggle="tooltip" data-placement="top"
                                        title="User Name: <?php echo $user['full_name']; ?> | Email: <?php echo $user['email']; ?> ">

                                        <td><?php echo $id; ?></td>
                                        <td><?php echo $user['formatted_timestamp']; ?></td>


                                        <td><?php echo $user['full_name']; ?></td>
                                        <td>New User</td>
                                        <td>New User : <?php echo $user['full_name']; ?> ||
                                            <?php echo $user['email']; ?> </td>
                                    </tr>
                                    <?php
$id++;
endforeach;

foreach ($ufir_cases as $fir):
    $investigator = $fir['investigator'];
    $sql = "SELECT * From users WHERE id = '$investigator';";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>
	                                    <tr class="w-5" data-toggle="tooltip" data-placement="top"
	                                        title="User Name: <?php echo $row['full_name']; ?> | Email: <?php echo $row['email']; ?> ">

	                                        <td><?php echo $id; ?></td>
	                                        <td><?php echo $fir['formatted_timestamp']; ?></td>


	                                        <td><?php echo $row['full_name']; ?></td>
	                                        <td>Updated Record</td>
	                                        <td>Updated FIR: <?php echo $fir['fir_no']; ?></td>
	                                    </tr>
	                                    <?php
    $id++;
endforeach;

foreach ($ucsr_cases as $csr):
    $investigator = $csr['investigator'];
    $sql = "SELECT * From users WHERE id = '$investigator';";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>
	                                    <tr class="w-5" data-toggle="tooltip" data-placement="top"
	                                        title="User Name: <?php echo $row['full_name']; ?> | Email: <?php echo $row['email']; ?> ">

	                                        <td><?php echo $id; ?></td>
	                                        <td><?php echo $csr['formatted_timestamp']; ?></td>


	                                        <td><?php echo $row['full_name']; ?></td>
	                                        <td>Updated Record</td>
	                                        <td>Updated CSR : <?php echo $csr['csr_no']; ?></td>
	                                    </tr>
	                                    <?php
    $id++;
endforeach;

foreach ($u_users as $user):

?>
                                    <tr class="w-5" data-toggle="tooltip" data-placement="top"
                                        title="User Name: <?php echo $user['full_name']; ?> | Email: <?php echo $user['email']; ?> ">

                                        <td><?php echo $id; ?></td>
                                        <td><?php echo $user['formatted_timestamp']; ?></td>


                                        <td><?php echo $user['full_name']; ?></td>
                                        <td>Profile Updated</td>
                                        <td>Profile Updating : <?php echo $user['full_name']; ?> ||
                                            <?php echo $user['email']; ?> </td>
                                    </tr>
                                    <?php
$id++;
endforeach;

// this is show CSR sections
foreach ($sessions as $csr):
    $district = $_COOKIE['district'];
    $investigator = $csr['userId'];
    $sql = "SELECT * From users WHERE id = '$investigator' AND `district`='$district'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>
	                                    <tr class="w-5" data-toggle="tooltip" data-placement="top"
	                                        title="User Name: <?php echo $row['full_name']; ?> | Email: <?php echo $row['email']; ?> ">

	                                        <td><?php echo $id; ?></td>
	                                        <td><?php echo $csr['formatted_timestamp']; ?></td>


	                                        <td><?php echo $row['full_name']; ?></td>
	                                        <td>Login</td>
	                                        <td>User Login : <?php echo $row['full_name']; ?> ||
	                                            IPV4 Address : <?php echo $csr['ipv4']; ?> ||
	                                            IPV6 Address : <?php echo $csr['ipv6']; ?></td>
	                                    </tr>
	                                    <?php
    $id++;
endforeach;

foreach ($u_sessions as $csr):
    $district = $_COOKIE['district'];
    $investigator = $csr['userId'];
    $sql = "SELECT * From users WHERE id = '$investigator' AND `district`='$district'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>
	                                    <tr class="w-5" data-toggle="tooltip" data-placement="top"
	                                        title="User Name: <?php echo $row['full_name']; ?> | Email: <?php echo $row['email']; ?> ">

	                                        <td><?php echo $id; ?></td>
	                                        <td><?php echo $csr['formatted_timestamp']; ?></td>


	                                        <td><?php echo $row['full_name']; ?></td>
	                                        <td>Logout</td>
	                                        <td>User Logout : <?php echo $row['full_name']; ?>||
	                                            IPV4 Address : <?php echo $csr['ipv4']; ?> ||
	                                            IPV6 Address : <?php echo $csr['ipv6']; ?> </td>
	                                    </tr>
	                                    <?php
    $id++;
endforeach;

?>
                                </tbody>
                            </table>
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
        // JavaScript to hide the alert after 2 seconds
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