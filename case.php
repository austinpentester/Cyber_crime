<?php
include 'conn/conn.php';
include 'function.php';
include 'fun.php';

/// verfing session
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

session_start();

if (isset($_GET['deleteFIR']) && $_COOKIE['role'] == 'user') {
    $id = $_GET['deleteFIR'];
    $sql = "DELETE FROM fir WHERE id='$id'";
    delete_crimeData('acc_numbers', 'FIR', $id);
    delete_crimeData('sms', 'FIR', $id);
    delete_crimeData('upi', 'FIR', $id);
    delete_crimeData('social_media', 'FIR', $id);
    delete_crimeData('numbers', 'FIR', $id);
    delete_crimeData('email', 'FIR', $id);
    delete_crimeData('domin', 'FIR', $id);
    delete_crimeData('imei', 'FIR', $id);
    if ($conn->query($sql) === true) {
        $_SESSION['message'] = 'FIR Deleted Successfully';
    } else {
        $_SESSION['message'] = 'Error deleting FIR: ' . $conn->error;
    }
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
} elseif (isset($_GET['deleteFIR'])) {
    $_SESSION['message'] = 'The user only has permission to delete a case';
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

if (isset($_GET['deleteCSR']) && $_COOKIE['role'] == 'user') {
    $id = $_GET['deleteCSR'];
    $sql = "DELETE FROM csr WHERE id='$id'";
    delete_crimeData('acc_numbers', 'CSR', $id);
    delete_crimeData('sms', 'CSR', $id);
    delete_crimeData('upi', 'CSR', $id);
    delete_crimeData('social_media', 'CSR', $id);
    delete_crimeData('numbers', 'CSR', $id);
    delete_crimeData('email', 'CSR', $id);
    delete_crimeData('domin', 'CSR', $id);
    delete_crimeData('imei', 'CSR', $id);
    if ($conn->query($sql) === true) {
        $_SESSION['message'] = 'CSR Deleted Successfully';
    } else {
        $_SESSION['message'] = 'Error deleting CSR: ' . $conn->error;
    }
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
} elseif (isset($_GET['deleteCSR'])) {
    $_SESSION['message'] = 'The user only has permission to delete a case';
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

?>
<?php include 'include/head.php';?>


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
                    <h1 class="h3 mb-2 text-gray-800 mb-3">Your Case</h1>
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
                                aria-controls="fir" aria-selected="true">FIR</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="csr-tab" data-toggle="tab" href="#csr" role="tab"
                                aria-controls="csr" aria-selected="false">CSR</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="fir" role="tabpanel" aria-labelledby="fir-tab">
                            <!-- FIR Table -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">FIR Cases</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>FIR NO</th>
                                                    <th>Date Of Occurrence</th>
                                                    <th>Date Of Report</th>
                                                    <th>Complaint Type</th>
                                                    <th>Sub Type</th>
                                                    <th>Money lost</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
$current_user = $_COOKIE['user'];

if ($_COOKIE['role'] === 'user') {
    $sql = "SELECT * FROM fir WHERE `investigator`='$current_user'";
} else if ($_COOKIE['role'] === 'admin') {
    $district = $_COOKIE['district'];
    $sql = "SELECT * FROM fir WHERE `district`='$district'";
} else if ($_COOKIE['role'] === 'super_admin') {
    $district = $_COOKIE['district'];
    $sql = "SELECT * FROM fir";
}
// Fetch FIR records from the database

$result = $conn->query($sql);

// Check if any records were returned
if ($result->num_rows > 0) {
    // Output data of each row
    $id = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $id . "</td>";
        echo "<td>" . $row["fir_no"] . "</td>";
        echo "<td>" . $row["date_of_Occurance"] . "</td>";
        echo "<td>" . $row["DIR"] . "</td>";
        echo "<td>" . $row["complint_type"] . "</td>";
        echo "<td>" . $row["case_type"] . "</td>";
        echo "<td>" . $row["money_lost"] . "</td>";

        echo '<td><a href="view_case.php?id=' . $row["id"] . '&case=FIR&FOC_no=' . $row["fir_no"] . '" class="btn btn-success btn-sm">
                                                        <i class="fas fa-folder-open"></i> View
                                                        </a>

                                                        <a href="case.php?deleteFIR=' . $row['id'] . '" class="btn btn-danger btn-sm">
                                                                    <i class="fas fa-trash"></i> Delete
                                                                </a>
                                                        </td>';
        echo "</tr>";
        $id++;
    }
} else {
    echo "<tr><td colspan='6'>No records found</td></tr>";
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="csr" role="tabpanel" aria-labelledby="csr-tab">
                            <!-- CSR Table -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">CSR Cases</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable2" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th>CSR NO</th>
                                                    <th>Date Of Occurrence</th>
                                                    <th>Date Of Report</th>
                                                    <th>Complaint Type</th>
                                                    <th>Sub Type</th>
                                                    <th>Money lost</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
include 'conn/conn.php';
// Fetch FIR records from the database
$current_user = $_COOKIE['user'];

if ($_COOKIE['role'] === 'user') {
    $sql = "SELECT * FROM csr WHERE `investigator`='$current_user'";
} else if ($_COOKIE['role'] === 'admin') {
    $district = $_COOKIE['district'];
    $sql = "SELECT * FROM csr WHERE `district`='$district'";
} else if ($_COOKIE['role'] === 'super_admin') {
    $district = $_COOKIE['district'];
    $sql = "SELECT * FROM csr";
}
$result = $conn->query($sql);

// Check if any records were returned
if ($result->num_rows > 0) {
    // Output data of each row
    $id = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $id . "</td>";
        echo "<td>" . $row["csr_no"] . "</td>";
        echo "<td>" . $row["date_of_Occurance"] . "</td>";
        echo "<td>" . $row["DIR"] . "</td>";
        echo "<td>" . $row["complint_type"] . "</td>";
        echo "<td>" . $row["case_type"] . "</td>";
        echo "<td>" . $row["money_lost"] . "</td>";

        echo '<td><a href="view_case.php?id=' . $row["id"] . '&case=CSR&FOC_no=' . $row["csr_no"] . '" class="btn btn-success btn-sm">
                                                        <i class="fas fa-folder-open"></i> Open
                                                        </a>

                                                        <a href="case.php?deleteCSR=' . $row['id'] . '" class="btn btn-danger btn-sm">
                                                                    <i class="fas fa-trash"></i> Delete
                                                                </a>
                                                        </td>';
        echo "</tr>";
        $id++;
    }
} else {
    echo "<tr><td colspan='6'>No records found</td></tr>";
}
?>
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
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <!-- Buttons extension -->
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>


    <script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });

    });
    $(document).ready(function() {
        $('#dataTable2').DataTable({
            dom: 'Bfrtip',
            lengthChange: true,
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
        });
    });
    // JavaScript to hide the alert after 3 seconds
    $(document).ready(function() {
        setTimeout(function() {
            $(".alert-success").fadeOut("slow", function() {
                $(this).remove();
            });
        }, 2000); // Time in milliseconds (3000 ms = 3 seconds)
    });
    </script>