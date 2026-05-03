<?php
// Database connection
$servername = "localhost"; // or your server name
$username = "root"; // default username for XAMPP/MAMP
$password = ""; // default password for XAMPP/MAMP
$dbname = "surplusfooddonation"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from form
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip = $_POST['zip'];

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert data into the database
    $sql = "INSERT INTO ngo_registration (name, phone, email, password, address, city, state, zip)
            VALUES ('$name', '$phone', '$email', '$hashed_password', '$address', '$city', '$state', '$zip')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
        // Optionally, redirect to the login page
        // header("Location: login.html");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}
?>
