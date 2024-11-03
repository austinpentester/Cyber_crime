<?php

include 'conn/conn.php';
include_once 'fun.php';
include_once 'function.php';

$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? $_GET['search'] : '';
$search = rtrim($search);

// Capture filter values
$case = (isset($_GET['case']) && $_GET['case'] == 'csr') ? 'csr' : 'fir';
$age_from = isset($_GET['age_from']) ? $_GET['age_from'] : '';
$age_to = isset($_GET['age_to']) ? $_GET['age_to'] : '';
$gender = isset($_GET['gender']) ? $_GET['gender'] : '';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
$complint_type = isset($_GET['complint_type']) ? $_GET['complint_type'] : '';
$sub_category = isset($_GET['sub_Category']) ? $_GET['sub_Category'] : '';
$action_taken = isset($_GET['actionTaken']) ? $_GET['actionTaken'] : '';

// Build the search and filter query dynamically
$search_query = "WHERE 1=1";
if (!empty($search)) {
    $search_query .= " AND (ncrp_no LIKE '%$search%' OR complint_type LIKE '%$search%' OR gist_of_case LIKE '%$search%')";
}

if (!empty($age_from)) {
    $search_query .= " AND age >= $age_from";
}
if (!empty($age_to)) {
    $search_query .= " AND age <= $age_to";
}
if (!empty($gender)) {
    $search_query .= " AND gender = '$gender'";
}
if (!empty($start_date)) {
    $search_query .= " AND DIR >= '$start_date'";
}
if (!empty($end_date)) {
    $search_query .= " AND DIR <= '$end_date'";
}
if (!empty($complint_type)) {
    $search_query .= " AND complint_type = '$complint_type'";
}
if (!empty($sub_category)) {
    $search_query .= " AND case_type = '$sub_category'";
}
if (!empty($action_taken)) {
    $search_query .= " AND action_taken = '$action_taken'";
}

// Get the total count for pagination
$count_query = "SELECT COUNT(*) AS total FROM $case $search_query";
$count_result = $conn->query($count_query);
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// Fetch the filtered results
$query = "SELECT * FROM $case $search_query LIMIT $limit OFFSET $offset";
$result = $conn->query($query);

$ComplaintTypes = selectAll('sub_category');

?>
<?php include 'include/head.php';?>

<body id="page-top">
    <div id="wrapper">
        <?php include 'include/sidebar.php';?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'include/topbar.php';?>
                <div class="container-fluid">
                    <h4 class="pb-5">Your Case</h4>

                    <div class="bg-light">
                        <div class="content-head"
                            style="display:flex; align-items:center; justify-content:space-between;">
                            <div class="btn-container">
                                <button class="btn-sm btn-primary" style="border:none;" id="filter"><i
                                        class="fa-solid fa-arrow-up-wide-short"></i> Filters</button>
                                <button class="btn-sm btn-info" style="border:none;"><i
                                        class="fa-solid fa-file-export"></i> Export</button>
                            </div>
                            <form method="GET">
                                <div class="search-box d-flex">
                                    <input type="search" name="search" class="search form-control"
                                        style="height:35px;width:250px; padding:4px 10px;"
                                        value="<?= htmlspecialchars($search) ?>" placeholder="Search...">
                                    <button type="submit" class="btn-sm btn-success px-4" style="border:none;"><i
                                            class="fa-solid fa-magnifying-glass"></i></button>
                                </div>


                        </div>
                        <div class="card mt-4">
                            <div class="card-body">
                                <table class="table table-striped table-light">
                                    <tr>
                                        <th>S.No</th>
                                        <th>Case No</th>
                                        <th>Date Of Occurrence</th>
                                        <th>Date Of Report</th>
                                        <th>Complaint Type</th>
                                        <th>Sub Type</th>
                                        <th>Money lost</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    <?php if ($result->num_rows > 0): ?>
                                    <?php $sno = $offset + 1; ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $sno++; ?></td>
                                        <td><?= htmlspecialchars($row['id']); ?></td>
                                        <td><?= htmlspecialchars($row['date_of_Occurance']); ?></td>
                                        <td><?= htmlspecialchars($row['DIR']); ?></td>
                                        <td><?= htmlspecialchars($row['complint_type']); ?></td>
                                        <td><?= htmlspecialchars($row['case_type']); ?></td>
                                        <td><?= htmlspecialchars($row['money_lost']); ?></td>
                                        <td>
                                            <?php if($row['money_lost'] == 'Closed'): ?>
                                            <span class="badge badge-success">Active</span>
                                            <?php else: ?>
                                            <span class="badge badge-danger">Closed</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="open.php?id=<?= $row['id']; ?>" class="text-primary" title="Open">
                                                <i class="bi bi-folder"></i>
                                            </a>
                                            <a href="delete.php?id=<?= $row['id']; ?>" class="text-danger"
                                                title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this item?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>

                                    </tr>
                                    <?php endwhile; ?>
                                    <?php else: ?>
                                    <tr>
                                        <td colspan="7">No records found.</td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination">
                                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                            <a class="page-link"
                                                href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&case=<?= urlencode($case) ?>&age_from=<?= urlencode($age_from) ?>&age_to=<?= urlencode($age_to) ?>&gender=<?= urlencode($gender) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&complint_type=<?= urlencode($complint_type) ?>&sub_Category=<?= urlencode($sub_category) ?>&actionTaken=<?= urlencode($action_taken) ?>">Previous</a>
                                        </li>
                                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                            <a class="page-link"
                                                href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&case=<?= urlencode($case) ?>&age_from=<?= urlencode($age_from) ?>&age_to=<?= urlencode($age_to) ?>&gender=<?= urlencode($gender) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&complint_type=<?= urlencode($complint_type) ?>&sub_Category=<?= urlencode($sub_category) ?>&actionTaken=<?= urlencode($action_taken) ?>"><?= $i ?></a>
                                        </li>
                                        <?php endfor; ?>
                                        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                                            <a class="page-link"
                                                href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&case=<?= urlencode($case) ?>&age_from=<?= urlencode($age_from) ?>&age_to=<?= urlencode($age_to) ?>&gender=<?= urlencode($gender) ?>&start_date=<?= urlencode($start_date) ?>&end_date=<?= urlencode($end_date) ?>&complint_type=<?= urlencode($complint_type) ?>&sub_Category=<?= urlencode($sub_category) ?>&actionTaken=<?= urlencode($action_taken) ?>">Next</a>
                                        </li>
                                    </ul>
                                </nav>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <?php include 'include/footer.php';?>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="filter-win" id="filter-win">
        <div class="filter-container bg-light">
            <h4><i class="fa-solid fa-arrow-up-wide-short mr-1"></i>Filters</h4>
            <div class="row mt-4">
                <div class="col-4">
                    <label for="" class="form-label">Case Type</label>
                    <br>
                    <select name="case" id="" class="form-select">
                        <option value="<?php echo isset($_GET['case']) ? $_GET['case'] : 'fir'; ?>">
                            <?php echo isset($_GET['case']) ? $_GET['case'] : 'FIR'; ?>
                        </option>
                        <option value="csr">CSR</option>
                    </select>
                </div>


                <div class="col-4">
                    <label for="" class="form-label">Age Form</label>
                    <br>
                    <input value="<?php echo isset($_GET['age_from']) ?  $_GET['age_from'] : ''?>" type="number"
                        name="age_from" class="form-control">
                </div>

                <div class="col-4">
                    <label for="" class="form-label">Age To</label>
                    <br>
                    <input value="<?php echo isset($_GET['age_to']) ?  $_GET['age_to'] : ''?>" name="age_to"
                        type="number" class="form-control">
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-4">
                    <label for="" class="form-label">Gender</label>
                    <br>
                    <select name="gender" id="" class="form-select">
                        <option value="<?php echo isset($_GET['gender']) ? $_GET['gender'] : ''; ?>">
                            <?php echo isset($_GET['gender']) ? $_GET['gender'] : 'ALL'; ?>
                        </option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="col-4">
                    <label for="" class="form-label">Start Date</label>
                    <br>
                    <input value="<?php echo isset($_GET['start_date']) ?  $_GET['start_date'] : ''?>" type="date"
                        name="start_date" id="" class="form-date">
                </div>

                <div class="col-4">
                    <label for="" class="form-label">End Date</label>
                    <br>
                    <input value="<?php echo isset($_GET['end_date']) ?  $_GET['end_date'] : ''?>" type="date"
                        name="end_date" id="" class="form-date">
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-4">
                    <label for="" class="form-label">Complaint Type</label>
                    <br>
                    <select name="complint_type" id="" class="form-select">
                        <option value="<?php echo isset($_GET['complint_type']) ? $_GET['complint_type'] : ''; ?>">
                            <?php echo isset($_GET['complint_type']) ? $_GET['complint_type'] : 'ALL'; ?>
                        </option>
                        <?php foreach($ComplaintTypes as $ComplaintType){ ?>
                        <option value="<?= $ComplaintType['complint_type'] ?>">
                            <?= htmlspecialchars($ComplaintType['complint_type']) ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-4">
                    <label for="" class="form-label">Sub Catagory</label>
                    <br>
                    <select name="sub_Category" id="" class="form-select">
                        <option value="<?php echo isset($_GET['sub_Category']) ? $_GET['sub_Category'] : ''; ?>">
                            <?php echo isset($_GET['sub_Category']) ? $_GET['sub_Category'] : 'ALL'; ?>
                        </option>
                        <?php foreach($ComplaintTypes as $ComplaintType){ ?>
                        <option value="<?$ComplaintType['sub_Category']?>">
                            <?php echo $ComplaintType['sub_Category']?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-4">
                    <label for="" class="form-label">Action Taken</label>
                    <br>
                    <select name="actionTaken" id="" class="form-select">
                        <option value="<?php echo isset($_GET['actionTaken']) ? $_GET['actionTaken'] : ''; ?>">
                            <?php echo isset($_GET['actionTaken']) ? $_GET['actionTaken'] : 'ALL'; ?>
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

            </div>

            <div class="btn-option mt-4">
                <a href="./Report.php" class="btn-sm btn-warning px-3 py-1 ml-2 text-decoration-none">Clear
                    Filter</a>
                <button class="btn-sm btn-danger px-3 py-1 ml-2" id="cancel-filter">Cancel</button>
                <button class="btn-sm btn-primary px-3 py-1 ml-2">Apply</button>
            </div>
            </form>
        </div>

    </div>

</body>

</html>