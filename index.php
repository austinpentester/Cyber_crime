<?php

// Enable error reporting

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'function.php';
include 'fun.php';
include 'conn/conn.php';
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

$investigator = $_COOKIE['user'];

if (isset($_COOKIE['role']) && $_COOKIE['role'] == 'user') {
    $fir = getCount('fir');
    $csr = getCount('csr');
    $cytba = getCountWhere_status('csr', 'Yet to be Arrested');
    $cui = getCountWhere_status('csr', 'Under Investigation');
    $cc = getCountWhere_status('csr', 'Completed');
    $caip = getCountWhere_status('csr', 'Action in Process');
    $cmof = getCountWhere_status('csr', 'Mistake of Fact');
    $caa = getCountWhere_status('csr', 'Accused Arrested');
    $cu = getCountWhere_status('csr', 'Unidentified');
    $cclosed = getCountWhere_status('csr', 'Closed');

// fir

    $fytba = getCountWhere_status('fir', 'Yet to be Arrested');
    $fui = getCountWhere_status('fir', 'Under Investigation');
    $fc = getCountWhere_status('fir', 'Completed');
    $faip = getCountWhere_status('fir', 'Action in Process');
    $fmof = getCountWhere_status('fir', 'Mistake of Fact');
    $faa = getCountWhere_status('fir', 'Accused Arrested');
    $fu = getCountWhere_status('fir', 'Unidentified');
    $fclosed = getCountWhere_status('fir', 'Closed');

} elseif (isset($_COOKIE['role']) && $_COOKIE['role'] == 'admin') {
    $fir = a_getCount('fir');
    $csr = a_getCount('csr');
    $cytba = a_getCountWhere_status('csr', 'Yet to be Arrested');
    $cui = a_getCountWhere_status('csr', 'Under Investigation');
    $cc = a_getCountWhere_status('csr', 'Completed');
    $caip = a_getCountWhere_status('csr', 'Action in Process');
    $cmof = a_getCountWhere_status('csr', 'Mistake of Fact');
    $caa = a_getCountWhere_status('csr', 'Accused Arrested');
    $cu = a_getCountWhere_status('csr', 'Unidentified');
    $cclosed = a_getCountWhere_status('csr', 'Closed');

// fir

    $fytba = a_getCountWhere_status('fir', 'Yet to be Arrested');
    $fui = a_getCountWhere_status('fir', 'Under Investigation');
    $fc = a_getCountWhere_status('fir', 'Completed');
    $faip = a_getCountWhere_status('fir', 'Action in Process');
    $fmof = a_getCountWhere_status('fir', 'Mistake of Fact');
    $faa = a_getCountWhere_status('fir', 'Accused Arrested');
    $fu = a_getCountWhere_status('fir', 'Unidentified');
    $fclosed = a_getCountWhere_status('fir', 'Closed');

} elseif (isset($_COOKIE['role']) && $_COOKIE['role'] == 'super_admin') {
    $fir = sa_getCount('fir');
    $csr = sa_getCount('csr');
    $cytba = sa_getCountWhere_status('csr', 'Yet to be Arrested');
    $cui = sa_getCountWhere_status('csr', 'Under Investigation');
    $cc = sa_getCountWhere_status('csr', 'Completed');
    $caip = sa_getCountWhere_status('csr', 'Action in Process');
    $cmof = sa_getCountWhere_status('csr', 'Mistake of Fact');
    $caa = sa_getCountWhere_status('csr', 'Accused Arrested');
    $cu = sa_getCountWhere_status('csr', 'Unidentified');
    $cclosed = sa_getCountWhere_status('csr', 'Closed');

// fir

    $fytba = sa_getCountWhere_status('fir', 'Yet to be Arrested');
    $fui = sa_getCountWhere_status('fir', 'Under Investigation');
    $fc = sa_getCountWhere_status('fir', 'Completed');
    $faip = sa_getCountWhere_status('fir', 'Action in Process');
    $fmof = sa_getCountWhere_status('fir', 'Mistake of Fact');
    $faa = sa_getCountWhere_status('fir', 'Accused Arrested');
    $fu = sa_getCountWhere_status('fir', 'Unidentified');
    $fclosed = sa_getCountWhere_status('fir', 'Closed');

}

$sub_types = fetch_all('sub_category');

?>

<?php include 'include/head.php';?>

<body id="page-top">
    <div id="wrapper">
        <?php include 'include/sidebar.php';?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'include/topbar.php';?>
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                    </div>


                    <!-- Content Row -->
                    <div class="row">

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
echo $csr;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total CSR ( Yet to be Arrested )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $cytba;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total CSR ( Under Investigation )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $cui;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>




                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total CSR ( Completed )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $cc;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total CSR ( Action in Process )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $caip;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total CSR ( Mistake of Fact )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $cmof;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>




                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total CSR ( Accused Arrested )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $caa;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>





                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total CSR ( Unidentified )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $cc;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total CSR ( Closed )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $cclosed;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>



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
echo $fir;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total FIR ( Yet to be Arrested )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $fytba;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total FIR ( Under Investigation )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $fui;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>




                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total FIR ( Completed )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $fc;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total FIR ( Action in Process )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $faip;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total FIR ( Mistake of Fact )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $fmof;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>




                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total FIR ( Accused Arrested )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $faa;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>





                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total FIR ( Unidentified )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $fc;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Total CSR Yet to be Arrested Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total FIR ( Closed )</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php
echo $fclosed;
?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>





                    </div>
                    <!-- Content Row -->




                    <!-- only for admin and super Admin ; -->






                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include_once 'include/footer.php'?>