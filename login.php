<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "surplusfooddonation";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Get NGO from DB
    $sql = "SELECT * FROM ngo_registration WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Login success
            $_SESSION['ngo_email'] = $row['email'];
            header("Location: ngo_dashboard.php");
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "NGO not found!";
    }
}
$conn->close();
?>