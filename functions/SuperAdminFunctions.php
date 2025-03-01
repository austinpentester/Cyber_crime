<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sub_Category'])) {
    $data = [
        'complint_type' => $_POST['sub_Category'],
        'sub_Category' => $_POST['complint_type'],
    ];
    if (insertData('sub_category', $data)) {
        $_SESSION['message'] = "Sub Category added successfully.";
    } else {
        $_SESSION['message'] = "Failed";
    }
    header("Location: SuperAdmin.php?page=AddSubCategory");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    if (deleteWhere($_POST['id'], 'sub_category')) {
        $_SESSION['message'] = "Deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete .";
    }
    header("Location: SuperAdmin.php?page=AddSubCategory");
    exit();
}
$sub_divisions = selectAll('sub_category');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['social_media'])) {
    $data = [
        'social_media' => $_POST['social_media'],
    ];
    if (insertData('add_application', $data)) {
        $_SESSION['message'] = "Social Media added successfully.";
    } else {
        $_SESSION['message'] = "Failed to add station.";
    }
    header("Location: SuperAdmin.php?page=AddSocialMedia");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = $_POST['id'];
    if (deleteWhere($id, 'add_application')) {
        $_SESSION['message'] = "Deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete .";
    }

    header("Location: SuperAdmin.php?page=AddSocialMedia");
    exit();
}

$applicaation = selectAll('add_application');

// add new bank code....

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bank_name'])) {
    $data = [
        'bank_name' => $_POST['bank_name'],
    ];
    if (insertData('bank_names', $data)) {
        $_SESSION['message'] = "Bank name added successfully.";
    } else {
        $_SESSION['message'] = "Failed";
    }
    header("Location: SuperAdmin.php?page=AddNewBank");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_bank'])) {
    if (deleteWhere($_POST['id'], 'bank_names')) {
        $_SESSION['message'] = "Deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete .";
    }
    header("Location: SuperAdmin.php?page=AddNewBank");
    exit();
}
$bankNames = selectAll('bank_names');
