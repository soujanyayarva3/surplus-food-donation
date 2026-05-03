<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "surplusfooddonation";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect data from form
$name = $_POST['name'];
$phone = $_POST['number'];
$email = $_POST['email'];
$password = $_POST['password'];
$address = $_POST['address'];
$language_known = isset($_POST['language']) ? implode(", ", $_POST['language']) : '';
$driving_license = $_POST['license'];

// Insert into DB
$sql = "INSERT INTO volunteer_users (name, phone, email, password, address, language_known, driving_license)
        VALUES ('$name', '$phone', '$email', '$password', '$address', '$language_known', '$driving_license')";

if ($conn->query($sql) === TRUE) {
    // Redirect only if insert successful
    header("Location: volunteer_dashboard.php");
    exit();
} else {
    // Show error only if insertion failed
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>