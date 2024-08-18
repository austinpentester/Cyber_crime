<?php
// Include database configuration

include 'conn/conn.php';
session_start();
// Check if the user is logged in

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

// Handle addition of a new division
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $station_limit = $_POST['station_limit'];
    $district = $_POST['district'];

    // Prepare and execute insert query
    $stmt = $conn->prepare("INSERT INTO `sub_division` (`Division`, `district`) VALUES (?, ?)");
    $stmt->bind_param("ss", $station_limit, $district);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Division added successfully.";
    } else {
        $_SESSION['message'] = "Failed to add division.";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle deletion of a division
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $division_id = $_POST['division_id'];

    // Prepare and execute delete query
    $stmt = $conn->prepare("DELETE FROM `sub_division` WHERE `id` = ?");
    $stmt->bind_param("i", $division_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Division deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete division.";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle addition of a new station limit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_station'])) {
    $sub_division = $_POST['sub_division'];
    $station_limit = $_POST['station_limit'];

    // Prepare and execute insert query
    $stmt = $conn->prepare("INSERT INTO `station_limit` (`Sub Division`, `station_Limit`) VALUES (?, ?)");
    $stmt->bind_param("ss", $sub_division, $station_limit);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Station added successfully.";
    } else {
        $_SESSION['message'] = "Failed to add station.";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle deletion of a station limit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_station'])) {
    $station_id = $_POST['station_id'];

    // Prepare and execute delete query
    $stmt = $conn->prepare("DELETE FROM `station_limit` WHERE `id` = ?");
    $stmt->bind_param("i", $station_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Station deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete station.";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch data from the database
$query = "SELECT * FROM `sub_division`";
$result = $conn->query($query);
$sub_divisions = $result->fetch_all(MYSQLI_ASSOC);

// Fetch data from the districts
$query = "SELECT * FROM `districts`";
$result = $conn->query($query);
$districts = $result->fetch_all(MYSQLI_ASSOC);

if (isset($_POST['value'])) {
    // Handle AJAX request
    $value = $_POST['value'];
    $sql = "SELECT * FROM sub_division WHERE `district` = '$value'";
    $result = $conn->query($sql);
    $response = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response[] = $row['Division']; // Fix the correct column name here
        }
    }

    echo json_encode($response);
    $conn->close();
    exit;
}

?>

<?php include 'include/head.php';?>


<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include 'include/sidebar.php';?>
        <!-- End of Sidebar -->
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <?php include 'include/topbar.php';?>
                <!-- End of Topbar -->
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800 mb-3">Station</h1>
                    <?php
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-success text-center" role="alert">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
}
?>
                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">

                        <li class="nav-item">
                            <a class="nav-link active" id="fir-tab" data-toggle="tab" href="#fir" role="tab"
                                aria-controls="fir" aria-selected="true">Add Sub Division</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="Station-tab" data-toggle="tab" href="#Station" role="tab"
                                aria-controls="Station" aria-selected="false">Add Station</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="fir" role="tabpanel" aria-labelledby="fir-tab">
                            <!-- New User Table -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Add Division</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <form method="post" action="">
                                                <div class="form-group">
                                                    <label for="sub_division">Districts <span
                                                            style="color: red;">*</span></label>
                                                    <select class="form-control" id="district" name="district" required>
                                                        <option>Select Your District</option>
                                                        <?php foreach ($districts as $district): ?>
                                                        <option value="<?php echo $district['district_name']; ?>">
                                                            <?php echo $district['district_name']; ?></option>
                                                        <?php endforeach;?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="station_limit">Division <span
                                                            style="color: red;">*</span></label>
                                                    <input type="text" class="form-control" id="station_limit"
                                                        name="station_limit" placeholder="Enter Division" required>
                                                </div>
                                                <button id="submit" type="submit" name="add"
                                                    class="btn btn-dark">Add</button>
                                            </form>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">District</th>
                                                        <th scope="col">Division</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
$id = 1;
foreach ($sub_divisions as $division): ?>
                                                    <tr>
                                                        <td><?php echo $id; ?></td>
                                                        <td><?php echo $division['district']; ?></td>
                                                        <td><?php echo $division['Division']; ?></td>
                                                        <td>
                                                            <form method="post" action="" style="display:inline;">
                                                                <input type="hidden" name="division_id"
                                                                    value="<?php echo $division['id']; ?>">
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
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Station" role="tabpanel" aria-labelledby="Station-tab">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Add Station</h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post">
                                        <div class="row">

                                            <div class="form-group col-md-4">
                                                <label for="sub_division">District <span
                                                        style="color: red;">*</span></label>
                                                <select class="form-control" id="district1" name="district" required>
                                                    <option>Select Your District</option>
                                                    <?php foreach ($districts as $district): ?>
                                                    <option value="<?php echo $district['district_name']; ?>">
                                                        <?php echo $district['district_name']; ?></option>
                                                    <?php endforeach;?>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="sub_division">Sub Division <span
                                                        style="color: red;">*</span></label>
                                                <select class="form-control" id="sub_division" name="sub_division">

                                                </select>
                                            </div>


                                            <div class="form-group col-md-4">
                                                <label for="station_limit">Station Limit <span
                                                        style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="station_limit"
                                                    name="station_limit" aria-describedby="emailHelp"
                                                    placeholder="Enter Station Limit" required>
                                            </div>
                                        </div>
                                        <div class="row justify-content-center">
                                            <button type="submit" class="btn btn-outline-dark"
                                                name="add_station">Add</button>
                                        </div>
                                    </form>

                                    <div class="table-responsive mt-5">
                                        <table class="table table-bordered" id="dataTable2" width="100%"
                                            cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Sub Division</th>
                                                    <th>Station Limit</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
// Fetch data from the station_limit table
$query = "SELECT * FROM `station_limit`";
$result = $conn->query($query);
if ($result->num_rows > 0) {
    $id = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $id . "</td>";
        echo "<td>" . $row["Sub Division"] . "</td>";
        echo "<td>" . $row["station_Limit"] . "</td>";
        echo "<td>";
        echo "<form method='post' action=''>";
        echo "<input type='hidden' name='station_id' value='" . $row['id'] . "'>";
        echo "<button type='submit' name='delete_station' class='btn btn-outline-danger'>Delete</button>";
        echo "</form>";
        echo "</td>";
        echo "</tr>";
        $id++;
    }
}
?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- /.container-fluid -->
                </div>
                <!-- End of Main Content -->
                <?php include 'include/footer.php';?>
                <!-- End of Footer -->
            </div>
            <!-- End of Content Wrapper -->
        </div>
        <!-- End of Page Wrapper -->
        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
            $('#dataTable2').DataTable();
            // JavaScript to hide the alert after 3 seconds
            setTimeout(function() {
                $(".alert-success").fadeOut("slow", function() {
                    $(this).remove();
                });
            }, 2000); // Time in milliseconds (2000 ms = 2 seconds)
        });

        $(document).ready(function() {
            $('#district1').change(function() {
                var selectedValue = $(this).val();
                console.log(selectedValue);
                $.ajax({
                    url: window.location.href, // Update URL to the current script
                    type: 'POST',
                    data: {
                        value: selectedValue
                    },
                    success: function(response) {
                        try {
                            var data = JSON.parse(response);
                            console.log(data);
                            var options = '<option value="">Select Sub division</option>';
                            for (var i = 0; i < data.length; i++) {
                                options += '<option value="' + data[i] + '">' + data[i] +
                                    '</option>';
                            }
                            $('#sub_division').html(options);
                        } catch (e) {
                            console.error('Parsing error:', e);
                            console.error('Response:', response);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error:', error);
                    }
                });
            });
        });
        </script>


</body>

</html>