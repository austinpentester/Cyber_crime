<?php

include_once './helperFunction/SessionHelper.php';
// it's used to delte all session value
session_start();
$_SESSION = array();
session_destroy();



// Clear user cookies
if (isset($_COOKIE)) {
    $user = $_COOKIE['user'];
    $token = $_COOKIE['token'];
    $district = $_COOKIE['district'];
    $role = $_COOKIE['role'];
    if ($_COOKIE['role'] === 'user') {
        setcookie('username', $user, time() - 3600, '/');
        if (invalid_session($user, $token, $district, $role)) {
            header('Location: login.php');
            exit();
        }
    } else if ($_COOKIE['role'] === 'admin') {
        if (invalid_session($user, $token, $district, $role)) {
            header('Location: Admin_login.php');
            exit();
        }
    } else if ($_COOKIE['role'] === 'super_admin') {
        if (invalid_session($user, $token, $district, $role)) {
            header('Location: Super_Admin_login.php');
            exit();
        }
    }
    header('Location: login.php');
    exit();
}
