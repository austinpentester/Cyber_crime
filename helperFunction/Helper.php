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

function joinTableFunction($conn)
{
    $sql = "SELECT 
    ki.record_id, 
    ki.slug, 
    ki.key_value,
    an.bank_name,
    an.ifsc_code,
    an.branch_Name
FROM 
    key_informations AS ki
JOIN 
    acc_numbers AS an 
ON 
    an.key_information_id = ki.record_id";


    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }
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


function idTOValue($conn, $returnColumn, $table, $idColumn, $id)
{
    $id = (int)$id;
    $query = "SELECT `$returnColumn` FROM `$table` WHERE `$idColumn` = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row[$returnColumn] ?? null;
    } else {
        return "Error: " . mysqli_error($conn);
    }
}


function findMatchesBySlug($slug, $conn)
{
    $matchedRecords = array();
    $query = "SELECT record_id, keyvalue FROM keinformation WHERE slug = '$slug'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $matchedRecords[] = array("record_id" => $row["record_id"], "keyvalue" => $row["keyvalue"]);
        }
        mysqli_free_result($result);
    }

    return $matchedRecords;
}

function restrictAccess() {}
