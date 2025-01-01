<?php
$recordId = isset($_GET['record_id'])  ? $_GET['record_id'] : '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_type']) && $_POST['request_type'] === 'save') {

    $caseForm = $_POST;
    if (isset($caseForm['record_id']) && !empty($caseForm['record_id'])) {
        $recordId = $caseForm['record_id'];
        $query = "SELECT * FROM victim_info WHERE record_id = '" . mysqli_real_escape_string($conn, $recordId) . "'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $dataToUpdate = $caseForm;
            unset($dataToUpdate['record_id']);
            unset($dataToUpdate['request_type']);
            $where = ['record_id' => $recordId];
            $updated = updateData('victim_info', $dataToUpdate, $where);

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
            unset($caseForm['request_type']);
            $inserted = insertData('victim_info', $caseForm);

            if ($inserted === true) {
                $message = $keyType . "Victim information saved successfully!";
                $_SESSION['message'] = $message;
                header("Location: " . $_SERVER['HTTP_REFERER']);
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

function checkExists($table, $col, $slug, $data, $recordId)
{
    global $conn;
    $checkSql = "SELECT * FROM $table WHERE slug='$slug' AND $col='$data' AND record_id != $recordId;";
    $result = mysqli_query($conn, $checkSql);
    if ($result && mysqli_num_rows($result) > 0) {
        $data = [
            'record_id' => $recordId,
            'slug' => $slug,
            'key_value' => $data,
        ];
        insertData('matching_list', $data);
        return true;
    } else {
        return false;
    }
}


function verifyToken($token, $recordId)
{
    $currentTime = new DateTime();
    $publicInfo = selectWhere('public_access', ['record_id' => $recordId, 'status' => 0]);

    if (empty($publicInfo) || !isset($publicInfo[0]['token'], $publicInfo[0]['expiry'])) {
        return 'Record not found or invalid parameters';
    }

    $storedToken = $publicInfo[0]['token'];
    $expiryTime = new DateTime($publicInfo[0]['expiry']);

    if ($storedToken != $token) {
        return 'Token Invalid';
    }

    if ($currentTime > $expiryTime) {
        return 'This link has expired';
    }

    return true;
}


if (isset($_POST['request']) && $_POST['request'] == 'fir-convert') {
    $data = [
        'case_type' => 'fir',
        'case_no' => $_POST['firNumber'],
        'copy_csr' => 1
    ];

    if (updateData('record', $data, ['id' => $recordId])) {
        $message = " FIR Converted Successfully";
        $_SESSION['message'] = $message;
        header("Location: " . $_SERVER['HTTP_REFERER']);
    }
}
