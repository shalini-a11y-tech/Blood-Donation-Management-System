<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $message = $_POST['message'];

  $sql = "INSERT INTO bloodbank_alerts (message) VALUES ('$message')";
  $conn->query($sql);

}
?>
