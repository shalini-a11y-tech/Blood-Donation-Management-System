<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blood_donation_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$id = $_GET['id'];
$delete = "DELETE FROM users WHERE id = $id";

if ($conn->query($delete) === TRUE) {
    echo "<script>alert('🗑 User deleted successfully'); window.location='user_history.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
