<?php
include 'conn/conn.php';
include 'function.php';
session_start();

$rows = [];  // Initialize as an empty array

if (isset($_POST['submit'])) {
    $current_user = $_COOKIE['user_id'];
    $startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
    $endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';
    $complaintType = isset($_POST['complaintType']) ? $_POST['complaintType'] : '';
    $casetype = isset($_POST['casetype']) ? $_POST['casetype'] : 'All';
    $action_taken = isset($_POST['action_taken']) ? $_POST['action_taken'] : '';
    $agefrom = isset($_POST['agefrom']) ? $_POST['agefrom'] : '';
    $ageto = isset($_POST['ageto']) ? $_POST['ageto'] : '';
    $sub_category = isset($_POST['sub_category']) ? $_POST['sub_category'] : '';
    $permission = $current_user;
    $attr = 'investigator';

    // Build SQL query with filters
    $sql = "";

    if ($casetype != 'All') {
        $sql = "SELECT * FROM $casetype WHERE `$attr` = '$permission'";
    } else {
        $sql = "SELECT * FROM csr WHERE `$attr` = '$permission' UNION SELECT * FROM fir WHERE `$attr` = '$permission'";
    }

    if ($startDate) {
        $sql .= " AND `DIR` >= '$startDate'";
    }

    if ($endDate) {
        $sql .= " AND `DIR` <= '$endDate'";
    }

    if ($complaintType) {
        $sql .= " AND `complint_type` = '$complaintType'";
    }

    if ($action_taken) {
        $sql .= " AND `action_taken` = '$action_taken'";
    }

    if ($agefrom) {
        $sql .= " AND `age` >= '$agefrom'";
    }

    if ($ageto) {
        $sql .= " AND `age` <= '$ageto'";
    }

    if ($sub_category) {
        $sql .= " AND `case_type` = '$sub_category'";
    }

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
} else {
    $sql = "SELECT * FROM csr WHERE `investigator` = '$current_user' UNION SELECT * FROM fir WHERE `investigator` = '$current_user'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
}

?>

<?php include 'include/head.php'; ?>

<body id="page-top">
    <div id="wrapper">
        <?php include 'include/sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'include/topbar.php'; ?>
                <div class="container-fluid">
                    <h4 class="pb-5">Report</h4>

                    <div class="card mb-5" style="width: 100%;">
                        <div class="card-body">
                            <form action="" method="POST">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="casetype">Case Type</label>
                                            <select class="form-select form-control" id="casetype" name="casetype">
                                                <option selected value="All">All</option>
                                                <option value="csr">CSR</option>
                                                <option value="fir">FIR</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="action_taken">Action Taken</label>
                                            <select class="form-select form-control" id="action_taken" name="action_taken">
                                                <option selected value="">All</option>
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
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="agefrom">Age From</label>
                                            <input type="number" class="form-control" id="agefrom" name="agefrom">
                                        </div>

                                        <div class="form-group">
                                            <label for="ageto">Age To</label>
                                            <input type="number" class="form-control" id="ageto" name="ageto">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="startDate">Start Date:</label>
                                            <input type="date" class="form-control" id="startDate" name="startDate">
                                        </div>
                                        <div class="form-group mt-3">
                                            <label for="endDate">End Date:</label>
                                            <input type="date" class="form-control" id="endDate" name="endDate">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="complaintType">Complaint Type:</label>
                                            <select class="form-select form-control" id="complaintType" name="complaintType">
                                                <option value="">All</option>
                                                <option value="Non Financial">Non Financial</option>
                                                <option value="Financial">Financial</option>
                                                <option value="Social Media">Social Media</option>
                                            </select>
                                        </div>

                                        <div class="form-group mb-5">
                                            <label for="sub_category">Sub Category</label>
                                            <select class="form-control" id="sub_category" name="sub_category">
                                                <option selected>Select Sub Category</option>
                                                <?php foreach ($sub_types as $sub_type) { ?>
                                                    <option value="<?= $sub_type['sub_Category'] ?>"><?= $sub_type['sub_Category'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <button type="submit" name="submit" id="submit" class="btn btn-dark">Filter</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>NNCRP NO</th>
                                <th>CSR No</th>
                                <th>Money Lost</th>
                                <th>Complaint Type</th>
                                <th>Date Of Occurrence</th>
                                <th>DIR</th>
                                <th>Gist Of Case</th>
                                <th>Action Taken</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $id = 1;
                            $money_loss = 0;
                            foreach ($rows as $row) {
                                echo "<tr>";
                                echo "<td>" . $id . "</td>";
                                echo "<td>" . $row["ncrp_no"] . "</td>";
                                echo "<td>" . $row["csr_no"] . "</td>";
                                echo "<td>" . $row["money_lost"] . "</td>";
                                echo "<td>" . $row["complint_type"] . "</td>";
                                echo "<td>" . $row["date_of_Occurance"] . "</td>";
                                echo "<td>" . $row["DIR"] . "</td>";
                                echo "<td>" . $row["gist_of_case"] . "</td>";
                                echo "<td>" . $row["action_taken"] . "</td>";
                                echo "</tr>";
                                $money_loss += $row["money_lost"];
                                $id++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th></th>
                                <th>Total Money Loss = </th>
                                <th><?= $money_loss ?></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <?php include 'include/footer.php'; ?>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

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
            $('#dataTable1').DataTable({
                dom: 'Bfrtip',
                lengthChange: true,
                lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
            });

            // Initially disable fields if case_type is 'All'
            if ($('#casetype').val() == 'All') {
                disableFields(true);
            }

            $('#casetype').change(function() {
                if ($(this).val() == 'All') {
                    disableFields(true);
                } else {
                    disableFields(false);
                }
            });

            function disableFields(disable) {
                $('#action_taken').prop('disabled', disable);
                $('#agefrom').prop('disabled', disable);
                $('#ageto').prop('disabled', disable);
                $('#startDate').prop('disabled', disable);
                $('#endDate').prop('disabled', disable);
                $('#complaintType').prop('disabled', disable);
                $('#sub_category').prop('disabled', disable);
                $('#submit').prop('disabled', disable);
            }
        });
    </script>
</body>
</html>
