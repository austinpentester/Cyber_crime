<?php
// $servername = "localhost";
// $username = "root";
// $password = "";
// $database = "cyber_crime";

$servername = "127.0.0.1";
$username = "root";
$password = "Password1";
$database = "cyber_crime";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
