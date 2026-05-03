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

// Get only available donations
$sql = "SELECT * FROM donar WHERE status = 'Available'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Donations</title>
</head>
<body>
    <h2>Available Food Donations</h2>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Address</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>Date</th>
            <th>Time</th>
            <th>Action</th>
        </tr>

        <?php
        // Insert the while loop here inside the table
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['phone'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['address'] . "</td>";
            echo "<td>" . $row['type'] . "</td>";
            echo "<td>" . $row['quantity'] . "</td>";
            echo "<td>" . $row['preferred_date'] . "</td>";
            echo "<td>" . $row['preferred_time'] . "</td>";
            echo "<td><a href='pickup_donation.php?id=" . $row['id'] . "'>Pick Up</a></td>";
            echo "</tr>";
        }
        ?>

    </table>
</body>
</html>