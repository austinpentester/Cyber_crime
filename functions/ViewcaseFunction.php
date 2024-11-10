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
}

if (isset($_POST['request_type']) && $_POST['request_type'] == 'victim_bank') {
    $recordId = $_POST['record_id'];
    $query = "SELECT * FROM victim_bank WHERE record_id = '" . mysqli_real_escape_string($conn, $recordId) . "'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $dataToUpdate = $_POST;
        unset($dataToUpdate['record_id']);
        unset($dataToUpdate['request_type']);
        $where = ['record_id' => $recordId];
        $updated = updateData('victim_bank', $dataToUpdate, $where);

        if ($updated === true) {
            $message = $keyType . " Updated Successfully";
            $_SESSION['message'] = $message;
            header("Location: " . $_SERVER['HTTP_REFERER']);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Error updating victim information.',
            ]);
        }
    } else {
        $dataToInsert = $_POST;
        unset($dataToInsert['request_type']);
        $inserted = insertData('victim_bank', $dataToInsert);

        if ($inserted === true) {
            $message = $keyType . " Saved Successfully";
            $_SESSION['message'] = $message;
            header("Location: " . $_SERVER['HTTP_REFERER']);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Error saving victim information.',
            ]);
        }
    }
}
