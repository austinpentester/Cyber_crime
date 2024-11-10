<?php

function insertDataAndGetId($tableName, $data, $conn)
{
    $columns = implode(", ", array_keys($data));
    $values = implode(", ", array_map(function ($value) use ($conn) {
        return "'" . mysqli_real_escape_string($conn, $value) . "'";
    }, array_values($data)));

    $query = "INSERT INTO $tableName ($columns) VALUES ($values)";
    if (mysqli_query($conn, $query)) {
        return mysqli_insert_id($conn);
    } else {
        return "Error: " . mysqli_error($conn);
    }
}

function joinTableFunction($slug, $conn)
{
    $sql = "SELECT key_informations.*, acc_numbers.* 
        FROM key_informations 
        JOIN acc_numbers ON acc_numbers.key_information_id = key_informations.id 
        WHERE key_informations.slug = $slug";
    $result = mysqli_query($conn, $sql);
    $data = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    // Free the result set if necessary
    mysqli_free_result($result);

    return $data;
}
