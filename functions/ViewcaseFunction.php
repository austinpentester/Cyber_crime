<?php

include_once '../function.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_type']) && $_POST['request_type'] === 'save') {
    parse_str($_POST['formData'], $caseForm);

    // Check if record_id exists in caseForm
    if (isset($caseForm['record_id']) && !empty($caseForm['record_id'])) {
        // Check if record with this record_id already exists in the database
        $recordId = $caseForm['record_id'];
        $query = "SELECT * FROM victim_info WHERE record_id = '" . mysqli_real_escape_string($conn, $recordId) . "'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $dataToUpdate = $caseForm;
            unset($dataToUpdate['record_id']); // Remove record_id from data to avoid updating it
            $where = ['record_id' => $recordId];
            $updated = updateData('victim_info', $dataToUpdate, $where);

            if ($updated === true) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Victim information updated successfully!',
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error updating victim information.',
                ]);
            }
        } else {
            $inserted = insertData('victim_info', $caseForm);

            if ($inserted === true) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Victim information saved successfully!',
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error saving victim information.',
                ]);
            }
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid request.',
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request.',
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_type']) && $_POST['request_type'] === 'victim-bank-details') {
    parse_str($_POST['formData'], $caseForm);

    // Check if record_id exists in caseForm
    if (isset($caseForm['record_id']) && !empty($caseForm['record_id'])) {
        // Check if record with this record_id already exists in the database
        $recordId = $caseForm['record_id'];
        $query = "SELECT * FROM victim_bank WHERE record_id = '" . mysqli_real_escape_string($conn, $recordId) . "'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $dataToUpdate = $caseForm;
            unset($dataToUpdate['record_id']); // Remove record_id from data to avoid updating it
            $where = ['record_id' => $recordId];
            $updated = updateData('victim_bank', $dataToUpdate, $where);

            if ($updated === true) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Victim information updated successfully!',
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error updating victim information.',
                ]);
            }
        } else {
            $inserted = insertData('victim_bank', $caseForm);

            if ($inserted === true) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Victim information saved successfully!',
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error saving victim information.',
                ]);
            }
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid request.',
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request.',
    ]);
}



function getAccountNumber()
{
    global $conn;
    $sql = "SELECT data.*, record.* FROM data JOIN record ON data.record_id = record.id;";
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
