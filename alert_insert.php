<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $message = $_POST['message'];

  if (!empty($message)) {
    $sql = "INSERT INTO bloodbank_alerts (message) VALUES ('$message')";
    if ($conn->query($sql)) {
      echo "<p style='color:green;font-weight:bold;'>✅ Alert sent successfully!</p>";
      echo "<a href='alert_form.php'>Back</a>";
    } else {
      echo "❌ Error: " . $conn->error;
    }
  } else {
    echo "⚠️ Message cannot be empty.";
  }
}
?>
