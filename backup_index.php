<?php

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


if (isset($_COOKIE)) {
    if (!isset($_COOKIE['user']) && !isset($_COOKIE['admin']) && !isset($_COOKIE['super_admin'])) {
        header('Location: login.php');
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}


include 'function.php';
include 'conn/conn.php';
session_start();


// SQL query to get gender counts
$sql_gender = "
SELECT 
    gender, 
    COUNT(*) AS gender_count
FROM (
    SELECT gender FROM csr
    UNION ALL
    SELECT gender FROM fir
) AS combined_genders
GROUP BY gender;
";

$result_gender = $conn->query($sql_gender);

if (!$result_gender) {
    die("Query failed: " . $conn->error);
}

// Total count to calculate percentages for genders
$total_gender_count = 0;
$genders = [];
if ($result_gender->num_rows > 0) {
    while ($row = $result_gender->fetch_assoc()) {
        $genders[] = $row;
        $total_gender_count += $row['gender_count'];
    }
}

// SQL query to get complaint type counts
$sql_complaint_type = "
SELECT 
    complint_type, 
    COUNT(*) AS complaint_count
FROM (
    SELECT complint_type FROM csr
    UNION ALL
    SELECT complint_type FROM fir
) AS combined_complaints
GROUP BY complint_type;
";

$result_complaint_type = $conn->query($sql_complaint_type);

if (!$result_complaint_type) {
    die("Query failed: " . $conn->error);
}

// Total count to calculate percentages for complaint types
$total_complaint_count = 0;
$complaint_types = [];
if ($result_complaint_type->num_rows > 0) {
    while ($row = $result_complaint_type->fetch_assoc()) {
        $complaint_types[] = $row;
        $total_complaint_count += $row['complaint_count'];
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
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Total FIR Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total FIR </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php 
                                            $sql = "SELECT COUNT(*) AS total_rows FROM fir;";
                                            
                                            $result_fir = $conn->query($sql);
                                            if ($result_fir->num_rows > 0) {
                                                $row_fir = $result_fir->fetch_assoc();
                                                echo $row_fir['total_rows'];
                                            } else {
                                                echo "Error: " . $conn->error;
                                            }
                                            ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total CSR Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                               Total CSR</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php 
                                            $sql = "SELECT COUNT(*) AS total_rows FROM csr;";
                                            
                                            $result_csr = $conn->query($sql);
                                            if ($result_csr->num_rows > 0) {
                                                $row_csr = $result_csr->fetch_assoc();
                                                echo $row_csr['total_rows'];
                                            } else {
                                                echo "Error: " . $conn->error;
                                            }
                                            ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- Content Row -->
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <?php
                            // SQL query to get age group counts
                            $sql = "
                            SELECT 
                                CASE
                                    WHEN age BETWEEN 15 AND 17 THEN '15-17'
                                    WHEN age BETWEEN 18 AND 22 THEN '18-22'
                                    WHEN age BETWEEN 23 AND 30 THEN '23-30'
                                    WHEN age BETWEEN 31 AND 40 THEN '31-40'
                                    WHEN age BETWEEN 41 AND 70 THEN '41-70'
                                    ELSE '71+'
                                END AS age_group,
                                COUNT(*) AS party_count
                            FROM (
                                SELECT age FROM csr
                                UNION ALL
                                SELECT age FROM fir
                            ) AS combined_ages
                            GROUP BY age_group
                            ORDER BY 
                                CASE
                                    WHEN age_group = '15-17' THEN 1
                                    WHEN age_group = '18-22' THEN 2
                                    WHEN age_group = '23-30' THEN 3
                                    WHEN age_group = '31-40' THEN 4
                                    WHEN age_group = '41-70' THEN 5
                                    ELSE 6
                                END;
                            ";

                            $result = $conn->query($sql);

                            // Total count to calculate percentages
                            $total_count = 0;
                            $age_groups = [];
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $age_groups[] = $row;
                                    $total_count += $row['party_count'];
                                }
                            }

                            // SQL query to get gender counts
                            $sql_gender = "
                            SELECT 
                                gender, 
                                COUNT(*) AS gender_count
                            FROM (
                                SELECT gender FROM csr
                                UNION ALL
                                SELECT gender FROM fir
                            ) AS combined_genders
                            GROUP BY gender;
                            ";

                            $result_gender = $conn->query($sql_gender);

                            // Total count to calculate percentages for genders
                            $total_gender_count = 0;
                            $genders = [];
                            if ($result_gender->num_rows > 0) {
                                while ($row = $result_gender->fetch_assoc()) {
                                    $genders[] = $row;
                                    $total_gender_count += $row['gender_count'];
                                }
                            }

                            $conn->close();
                            ?>

                            <!-- Age Group Card Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Age Groups</h6>
                                </div>
                                <div class="card-body">
                                    <?php foreach ($age_groups as $age_group): ?>
                                        <h4 class="small font-weight-bold">
                                            <?php echo $age_group['age_group']; ?>
                                            <span class="float-right">
                                                <?php echo number_format(($age_group['party_count'] / $total_count) * 100, 2); ?>%
                                            </span>
                                        </h4>
                                        <div class="progress mb-4">
                                            <div class="progress-bar" role="progressbar" style="width: <?php echo ($age_group['party_count'] / $total_count) * 100; ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                            <!-- Gender Distribution Card Example -->
                  <div class="col-md-6">
                  <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Gender Distribution</h6>
                                </div>
                                <div class="card-body">
                                    <?php foreach ($genders as $gender): ?>
                                        <h4 class="small font-weight-bold">
                                            <?php echo $gender['gender']; ?>
                                            <span class="float-right">
                                                <?php echo number_format(($gender['gender_count'] / $total_gender_count) * 100, 2); ?>%
                                            </span>
                                        </h4>
                                        <div class="progress mb-4">
                                            <div class="progress-bar" role="progressbar" style="width: <?php echo ($gender['gender_count'] / $total_gender_count) * 100; ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                  </div>
      
                            <!-- Complaint Type Card Example -->
                            <div class="card shadow mb-4 col-md-6">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Complaint Types</h6>
                                </div>
                                <div class="card-body">
                                    <?php foreach ($complaint_types as $complaint_type): ?>
                                        <h4 class="small font-weight-bold">
                                            <?php echo $complaint_type['complint_type']; ?>
                                            <span class="float-right">
                                                <?php echo number_format(($complaint_type['complaint_count'] / $total_complaint_count) * 100, 2); ?>%
                                            </span>
                                        </h4>
                                        <div class="progress mb-4">
                                            <div class="progress-bar" role="progressbar" style="width: <?php echo ($complaint_type['complaint_count'] / $total_complaint_count) * 100; ?>%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                        

                    </div>
                    <!-- /.container-fluid -->

                </div>
                <!-- End of Main Content -->

                <!-- Footer -->
 <?php include_once 'include/footer.php' ?>