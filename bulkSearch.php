<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'vendor/autoload.php'; // Ensure PhpSpreadsheet is autoloaded via Composer

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

include 'conn/conn.php';

include_once 'fun.php';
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // code for get value
    $database = $_POST['table'];
    $phoneNumberColumnIndex = $_POST['index'] - 1;
    $uploadFile = $_FILES['excel_file']['tmp_name'];

    if ($database == 'numbers') {
        $tableName = "numbers";
        $field = "number";
    } elseif ($database == 'sms') {
        $tableName = "sms";
        $field = "sms";
    } elseif ($database == 'upi') {
        $tableName = "upi";
        $field = "upi";
    } elseif ($database == 'email') {
        $tableName = "email";
        $field = "email";
    } elseif ($database == 'domin') {
        $tableName = "domin";
        $field = "domin";
    } elseif ($database == 'acc_numbers') {
        $tableName = "acc_numbers";
        $field = "Account_number";
    } elseif ($database == 'social_media') {
        $tableName = "social_media";
        $field = "social_media";
    }

    // Load the Excel file
    $reader = new Xlsx();
    $spreadsheet = $reader->load($uploadFile);
    $worksheet = $spreadsheet->getActiveSheet();

    $matches = [];

    // Loop through each row in the Excel sheet
    foreach ($worksheet->getRowIterator() as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        $currentRow = [];
        foreach ($cellIterator as $cell) {
            $currentRow[] = $cell->getValue();
        }

        // Get the phone number from the specified column
        if (isset($currentRow[$phoneNumberColumnIndex])) {
            $phoneNumber = $currentRow[$phoneNumberColumnIndex];

            // Prepare an SQL statement
            $sql = "SELECT * FROM $tableName WHERE `$field` = '$phoneNumber'";
            $result = $conn->query($sql);

            // Fetch and store the row if found
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $matches[] = $row;
                }
            }
        }
    }

    // Close connection
    $conn->close();

}

if (isset($matches)) {

    foreach ($matches as $match) {
        if (isset($match['number'])) {
            $value = $match['number'];
        } elseif (isset($match['sms'])) {
            $value = $match['sms'];
        } elseif (isset($match['upi'])) {
            $value = $match['upi'];
        } elseif (isset($match['social_media'])) {
            $value = $match['social_media'];
        } elseif (isset($match['email'])) {
            $value = $match['email'];
        } elseif (isset($match['domin'])) {
            $value = $match['domin'];
        } elseif (isset($match['Account_number'])) {
            $value = $match['Account_number'];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">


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
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Bulk Data Search</h1>
                    </div>
                    <div class="card" style="width: 100%">
                        <div class="card-body pb-5">
                            <h5 class="card-title">Bulk Data Search</h5>
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-4 mt-4">

                                        <select class="form-select form-control" aria-label="Default select example"
                                            name="table" required>
                                            <option selected>Select Database </option>
                                            <option value="numbers">Number</option>
                                            <option value="acc_numbers">Account Number</option>
                                            <option value="sms">SMS</option>
                                            <option value="upi">UPI</option>
                                            <option value="email">Email</option>
                                            <option value="domin">Domain</option>
                                            <option value="social_media">Social Media</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="formFile" class="form-label">Upload File <span
                                                style="color: red;">*</span></label>
                                        <input class="form-control" type="file" id="formFile" name="excel_file"
                                            required>
                                        <small>Ensure file is an .xlsx file</small>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="exampleFormControlInput1" class="form-label">Index Value <span
                                                style="color: red;">*</span></label>
                                        <input type="number" class="form-control" id="exampleFormControlInput1"
                                            name="index" placeholder="Enter Index Value" required>
                                        <small>Your Excel sheet column index numbers start from 1.</small>
                                    </div>
                                    <div class="col-md-12 d-flex justify-content-center mt-3">
                                        <button type="submit" class="btn btn-success">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                                <path
                                                    d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                                            </svg>
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card mt-5" style="width: 100%">
                        <div class="card-body pb-5">
                            <h5 class="card-title">Matching Data</h5>
                            <table class="table mt-5" id="dataTable">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Case</th>
                                        <th scope="col">Matching Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (isset($matches)) {
    $index = 1;
    foreach ($matches as $match) {?>
                                    <tr>
                                        <th scope="row"><?php echo $index++; ?></th>
                                        <td><a
                                                href="view.php?id=<?php echo $match['case_no']; ?>&case=<?php echo $match['case']; ?>">
                                                <?php echo $match['case'] . ' ' . $match['FOC_no']; ?>
                                            </a></td>
                                        <td><?php echo $value; ?></td>
                                    </tr>
                                    <?php }
}?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
            <!-- Footer -->
            <?php include 'include/footer.php';?>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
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
    </script>
    <!-- End of Page Wrapper -->
</body>

</html>