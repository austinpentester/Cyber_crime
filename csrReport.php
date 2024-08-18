<?php



include 'conn/conn.php';
include_once 'fun.php';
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
include 'function.php';
$sub_types = fetch_all('sub_category');

session_start();


// Fetch FIR records from the database
$current_user = $_COOKIE['user'];
if(isset($_GET['filter'])){
    // Get filter values from form
    $startDate = isset($_GET['startDate']) ? $_GET['startDate'] : '';
    $endDate = isset($_GET['endDate']) ? $_GET['endDate'] : '';
    $complaintType = isset($_GET['complaintType']) ? $_GET['complaintType'] : '';
    $agefrom = isset($_GET['agefrom']) ? $_GET['agefrom'] : '';
    $ageto = isset($_GET['ageto']) ? $_GET['ageto'] : '';
    $action_taken = isset($_GET['action_taken']) ? $_GET['action_taken'] : '';
    $sub_category = isset($_GET['sub_category']) ? $_GET['sub_category'] : '';
    $gender = isset($_GET['gender']) ? $_GET['gender'] : '';


    // echo $action_taken;
    // die();

    if($_COOKIE['role'] == 'user'){
        $investigator = $_COOKIE['user'];
        $sql = "SELECT * FROM csr WHERE `investigator`='$investigator'";
    }elseif($_COOKIE['role'] == 'admin'){
        $district = $_COOKIE['district'];
        $sql = "SELECT * FROM csr WHERE `district`='$district'";
    }elseif($_COOKIE['role'] == 'super_admin'){
    
        $sql = "SELECT * FROM csr WHERE 1=1";
    }


    if($action_taken){
        $sql .= " AND `action_taken` = '$action_taken'";
    }
    if($sub_category){
        $sql .= " AND `case_type` = '$sub_category'";
    }
    if($complaintType){
        $sql .= " AND `complint_type` = '$complaintType'";
    }
    if($startDate && $endDate){
        $sql .= " AND `DIR` BETWEEN '$startDate' AND '$endDate'";
    }
    if($agefrom && $ageto){
        $sql .= " AND `age` BETWEEN '$agefrom' AND '$ageto'";
    }    
    if($gender){
        $sql .= " AND `gender` = '$gender'";
    }  

    $res = mysqli_query($conn, $sql);

}else{
    if($_COOKIE['role'] == 'user'){
        $investigator = $_COOKIE['user'];
        $sql = "SELECT * FROM csr WHERE `investigator`='$investigator'";
        $res = mysqli_query($conn, $sql);

    }elseif($_COOKIE['role'] == 'admin'){
        $district = $_COOKIE['district'];
        $sql = "SELECT * FROM csr WHERE `district`='$district'";
        $res = mysqli_query($conn, $sql);
    }elseif($_COOKIE['role'] == 'super_admin'){
       
        $sql = "SELECT * FROM csr WHERE 1=1";
        $res = mysqli_query($conn, $sql);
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
                    <h4 class="pb-5">CSR Report</h4>

                    <div class="card mb-5" style="width: 100%;">
                        <div class="card-body">
                            <form id="filter" action="" method="GET">
                                <input type="hidden" value="filter" name="filter">
                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="action_taken">Action Taken</label>
                                            <select class="form-select form-control" id="action_taken"
                                                name="action_taken">
                                                <option
                                                    value="<?php echo isset($_GET['action_taken']) ? $_GET['action_taken'] : ''; ?>">
                                                    <?php echo isset($_GET['action_taken']) ? $_GET['action_taken'] : 'ALL'; ?>
                                                </option>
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


                                        <div class="form-group">
                                            <label for="gender">Gender</label>
                                            <select class="form-select form-control" id="gender" name="gender">
                                                <option
                                                    value="<?php echo isset($_GET['gender']) ? $_GET['gender'] : ''; ?>">
                                                    <?php echo isset($_GET['gender']) ? $_GET['gender'] : 'ALL'; ?>
                                                </option>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                                <option value="Transgender">Transgender</option>

                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="agefrom">Age From</label>
                                            <input type="number" class="form-control" id="agefrom"
                                                value="<?php echo isset($_GET['agefrom']) ? $_GET['agefrom'] : ''; ?>"
                                                name="agefrom">
                                        </div>
                                        <div class="form-group">
                                            <label for="ageto">Age To</label>
                                            <input type="number" class="form-control" id="ageto"
                                                value="<?php echo isset($_GET['ageto']) ? $_GET['ageto'] : ''; ?>"
                                                name="ageto">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="startDate">Start Date:</label>
                                            <input type="date" class="form-control" id="startDate"
                                                value="<?php echo isset($_GET['startDate']) ? $_GET['startDate'] : ''; ?>"
                                                name="startDate">
                                        </div>
                                        <div class="form-group mt-3">
                                            <label for="endDate">End Date:</label>
                                            <input type="date" class="form-control" id="endDate"
                                                value="<?php echo isset($_GET['endDate']) ? $_GET['endDate'] : ''; ?>"
                                                name="endDate">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="complaintType">Complaint Type:</label>
                                            <select class="form-select form-control" id="complaintType"
                                                name="complaintType">
                                                <option
                                                    value="<?php echo isset($_GET['complaintType']) ? $_GET['complaintType'] : ''; ?>">
                                                    <?php echo isset($_GET['complaintType']) ? $_GET['complaintType'] : 'ALL'; ?>
                                                </option>
                                                <option value="Non Financial">Non Financial</option>
                                                <option value="Financial">Financial</option>
                                                <option value="Social Media">Social Media</option>
                                            </select>
                                        </div>
                                        <div class="form-group mb-5">
                                            <label for="sub_category">Sub Category</label>
                                            <select class="form-control" id="sub_category" name="sub_category">
                                                <option
                                                    value="<?php echo isset($_GET['sub_category']) ? $_GET['sub_category'] : ''; ?>">
                                                    <?php echo isset($_GET['sub_category']) ? $_GET['sub_category'] : 'ALL'; ?>
                                                </option>
                                                <?php foreach ($sub_types as $sub_type) { ?>
                                                <option value="<?= $sub_type['sub_Category'] ?>">
                                                    <?= $sub_type['sub_Category'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <button type="submit" name="submit" id="submit"
                                                class="btn btn-dark">Filter</button>
                                            <a href="csrReport.php" class="btn btn-danger">Reset</a>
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
                                <th>NCRP NO</th>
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
        // Check if any records were returned
        if (mysqli_num_rows($res) > 0) {
            // Output data of each row
            $id = 1;
            while ($row = mysqli_fetch_assoc($res)) {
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
                $id++;
            }
        } else {
            echo "<tr><td colspan='9'>No records found</td></tr>";
        }
        ?>
                        </tbody>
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

        // this is for data table code 
        $('#dataTable1').DataTable({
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
</body>

</html>