<?php


include_once '../function.php';

if (isset($_POST['request_type']) && $_POST['request_type'] == 'create-url') {
    $recordId = $_POST['record_id'];
    $token = base64_encode(rand(100000, 999999));
    $expiry = date('Y-m-d H:i:s', strtotime('+1 day', strtotime(date('Y-m-d H:i:s'))));
    if (updateData('public_access', ['status' => 1], ['record_id' => $recordId])) {
        $createURL = [
            'record_id' => $recordId,
            'token' => $token,
            'expiry' => $expiry,
        ];

        if (insertData('public_access', $createURL)) {
            echo json_encode([
                'status' => 'success',
                'data' => $token,
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error .',
        ]);
    }
}


if (isset($_POST['request_type']) && $_POST['request_type'] == 'get-account-info') {
    $accountNumber = $_POST['acc_number_id'];
    $accountdetails = selectWhere('acc_numbers', ['id' => $accountNumber]);
    if ($accountdetails) {
        echo json_encode([
            'status' => 'success',
            'data' => $accountdetails,
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error .',
        ]);
    }
}


if (isset($_POST['request_type']) && $_POST['request_type'] == 'get-sub-division') {
    $districtId = $_POST['id'];
    $subDivision = selectWhere('sub_division', ['district' => $districtId]);
    if ($subDivision) {
        echo json_encode([
            'status' => 'success',
            'data' => $subDivision,
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error .',
        ]);
    }
}


if (isset($_POST['request_type']) && $_POST['request_type'] == 'get-station-limit') {
    $subDivisionId = $_POST['id'];
    $stationLimit = selectWhere('station_limit', ['SubDivision' => $subDivisionId]);
    if ($stationLimit) {
        echo json_encode([
            'status' => 'success',
            'data' => $stationLimit,
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error .',
        ]);
    }
}


if (isset($_POST['request_type']) && $_POST['request_type'] == 'ontrack') {
    $recordId = $_POST['record_id'];
    if (selectWhere('track_request', ['record_id' => $recordId])) {
        $requestTrack = updateData('track_request', [$_POST['name'] => $_POST['state']], ['record_id' => $recordId]);
    } else {
        $requestTrack = insertData('track_request', ['record_id' => $recordId, $_POST['name'] => $_POST['state']]);
    }
    if ($requestTrack) {
        echo json_encode([
            'status' => 'success',
            'data' => true,
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error .',
        ]);
    }
}
