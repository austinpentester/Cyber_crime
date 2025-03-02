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

function deleteData($table, $delete_id)
{
    global $conn;
    $sql = "DELETE FROM `$table` WHERE `id` = $delete_id";

    if (mysqli_query($conn, $sql)) {
        return true;
    } else {
        return false;
    }
}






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


function dd($variable)
{
    echo '<pre>';
    var_dump($variable);
    echo '</pre>';
    die();
}



function bankRequest($recordId)
{
    global $conn;
    $sql = "SELECT acc_numbers.ifsc_code, acc_numbers.id, bank_names.bank_name, bank_names.id AS bank_id
        FROM acc_numbers
        INNER JOIN bank_names
        ON acc_numbers.bank_name = bank_names.id
        WHERE acc_numbers.record_id = $recordId
        GROUP BY acc_numbers.ifsc_code, acc_numbers.id, bank_names.bank_name, bank_names.id;";

    $result = mysqli_query($conn, $sql);

    $data = [];

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    return $data;
}


function requestStatus($recordId)
{
    $trackRequest = selectWhere('track_request', ['record_id' => $recordId]);
    $status = 2; // No Request
    if ($trackRequest) {
        if ($trackRequest[0]['track_beneficiary'] == 1 || $trackRequest[0]['track_bank'] == 1 || $trackRequest[0]['track_socialMedia'] == 1) {
            $status  = 1; // Active
        }
        if ($trackRequest[0]['track_beneficiary'] == 0 && $trackRequest[0]['track_bank'] == 0 && $trackRequest[0]['track_socialMedia'] == 0) {
            $status = 0; // Not Active
        }
    }

    return $status;
}
