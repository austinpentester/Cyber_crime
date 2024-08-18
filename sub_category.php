<?php
session_start();
// Check if the user is logged in

include 'conn/conn.php';
include_once 'fun.php';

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

// Handle addition of a new station limit

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sub_Category'])) {
    $sub_Category = $_POST['sub_Category'];
    $complint_type = $_POST['complint_type'];
    // echo $sub_Category;
    // die();

    // Prepare and execute insert query
    $stmt = $conn->prepare("INSERT INTO `sub_category` (`complint_type`, `sub_Category`) VALUES (?, ?)");
    $stmt->bind_param("ss", $complint_type, $sub_Category);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Sub Category added successfully.";
    } else {
        $_SESSION['message'] = "Failed";
    }

    $stmt->close(); // Close the prepared statement

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle deletion of a station limit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = $_POST['id'];

    // Prepare and execute delete query
    $stmt = $conn->prepare("DELETE FROM `sub_category` WHERE `id` = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete .";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch data from the database
$query = "SELECT * FROM `sub_category`";
$result = $conn->query($query);
$sub_divisions = $result->fetch_all(MYSQLI_ASSOC);

?>


<?php include 'include/head.php';
?>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php
include 'include/sidebar.php';
?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include 'include/topbar.php'?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <?php
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-success  text-center" role="alert">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
}
?>
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Add sub category</h1>

                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <form method="post" action="">
                                <div class="form-group">
                                    <label for="complint_type">Complaint Type <span style="color: red;">*</span></label>
                                    <select class="form-control" id="complint_type" name="complint_type" required>
                                        <option value="Financial">Financial</option>
                                        <option value="Non Financial">Non Financial</option>
                                        <option value="Social Media">Social Media</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="station_limit">Sub category <span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" id="sub_Category" name="sub_Category"
                                        required>
                                </div>
                                <button type="submit" name="add" class="btn btn-dark">Add</button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Complaint Type</th>
                                        <th scope="col">Sub category</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
$id = 1;
foreach ($sub_divisions as $division): ?>
                                    <tr>
                                        <td><?php echo $id; ?></td>
                                        <td><?php echo $division['complint_type']; ?></td>
                                        <td><?php echo $division['sub_Category']; ?></td>
                                        <td>
                                            <form method="post" action="" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $division['id']; ?>">
                                                <button type="submit" name="delete"
                                                    class="btn btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
$id++;
endforeach;
?>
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