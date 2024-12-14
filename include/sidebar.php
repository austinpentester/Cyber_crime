<?php
if (!isset($_GET['public_key']) && isset($_COOKIE['role'])) {
    $role = $_COOKIE['role'];
} else {
    $role = 'User';
}
?>
<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #2a099e;">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center mt-3 mb-3" href="index.php">
        <div class="sidebar-brand-icon rotate">
            <img width="50px" src="./img/logo/logo.png" alt="image not found">
        </div>
        <div class="sidebar-brand-text mx-3">Cyber Crime Wing </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span><?= ucwords($role) ?> Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->

    <?php
    if (isset($_GET['public_key'])) {
    ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= $publicLink ?>">
                <i class="fas fa-fw fa-briefcase"></i> <!-- Similar icon -->
                <span>View Case</span>
            </a>
        </li>


    <?php } else { ?>
        <!-- Nav Item - Pages Collapse Menu -->

        <?php if ($role === 'user') { ?>
            <li class="nav-item">
                <a class="nav-link" href="NewCase.php">
                    <i class="fas fa-fw fa-user-plus"></i>
                    <span>New Case</span>
                </a>
            </li>
        <?php } ?>


        <!-- Nav Item - Tables -->
        <li class="nav-item">
            <a class="nav-link" href="case.php">
                <i class="fas fa-fw fa-briefcase"></i> <!-- Similar icon -->
                <span>Your Case</span>
            </a>
        </li>

        <!-- Nav Item - Matching List -->
        <li class="nav-item">
            <a class="nav-link" href="matchingList.php">
                <i class="fas fa-fw fa-list"></i> <!-- Similar icon -->
                <span>Matching List</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="bulkSearch.php">
                <i class="fas fa-fw fa-search"></i> <!-- Similar icon -->
                <span>Bulk Search</span>
            </a>
        </li>
        <!-- admin menus only  -->
        <?php if ($role === 'admin') { ?>
            <li class="nav-item">
                <a class="nav-link" href="users_Aprove.php">
                    <i class="fas fa-fw fa-briefcase"></i> <!-- Similar icon -->
                    <span>User Aprove</span>
                </a>
            </li>
        <?php } ?>

        <?php if ($role === 'super_admin') { ?>

            <li class="nav-item">
                <a class="nav-link" href="users.php">
                    <i class="fas fa-fw fa-briefcase"></i> <!-- Similar icon -->
                    <span>District Admin</span>
                </a>
            </li>
        <?php } ?>
        <?php if ($role === 'super_admin') { ?>

            <!-- Nav Item - Matching List -->
            <li class="nav-item">
                <a class="nav-link" href="station.php">
                    <i class="fas fa-fw fa-list"></i> <!-- Similar icon -->
                    <span>Add Station</span>
                </a>
            </li>


        <?php } ?>
        <?php if ($role === 'super_admin') { ?>
            <!-- Nav Item - Report -->
            <li class="nav-item">
                <a class="nav-link" href="SuperAdmin.php?page=AddSocialMedia">
                    <i class="fas fa-fw fa-file-alt"></i> <!-- Similar icon -->
                    <span>Add Social Media</span>
                </a>
            </li>
        <?php } ?>

        <?php if ($role === 'super_admin') { ?>

            <li class="nav-item">
                <a class="nav-link" href="SuperAdmin.php?page=AddSubCategory">
                    <i class="fas fa-fw fa-file-alt"></i> <!-- Similar icon -->
                    <span>Sub category</span>
                </a>
            </li>
        <?php } ?>
        <?php if ($role === 'super_admin') { ?>

            <li class="nav-item">
                <a class="nav-link" href="SuperAdmin.php?page=AddNewBank">
                    <i class="fas fa-fw fa-wallet"></i> <!-- Similar icon -->
                    <span>Add Bank</span>
                </a>
            </li>
        <?php } ?>
    <?php } ?>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>


</ul>
<!-- End of Sidebar -->