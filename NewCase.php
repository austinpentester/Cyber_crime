<?php

include 'conn/conn.php';
include_once 'function.php';
include_once './helperFunction/SessionHelper.php';

userAccess();

session_start();

$current_user = isset($_COOKIE['user']) ? $_COOKIE['user'] : null;
$current_district = isset($_COOKIE['district']) ? $_COOKIE['district'] : null;
$subCategorys = selectAll('sub_category');
$complint_types = selectAll('complint_type');


?>

<?php include 'include/head.php'; ?>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include 'include/sidebar.php'; ?>
        <!-- End of Sidebar -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <?php include 'include/topbar.php'; ?>
                <!-- End of Topbar -->
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">New Case</h1>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <<<<<<< HEAD:CSR.php
                                <h6 class="m-0 font-weight-bold text-primary mb-3">CSR Details</h6>
                                <?php
                                if (isset($_SESSION['message'])) {
                                    $messageType = $_SESSION['message']['type'];
                                    $messageText = $_SESSION['message']['text'];
                                    echo '<div class="text-center alert alert-' . $messageType . '" role="alert">' . $messageText . '</div>';
                                    unset($_SESSION['message']);
                                }
                                ?>
                                =======
                                <h6 class="m-0 font-weight-bold text-primary mb-3">Case Details</h6>
                                >>>>>>> development:NewCase.php
                        </div>
                        <div class="card-body">
                            <div id="alert-message" class="alert d-none text-center" role="alert">
                            </div>
                            <form id="caseForm">
                                <input type="hidden" name="user_id" value="<?= $current_user ?>">
                                <input type="hidden" name="district" value="<?= $current_district ?>">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="case_type">Case Type <span style="color: red;">*</span></label>
                                        <select class="form-control" id="case_type" name="case_type" required>
                                            <option selected value="fir">FIR</option>
                                            <option value="csr">CSR</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="csr_no">Case NO <span style="color: red;">*</span></label>
                                        <input type="number" class="form-control" id="case_no" name="case_no"
                                            placeholder="Enter CSR No" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="ncrp_no">NCRP NO <span style="color: red;">*</span></label>
                                        <input type="number" class="form-control" id="ncrp_no" name="ncrp_no"
                                            placeholder="Enter NCRP No" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="place_of_Occurance">Place Of Occurrence <span
                                                style="color: red;">*</span></label>
                                        <input type="text" class="form-control" id="place_of_Occurance"
                                            name="place_of_Occurance" placeholder="Enter Place Of Occurrence" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="date_of_Occurance">Date Of Occurrence <span
                                                style="color: red;">*</span></label>
                                        <input type="date" class="form-control" id="date_of_Occurance"
                                            name="date_of_Occurance" placeholder="Enter Date Of Occurrence" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="dir">DIR <span style="color: red;">*</span></label>
                                        <input type="date" class="form-control" id="dir" name="dir"
                                            placeholder="Enter DIR" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="year_of_recod">Year Of Record <span
                                                style="color: red;">*</span></label>
                                        <input type="text" class="form-control" id="year_of_recod" name="year_of_recod"
                                            value="<?php echo date('Y'); ?>" placeholder="Enter Year Of Record"
                                            required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="complint_type">Complaint Type <span
                                                style="color: red;">*</span></label>
                                        <select class="form-control" id="complint_type" name="complint_type" required>
                                            <option selected>Select Complaint Type</option>
                                            <?php
                                            foreach ($complint_types as $complint_type) {
                                            ?>
                                                <option value="<?= $complint_type['id'] ?>">
                                                    <?= $complint_type['name'] ?></option>
                                            <?php
                                            } ?>
                                            </option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="sub_category">Sub Category <span
                                                style="color: red;">*</span></label>
                                        <select class="form-control" id="case_type" name="sub_type" required>
                                            <option selected>Select Sub Category</option>
                                            <?php
                                            foreach ($subCategorys as $sub_type) {
                                            ?>
                                                <option value="<?= $sub_type['id'] ?>">
                                                    <?= $sub_type['sub_Category'] ?></option>
                                            <?php
                                            } ?>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-6" id="moneyloss">
                                        <label for="money_lost">Money Lost <span style="color: red;">*</span></label>
                                        <input type="text" class="form-control" id="money_lost" name="money_lost"
                                            placeholder="Enter Money Lost">
                                    </div>


                                </div>
                                <button id="submit-case" type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End of Main Content -->
            <!-- Footer -->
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
</body>

</html>