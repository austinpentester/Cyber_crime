<?php



if (isset($_POST['beneficiaryRequest'])) {
    $form = $_POST;
    unset($form['beneficiaryRequest']);
    if (insertData('beneficiary_request', $form)) {
        $_SESSION['message'] = 'Request Added Sucessfully';
        $_SESSION['type'] = 'danger';
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}

if (isset($_POST['beneficiary_delete'])) {
    if (deleteData('beneficiary_request', $_POST['beneficiary_delete'])) {
        $_SESSION['message'] = 'Deleted Sucessfully';
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$recordId = isset($_GET['record_id'])  ? $_GET['record_id'] : '';

$beneficiaryRequests = selectWhere('beneficiary_request', ['record_id' => $recordId]) ?? null;
$paymentModes = selectAll('payment_mode');
