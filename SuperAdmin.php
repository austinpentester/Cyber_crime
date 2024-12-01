<?php
include 'conn/conn.php';
include 'fun.php';
include_once 'function.php';
include_once './functions/SuperAdminFunctions.php';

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
?>
<?php include 'include/head.php';
?>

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
                <?php
                if (isset($_GET['page']) && $_GET['page'] == 'AddSubCategory') {
                    include_once './Pages/SuperAdmin/sub_category.php';
                } elseif (isset($_GET['page']) && $_GET['page'] == 'AddSocialMedia') {
                    include_once './Pages/SuperAdmin/socialMedia.php';
                }
                ?>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
            <?php include 'include/footer.php'; ?>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script src="js/custom_scripts/aprove.js"></script>
</body>

</html>