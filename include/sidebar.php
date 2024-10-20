<?php


if(isset($_COOKIE['role'])){
    $role = $_COOKIE['role'];
}
?>



<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #2a099e;">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center mt-3 mb-3" href="index.php">
        <div class="sidebar-brand-icon rotate">
            <img width="50px" src="logo.png" alt="image not found">
        </div>
        <div class="sidebar-brand-text mx-3">Cyber Crime Wing </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span><?=ucwords($role)?> Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->


    <!-- Nav Item - Pages Collapse Menu -->

    <?php if($role === 'user'){ ?>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-user-plus"></i> <!-- New icon -->
            <span>New Registration</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">

                <a class="collapse-item" href="CSR.php">CSR</a>
                <a class="collapse-item" href="FIR.php">FIR</a>
            </div>
        </div>
    </li>

    <?php }?>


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

    <li class="nav-item">
        <a class="nav-link" href="RequestingPortal.php">
            <i class="fas fa-fw fa-paper-plane"></i> <!-- Similar icon -->
            <span>Requesting Portal</span>
        </a>
    </li>
    <!-- admin menus only  -->
    <?php if($role === 'admin'){ ?>
    <li class="nav-item">
        <a class="nav-link" href="users_Aprove.php">
            <i class="fas fa-fw fa-briefcase"></i> <!-- Similar icon -->
            <span>User Aprove</span>
        </a>
    </li>
    <?php }?>

    <?php if($role === 'super_admin'){ ?>

    <li class="nav-item">
        <a class="nav-link" href="users.php">
            <i class="fas fa-fw fa-briefcase"></i> <!-- Similar icon -->
            <span>District Admin</span>
        </a>
    </li>
    <?php }?>
    <?php if($role === 'super_admin'){ ?>

    <!-- Nav Item - Matching List -->
    <li class="nav-item">
        <a class="nav-link" href="station.php">
            <i class="fas fa-fw fa-list"></i> <!-- Similar icon -->
            <span>Add Station</span>
        </a>
    </li>


    <?php }?>
    <?php if($role === 'super_admin'){ ?>
    <!-- Nav Item - Report -->
    <li class="nav-item">
        <a class="nav-link" href="social_media.php">
            <i class="fas fa-fw fa-file-alt"></i> <!-- Similar icon -->
            <span>Add Social Media</span>
        </a>
    </li>
    <?php }?>

    <?php if($role === 'super_admin'){ ?>

    <li class="nav-item">
        <a class="nav-link" href="sub_category.php">
            <i class="fas fa-fw fa-file-alt"></i> <!-- Similar icon -->
            <span>Sub category</span>
        </a>
    </li>
    <?php }?>


    <?php if($role === 'admin' || $role === 'super_admin'){ ?>

    <!-- Nav Item - Report admin and / super admin -->
    <li class="nav-item">
        <a class="nav-link"
            href="<?php echo (isset($_COOKIE['role']) && $_COOKIE['role'] === 'super_admin') ?  'admin_tracking.php' :   'tracking.php' ?>">
            <i class="fas fa-fw fa-file-alt"></i> <!-- Similar icon -->
            <span>Action Tracking</span>
        </a>
    </li>

    <?php }?>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-user-plus"></i> <!-- New icon -->
            <span>Report</span>
        </a>
        <div id="collapse" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="csrReport.php">CSR</a>
                <a class="collapse-item" href="firReport.php">FIR</a>
            </div>
        </div>
    </li>



    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>


</ul>
<!-- End of Sidebar -->