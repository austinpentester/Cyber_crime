<?php
$recordId = isset($_GET['record_id'])  ? $_GET['record_id'] : '';

/// beneficiaryRequest handling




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


$beneficiaryRequests = selectWhere('beneficiary_request', ['record_id' => $recordId]) ?? null;
$paymentModes = selectAll('payment_mode');


// social media request handling

if (isset($_POST['socialMediaRequest'])) {
    $form = $_POST;
    unset($form['socialMediaRequest']);
    if (insertData('socilmedia_request', $form)) {
        $_SESSION['message'] = 'Request Added Sucessfully';
        $_SESSION['type'] = 'danger';
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}


function selectSocialRequest($recordId, $conn)
{
    $sql = "SELECT socilmedia_request.id, add_application.social_media, socilmedia_request.application_id FROM socilmedia_request 
            INNER JOIN add_application 
            ON socilmedia_request.application_id = add_application.id 
            WHERE record_id = '$recordId'";

    $result = mysqli_query($conn, $sql);
    $data = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}

$socialRequestes = selectSocialRequest($recordId, $conn);


if (isset($_POST['social_media_request_delete'])) {
    if (deleteData('socilmedia_request', $_POST['social_media_request_delete'])) {
        $_SESSION['message'] = 'Deleted Sucessfully';
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}


// account freeze Request code section

$bankRequests = bankRequest($recordId);



// On Track Checkbox handle

$onTrackState = selectWhere('track_request', ['record_id' => $recordId]);

$trackBeneficiary = 0;
$trackBank = 0;
$trackSocialMedia = 0;

if ($onTrackState) {
    if ($onTrackState[0]['track_beneficiary'] == '0') {
        $trackBeneficiary = 0;
    } else {
        $trackBeneficiary = 1;
    }

    if ($onTrackState[0]['track_bank'] == '0') {
        $trackBank = 0;
    } else {
        $trackBank = 1;
    }

    if ($onTrackState[0]['track_socialMedia'] == '0') {
        $trackSocialMedia = 0;
    } else {
        $trackSocialMedia = 1;
    }
}
