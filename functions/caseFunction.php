<?php

include_once '../function.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_type']) && $_POST['request_type'] === 'save') {
    parse_str($_POST['formData'], $caseForm);
    $inserted = insertData('record', $caseForm);
    
    if ($inserted) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Case information saved successfully!',
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error saving case information.',
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request.',
    ]);
}


?>