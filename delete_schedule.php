<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']);
$sql = "DELETE FROM schedules WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('🗑 Schedule deleted successfully'); window.location='upcoming_schedule.php';</script>";
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
