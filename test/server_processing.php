<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../conn/conn.php';

// Read parameters sent by DataTable
$draw = $_GET['draw'];
$start = $_GET['start'];
$length = $_GET['length'];
$search_value = $_GET['search']['value']; // Search value
$order_column = $_GET['order'][0]['column']; // Which column to order by
$order_dir = $_GET['order'][0]['dir']; // ASC or DESC

// Define columns for sorting
$columns = ['id', 'name', 'ncrp_no', 'case_type', 'father_name'];

// Build the query for filtering
$sql = "SELECT * FROM csr WHERE 1 ";
if (!empty($search_value)) {
    $sql .= " AND (name LIKE '%$search_value%' OR case_type LIKE '%$search_value%' OR ncrp_no LIKE '%$search_value%' OR father_name LIKE '%$search_value%')";
}

// Order by the selected column and direction
$sql .= " ORDER BY " . $columns[$order_column] . " $order_dir";

// Get the total number of records before filtering
$total_query = "SELECT COUNT(*) AS total FROM csr";
$total_result = mysqli_query($conn, $total_query);
$total_data = mysqli_fetch_assoc($total_result);
$total_records = $total_data['total'];

// Limit for pagination
$sql .= " LIMIT $start, $length";

// Execute the query
$query_result = mysqli_query($conn, $sql);

// Fetch all rows and add action buttons
$data = [];
while ($row = mysqli_fetch_assoc($query_result)) {
    $row['actions'] = '
        <a href="edit.php?id=' . $row['id'] . '" class="btn btn-sm btn-primary">Edit</a>
        <a href="delete.php?id=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this record?\')">Delete</a>
    ';
    $data[] = $row;
}

// Count total filtered records
$filtered_query = "SELECT COUNT(*) AS filtered FROM csr WHERE 1 ";
if (!empty($search_value)) {
    $filtered_query .= " AND (name LIKE '%$search_value%' OR case_type LIKE '%$search_value%' OR ncrp_no LIKE '%$search_value%' OR father_name LIKE '%$search_value%')";
}
$filtered_result = mysqli_query($conn, $filtered_query);
$filtered_data = mysqli_fetch_assoc($filtered_result);
$total_filtered = $filtered_data['filtered'];

// Return response in JSON format
$response = [
    "draw" => intval($draw),
    "recordsTotal" => intval($total_records),
    "recordsFiltered" => intval($total_filtered),
    "data" => $data
];

echo json_encode($response);

// Close the connection
mysqli_close($conn);

?>