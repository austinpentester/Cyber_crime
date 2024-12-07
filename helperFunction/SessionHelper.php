<?php

include_once 'conn/conn.php';

function pwdencode($pass)
{
    $al = base64_encode($pass);
    return $al;
}


function otpgen()
{
    $o = rand(100000, 999999);
    return $o;
}


function add_session($userId, $token, $expiry, $role, $district, $ipv4, $ipv6)
{
    global $conn;
    $mysqltime = date('Y-m-d H:i:s', $expiry);
    $query = "INSERT INTO `session` (`userId`, `session_token`, `active`,`role`, `district`,`expiry`,`ipv4`,`ipv6`) VALUES ('$userId', '$token', 1,'$role','$district', '$mysqltime','$ipv4','$ipv6');";
    if (mysqli_query($conn, $query)) {
        setcookie('user', $userId, $expiry, '/');
        setcookie('token', $token, $expiry, '/');
        setcookie('district', $district, $expiry, '/');
        setcookie('role', $role, $expiry, '/');
        return 1;
    } else {
        return mysqli_error($conn);
    }
}

function verfi_session($userId, $token, $district, $role)
{
    global $conn;
    $query = "SELECT * FROM session WHERE userId='$userId' AND  session_token='$token'";
    $res = mysqli_query($conn, $query);
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        // $a = $row['upswd2'];
        if ((int) $row['active'] == 1) {
            $expiry = strtotime($row['expiry']);
            if ($expiry > time()) {
                return 1;
            } else {
                invalid_session($userId, $token, $district, $role);
                return 0;
            }
        } else {
            return 0;
        }
    } else {
        return 0;
    }
}

function invalid_session($user, $token, $district, $role)
{
    global $conn;
    $sql = "UPDATE `session` SET `active` = '0' WHERE `userId` = '$user' AND `session_token` = '$token';";
    setcookie('district', $district, time() - 3600, '/');
    setcookie('token', $token, time() - 3600, '/');
    setcookie('user', $user, time() - 3600, '/');
    setcookie('role', $role, time() - 3600, '/');

    return mysqli_query($conn, $sql);
}


function redirectToLogout()
{
    header('Location: logout.php');
    exit();
}

function superAdminAccess()
{
    if (!isset($_COOKIE['role']) || $_COOKIE['role'] !== 'super_admin') {
        redirectToLogout();
    }

    $requiredCookies = ['token', 'user', 'district', 'role'];
    foreach ($requiredCookies as $cookie) {
        if (!isset($_COOKIE[$cookie])) {
            redirectToLogout();
        }
    }

    $token = $_COOKIE['token'];
    $user = $_COOKIE['user'];
    $district = $_COOKIE['district'];
    $role = $_COOKIE['role'];

    if (!verfi_session($user, $token, $district, $role)) {
        redirectToLogout();
    }
}

function adminAccess()
{
    if (!isset($_COOKIE['role']) || $_COOKIE['role'] !== 'admin') {
        redirectToLogout();
    }

    $requiredCookies = ['token', 'user', 'district', 'role'];
    foreach ($requiredCookies as $cookie) {
        if (!isset($_COOKIE[$cookie])) {
            redirectToLogout();
        }
    }

    $token = $_COOKIE['token'];
    $user = $_COOKIE['user'];
    $district = $_COOKIE['district'];
    $role = $_COOKIE['role'];

    if (!verfi_session($user, $token, $district, $role)) {
        redirectToLogout();
    }
}

function userAccess()
{
    if (!isset($_COOKIE['role']) || $_COOKIE['role'] !== 'user') {
        redirectToLogout();
    }

    $requiredCookies = ['token', 'user', 'district', 'role'];
    foreach ($requiredCookies as $cookie) {
        if (!isset($_COOKIE[$cookie])) {
            redirectToLogout();
        }
    }

    $token = $_COOKIE['token'];
    $user = $_COOKIE['user'];
    $district = $_COOKIE['district'];
    $role = $_COOKIE['role'];

    if (!verfi_session($user, $token, $district, $role)) {
        redirectToLogout();
    }
}


function authAccess(array $allowedRoles)
{
    if (!isset($_COOKIE['role']) || !in_array($_COOKIE['role'], $allowedRoles)) {
        redirectToLogout();
    }
    $requiredCookies = ['token', 'user', 'district', 'role'];
    foreach ($requiredCookies as $cookie) {
        if (!isset($_COOKIE[$cookie])) {
            redirectToLogout();
        }
    }

    $token = $_COOKIE['token'];
    $user = $_COOKIE['user'];
    $district = $_COOKIE['district'];
    $role = $_COOKIE['role'];

    if (!verfi_session($user, $token, $district, $role)) {
        redirectToLogout();
    }
}
