<?php

include_once 'conn/conn.php';
// password hashing and encoding function

function pwdencode($pass)
{

    $al = base64_encode($pass);
    return $al;
}

// otp genrate function hear

function otpgen()
{
    $o = rand(100000, 999999);
    return $o;
}

$otp = otpgen();

// account activate function

function activate($usrname)
{
    global $conn;
    $quract = "UPDATE `register` SET `active` = '1' WHERE `register`.`uname1` = '$usrname';";
    return mysqli_query($conn, $quract);

}

// login function

// password nu eruka orgumend la user input kudukanuim

// function do_login($usrname, $passwor)
// {
//     // $hash = pwdencode($passwor);
//     $role = 'admin';
//     global $conn;
//     $query = "SELECT * FROM admin WHERE username='$usrname'";
//     $res = mysqli_query($conn, $query);
//     if (mysqli_num_rows($res) > 0) {
//         $row = mysqli_fetch_assoc($res);
//         $a = $row['password'];
//         $userId = $row['id'];
//         $district = $row['district'];
//         if ($a == $passwor) {
//             $token = pwdencode(rand(100000, 999999));
//             $expiry = time() + (86400 * 60);
//             add_session($userId, $token, $expiry, $role, $district);
//             return true;

//         } else {

//             return 0;

//         }
//     } else {
//         return 0;
//     }

// }

// cookie create source function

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

// verfi session function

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

// invalid session  or logout session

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

function do_singup($user, $email, $passwd, $cpasswd)
{

    global $conn;

    $enpass = pwdencode($passwd);
    $cenpass = pwdencode($cpasswd);
    $otp = otpgen();

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO `register` (`id`, `uname1`, `email`, `upswd1`, `upswd2`, `singup_time`, `blocked`, `active`, `otp`) VALUES (NULL, '$user', '$email', '$enpass', '$cenpass', current_timestamp(), '0', '0', '$otp');";

    if (mysqli_query($conn, $sql)) {
        return 1;

    } else {
        return 0;

    }
    mysqli_close($conn);

}