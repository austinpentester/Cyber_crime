<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../../conn/conn.php';

// Check if the cookie is set
if (!isset($_COOKIE['district'])) {
    die(json_encode(['error' => 'District cookie not set.']));
}

$district = mysqli_real_escape_string($conn, $_COOKIE['district']); // Sanitize cookie value
$draw = intval($_GET['draw']);
$start = intval($_GET['start']);
$length = intval($_GET['length']);
$search_value = mysqli_real_escape_string($conn, $_GET['search']['value']);
$order_column = intval($_GET['order'][0]['column']);
$order_dir = ($_GET['order'][0]['dir'] === 'desc') ? 'DESC' : 'ASC'; // Ensure order direction is valid

$columns = ['id', 'full_name', 'email', 'phone_number', 'password', 'district'];

// Build the query for filtering
$sql = "SELECT * FROM users WHERE `district` = '$district'"; // Enclose $district in quotes
if (!empty($search_value)) {
    $sql .= " AND (full_name LIKE '%$search_value%' OR email LIKE '%$search_value%' OR district LIKE '%$search_value%' OR phone_number LIKE '%$search_value%')";
}

// Order by the selected column and direction
$sql .= " ORDER BY " . $columns[$order_column] . " $order_dir";

// Get the total number of records before filtering
$total_query = "SELECT COUNT(*) AS total FROM users WHERE `district` = '$district'";
$total_result = mysqli_query($conn, $total_query);
if (!$total_result) {
    die(json_encode(['error' => mysqli_error($conn)])); // Handle SQL error
}
$total_data = mysqli_fetch_assoc($total_result);
$total_records = $total_data['total'];

// Limit for pagination
$sql .= " LIMIT $start, $length";

// Execute the query
$query_result = mysqli_query($conn, $sql);
if (!$query_result) {
    die(json_encode(['error' => mysqli_error($conn)])); // Handle SQL error
}

// Fetch all rows and add action buttons
$data = [];
while ($row = mysqli_fetch_assoc($query_result)) {
    $row['actions'] = '
        <form method="post" style="display:inline;">
            <input type="hidden" name="user_id" value="' . htmlspecialchars($row['id'], ENT_QUOTES) . '">
            <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
        </form>
    ';
    $data[] = $row;
}

// Count total filtered records
$filtered_query = "SELECT COUNT(*) AS filtered FROM users WHERE `district` = '$district'";
if (!empty($search_value)) {
    $filtered_query .= " AND (full_name LIKE '%$search_value%' OR email LIKE '%$search_value%' OR district LIKE '%$search_value%' OR phone_number LIKE '%$search_value%')";
}

$filtered_result = mysqli_query($conn, $filtered_query);
if (!$filtered_result) {
    die(json_encode(['error' => mysqli_error($conn)])); // Handle SQL error
}
$filtered_data = mysqli_fetch_assoc($filtered_result);
$total_filtered = $filtered_data['filtered'];

$response = [
    "draw" => $draw,
    "recordsTotal" => intval($total_records),
    "recordsFiltered" => intval($total_filtered),
    "data" => $data
];

echo json_encode($response);

mysqli_close($conn);