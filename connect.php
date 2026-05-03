<?php
$host = "localhost";
$user = "root";
$password = ""; // Default XAMPP password
$database = "surplusfooddonation"; // Updated database name

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
