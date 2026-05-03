<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "surplusfooddonation";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Correct SQL query
$sql = "SELECT id, Name, phone, email, address, type, quantity, preferred_date, preferred_time FROM donar";
$result = $conn->query($sql);

if ($result === false) {
    echo "SQL Error: " . $conn->error;
} elseif ($result->num_rows > 0) {
    echo "<table border='1'>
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
    </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Name'] . "</td>";
        echo "<td>" . $row['phone'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['address'] . "</td>";
        echo "<td>" . $row['type'] . "</td>";
        echo "<td>" . $row['quantity'] . "</td>";
        echo "<td>" . $row['preferred_date'] . "</td>";
        echo "<td>" . $row['preferred_time'] . "</td>";

        // Use ID for Pick Up link
        echo "<td><a href='pickup_donation.php?id=" . $row['id'] . "'>Pick Up</a></td>";

        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No donations found";
}

$conn->close();
?>