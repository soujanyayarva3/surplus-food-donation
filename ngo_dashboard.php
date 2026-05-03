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

    // Mark donations as notified
    $conn->query("UPDATE donar SET notified = 1 WHERE notified = 0");
}

$conn->close();

// Start session and check login (if login system is added)
session_start();
// Example: if (!isset($_SESSION['ngo_logged_in'])) { header("Location: ngo_login.php"); exit(); }
?>

<!DOCTYPE html>
<html>
<head>
    <title>NGO Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Welcome NGO Member</h2>
    <a href="view_donations.php">View Food Donations</a><br>
<a href="logout.php">Logout</a>
<script>
<?php if ($newDonation): ?>
    alert("New food donation available!");
<?php endif; ?>
</script>
</body>
</html>