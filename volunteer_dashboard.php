<?php
$conn = new mysqli("localhost", "root", "", "surplusfooddonation");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check for new donations
$sql = "SELECT * FROM donar WHERE notified = 0";
$result = $conn->query($sql);
$newDonation = false;

if ($result && $result->num_rows > 0) {
    $newDonation = true;

    // Mark as notified so no popup next time
    $conn->query("UPDATE donar SET notified = 1 WHERE notified = 0");
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Dashboard</title>
</head>
<body>
    <h2>Welcome, Volunteer!</h2>
    <a href="view_donations_volunteer.php">View Available Donations</a><br>

    <script>
    <?php if ($newDonation): ?>
        alert("New food donation available!");
        window.loction.href="view_donations_volunteer.php";
    <?php endif; ?>
    </script>
</body>
</html>