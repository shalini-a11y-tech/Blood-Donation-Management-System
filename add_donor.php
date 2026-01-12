<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name  = $_POST['fullname'];
  $blood = $_POST['blood'];
  $phone = $_POST['mobileno'];

  $stmt = $conn->prepare("INSERT INTO donors (fullname, blood, mobileno) VALUES (?, ?, ?)");
  if ($stmt === false) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
  }

  $stmt->bind_param("sss", $name, $blood, $phone);

  if ($stmt->execute()) {
    echo "<div style='color:green; text-align:center;'>✅ Donor added successfully!</div>";
  } else {
    echo "<div style='color:red; text-align:center;'>❌ Error: " . htmlspecialchars($stmt->error) . "</div>";
  }

  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Add Donor</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f8f9fa; }
    .content { max-width: 600px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    h1 { color: #dc3545; text-align: center; margin-bottom: 30px; }
    label { font-weight: bold; display: block; margin-top: 15px; }
    input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; }
    button { margin-top: 20px; padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #c82333; }
  </style>
</head>
<body>
<div class="content">
  <h1>Add New Donor</h1>
  <form method="POST" action="">
    <label>Full Name</label>
    <input type="text" name="fullname" required>

    <label>Blood Group</label>
    <select name="blood" required>
      <option value="">Select</option>
      <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
      <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
    </select>

    <label>Mobile Number</label>
    <input type="text" name="mobileno" required>

    <button type="submit">Add Donor</button>
  </form>
</div>
</body>
</html>
