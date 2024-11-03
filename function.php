<?php

include 'conn/conn.php';

// select data with where condition
function selectWhere($table, $conditions = [])
{
    global $conn;
    $sql = "SELECT * FROM $table";

    if (!empty($conditions)) {
        $whereClauses = [];
        foreach ($conditions as $column => $value) {
            $whereClauses[] = "$column = '" . mysqli_real_escape_string($conn, $value) . "'";
        }
        $sql .= " WHERE " . implode(" AND ", $whereClauses);
    }

    $result = mysqli_query($conn, $sql);
    $data = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}


// global uppdate function
function updateData($tableName, $data, $where)
{
    global $conn;
    $setClause = implode(", ", array_map(function ($key, $value) use ($conn) {
        return "$key = '" . mysqli_real_escape_string($conn, $value) . "'";
    }, array_keys($data), array_values($data)));

    // Construct the WHERE clause
    $whereClause = implode(" AND ", array_map(function ($key, $value) use ($conn) {
        return "$key = '" . mysqli_real_escape_string($conn, $value) . "'";
    }, array_keys($where), array_values($where)));

    $query = "UPDATE $tableName SET $setClause WHERE $whereClause";

    if (mysqli_query($conn, $query)) {
        return true;
    } else {
        return "Error: " . mysqli_error($conn);
    }
}


// delete function with where condition

function deleteWhere($delete_id, $table)
{
    global $conn;
    $sql = "DELETE FROM `$table` WHERE `id` = $delete_id";
    if (mysqli_query($conn, $sql)) {
        return true;

    } else {
        return false;
    }
}

// Select All Data From DataBase
function selectAll($table)
{
    global $conn;
    $sql = "SELECT * FROM $table";
    $result = mysqli_query($conn, $sql);

    $data = [];

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    return $data;
}

// insert opration code :-
function insertData($tableName, $data)
{
    global $conn;
    $columns = implode(", ", array_keys($data));
    $values = implode(", ", array_map(function ($value) use ($conn) {
        return "'" . mysqli_real_escape_string($conn, $value) . "'";
    }, array_values($data)));

    $query = "INSERT INTO $tableName ($columns) VALUES ($values)";
    if (mysqli_query($conn, $query)) {
        return true;
    } else {
        return "Error: " . mysqli_error($conn);
    }

}

function delete_data($delete_id, $table)
{
    global $conn;

    if (!empty($delete_id) && is_numeric($delete_id)) {
        $delete_id = mysqli_real_escape_string($conn, $delete_id);

        $sql = "DELETE FROM `$table` WHERE `id` = $delete_id";

        if (mysqli_query($conn, $sql)) {
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Error: Invalid or empty delete ID.";
    }
}

// write a function to check if the inserting number already exists
function check_exists($table, $field, $data)
{
    global $conn;
    $checkSql = "SELECT * FROM `$table` WHERE `$field` = '$data'";
    $result = mysqli_query($conn, $checkSql);

    $matches = array(); // Initialize an empty array to store matches

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $matches[] = array(
                'FOC_no' => $row['FOC_no'], // Store FOC_no
                'case' => $row['case'], // Store case
            );
        }
    }

    return $matches;
}

// i am write a function for when i delete a fir are csr that time i need ti delete all crime data also that tables

function delete_crimeData($table, $case, $where)
{
    global $conn;
    $sql = "DELETE FROM `$table` WHERE case_no = '$where' and `case`='$case';";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        return true;
    } else {
        return false;
    }
}

function fetch_data($table, $caseId, $case)
{
    global $conn;

    $table = mysqli_real_escape_string($conn, $table);
    $caseId = mysqli_real_escape_string($conn, $caseId);
    $case = mysqli_real_escape_string($conn, $case);

    $sql = "SELECT * FROM `$table` WHERE `case_no` = '$caseId' AND `case` = '$case'";
    $result = mysqli_query($conn, $sql);

    $data = []; // Initialize as an empty array

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    return $data;
}

function fetchAndMatch($table, $feild)
{
    global $conn;

    // Step 1: Find numbers that are repeated
    $sql = "
        SELECT `$feild`
        FROM `$table`
        GROUP BY `$feild`
        HAVING COUNT(*) > 1;
    ";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        // Handle query error
        echo "Error: " . mysqli_error($conn);
        return [];
    }

    // Initialize an array to hold the repeated numbers
    $repeatedNumbers = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $repeatedNumbers[] = $row[$feild];
    }

    // Free the result set of the first query
    mysqli_free_result($result);

    // Check if there are any repeated numbers
    if (empty($repeatedNumbers)) {

        return [];
    }

    // Step 2: Fetch all rows corresponding to the repeated numbers
    $rows = [];
    $numbersList = implode("','", $repeatedNumbers);
    $sql = "
        SELECT *
        FROM `$table`
        WHERE `$feild` IN ('$numbersList');
    ";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    // Free the result set of the second query
    mysqli_free_result($result);

    return $rows;
}

// writ a code for tracking a action for users

function fetch_timestamp($table, $from, $to)
{
    global $conn;
    $cdate = date('Y-m-d H:i:s'); // Current date and time

    // Ensure to check if the table name is safe (SQL injection prevention)
    $table = mysqli_real_escape_string($conn, $table);

    $sql = "SELECT * FROM `$table` WHERE 1=1"; // Default condition to simplify appending AND clauses

    if ($from) {
        $sql .= " AND `timestamp` >= '$from'";
    }

    if ($to) {
        $sql .= " AND `timestamp` <= '$to'";
    } else {
        $sql .= " AND `timestamp` <= '$cdate'";
    }

    $result = mysqli_query($conn, $sql);
    $rows = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['formatted_timestamp'] = format_timestamp($row['timestamp']);
            $rows[] = $row;
        }
    }
    return $rows; // Return all rows as an array
}

function format_timestamp($timestamp)
{
    $datetime = new DateTime($timestamp);
    return $datetime->format('F j, Y, g:i a'); // Example: June 29, 2024, 7:38 pm
}

// fetch User under Your District

function fetchMyuser($district)
{
    global $conn;
    $rows = []; // Initialize $rows array
    $sql = "SELECT * FROM users WHERE `district`='$district';";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) { // Check if there are rows in the result set
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows; // Return the $rows array
}

function fetchMyuserData($data, $table, $column, $from, $to, $col2)
{
    global $conn;
    $tests = fetchMyuser($data); // Assuming fetchMyuser is correctly defined
    $users = [];
    $cdate = date('Y-m-d H:i:s'); // Current date and time

    foreach ($tests as $test) {
        $user = $test['id'];
        $sql = "SELECT * FROM $table WHERE $column='$user'"; // Directly inserting variables can be risky

        if ($from) {
            $sql .= " AND $col2 >= '$from'";
        }

        if ($to) {
            $sql .= " AND $col2 <= '$to'";
        } else {
            $sql .= " AND $col2 <= '$cdate'";
        }
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) { // Check if there are rows in the result set
            while ($row = mysqli_fetch_assoc($result)) {
                $row['formatted_timestamp'] = format_timestamp($row['timestamp']);
                $users[] = $row;
            }
        }
    }

    return $users;
}

// this is used to find crime data with findin case  number
function fetchUser_track($data, $from, $to, $col2)
{
    global $conn;

    $users = [];
    $cdate = date('Y-m-d H:i:s'); // Current date and time

    $sql = "SELECT * FROM users WHERE `district`='$data'"; // Directly inserting variables can be risky

    if ($from) {
        $sql .= " AND $col2 >= '$from'";
    }

    if ($to) {
        $sql .= " AND $col2 <= '$to'";
    } else {
        $sql .= " AND $col2 <= '$cdate'";
    }
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) { // Check if there are rows in the result set
        while ($row = mysqli_fetch_assoc($result)) {
            $row['formatted_timestamp'] = format_timestamp($row['timestamp']);
            $users[] = $row;
        }
    }

    return $users;
}
// this is function is used to filter the report

// filtter without date

function getCount($table)
{
    global $conn;
    global $investigator;

    $sql = "SELECT COUNT(*) AS total_rows FROM $table WHERE  `investigator`='$investigator';";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

$investigator = $_COOKIE['user'];
function getCountWhere_status($table, $where)
{
    global $conn;
    global $investigator;
    $sql = "SELECT COUNT(*) AS total_rows FROM $table WHERE `action_taken`= '$where' AND `investigator`='$investigator';";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

// filtter with date
function getCountWhere($table, $to, $from)
{
    global $conn;
    global $investigator;

    $sql = "SELECT COUNT(*) AS total_rows FROM $table WHERE `DIR` BETWEEN '$to' AND '$from' AND `investigator`='$investigator';";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

// this functions is customise for admin #############################################################################

$district = $_COOKIE['district'];

function a_getCount($table)
{
    global $conn;
    global $district;

    $sql = "SELECT COUNT(*) AS total_rows FROM $table WHERE  `district`='$district';";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

function a_getCountWhere_status($table, $where)
{
    global $conn;
    global $district;
    $sql = "SELECT COUNT(*) AS total_rows FROM $table WHERE `action_taken`= '$where' AND `district`='$district';";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

// filtter with date
function a_getCountWhere($table, $to, $from)
{
    global $conn;
    global $district;

    $sql = "SELECT COUNT(*) AS total_rows FROM $table WHERE `DIR` BETWEEN '$to' AND '$from' AND `district`='$district';";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

// this functions is customise for super_admin #############################################################################

function sa_getCount($table)
{
    global $conn;

    $sql = "SELECT COUNT(*) AS total_rows FROM $table;";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

function sa_getCountWhere_status($table, $where)
{
    global $conn;
    $sql = "SELECT COUNT(*) AS total_rows FROM $table WHERE `action_taken`= '$where';";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

// filtter with date
function sa_getCountWhere($table, $to, $from)
{
    global $conn;

    $sql = "SELECT COUNT(*) AS total_rows FROM $table WHERE `DIR` BETWEEN '$to' AND '$from';";
    $result_fir = $conn->query($sql);
    if ($result_fir->num_rows > 0) {
        $row_fir = $result_fir->fetch_assoc();
        return $row_fir['total_rows'];
    } else {
        return 0;
    }
}

function dd($variable) {
    echo '<pre>';
    var_dump($variable);
    echo '</pre>';
    die();
}