<?php
include 'conn/conn.php';
include_once './helperFunction/SessionHelper.php';
include_once 'function.php';
include_once './functions/SuperAdminFunctions.php';
superAdminAccess();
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
                } elseif (isset($_GET['page']) && $_GET['page'] == 'AddNewBank') {
                    include_once './Pages/SuperAdmin/AddBank.php';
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
</body>

</html>