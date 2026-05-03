<?php
// Database connection variables
$servername = "localhost";
$username = "root";
$password = ""; // default XAMPP password is empty
$dbname = "surplusfooddonation";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collecting form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$type = $_POST['type'];
$quantity = $_POST['quantity'];
$preferred_date = $_POST['preferred_date'];
$preferred_time = $_POST['preferred_time'];

// SQL to insert data
$sql = "INSERT INTO donar(name, phone, email, address, type, quantity, preferred_date, preferred_time)
        VALUES ('$name', '$phone', '$email', '$address', '$type', '$quantity', '$preferred_date', '$preferred_time')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Thank you, $name! Your donation has been recorded successfully.</h2>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
