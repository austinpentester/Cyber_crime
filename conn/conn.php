<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "cyber_crime";

// Create connection
$conn = mysqli_connect($servername, $username, $password,$database);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// $servername = "localhost";
// $username = "id22268244_root";
// $password = "Admin@123";
// $database = "id22268244_cyber_crime";

// // Create connection
// $conn = mysqli_connect($servername, $username, $password,$database);

// // Check connection
// if (!$conn) {
//   die("Connection failed: " . mysqli_connect_error());
// }


?>