<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "surplusfooddonation");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the donation ID from the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Update the status of the donation
    $sql = "UPDATE donar SET status = 'Picked' WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Donation marked as picked!');
                window.location.href = 'view_donations_volunteer.php';
              </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>