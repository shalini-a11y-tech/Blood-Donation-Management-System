<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST['name'] ?? '');
    $blood    = trim($_POST['bloodGroup'] ?? '');
    $age      = (int)($_POST['age'] ?? 0);
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $hospital = trim($_POST['hospital'] ?? '');

    if ($name && $blood && $age > 0 && $phone && $address && $hospital) {
        $sql = "INSERT INTO blood_requests (name, blood_group, age, phone, address, hospital) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssisss", $name, $blood, $age, $phone, $address, $hospital);
            if ($stmt->execute()) {
                $success = "✅ Request submitted successfully! <a href='alert.php' class='text-decoration-underline'>View Alerts</a>";
            } else {
                $error = "Execute failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Prepare failed: " . $conn->error;
        }
    } else {
        $error = "❌ Please fill all fields correctly.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Need Blood Request Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #ffe6e6, #fff5f5);
      font-family: 'Segoe UI', sans-serif;
    }
    .form-card {
      max-width: 600px;
      margin: 60px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      padding: 30px;
    }
    h2 {
      text-align: center;
      color: #dc3545;
      font-weight: bold;
      margin-bottom: 25px;
      text-shadow: 1px 1px #f5c6cb;
    }
    label {
      font-weight: 600;
      color: #333;
    }
    input, select {
      border-radius: 8px;
      font-size: 15px;
    }
    input:focus, select:focus {
      border-color: #dc3545;
      box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.25);
    }
    .btn-submit {
      background: linear-gradient(90deg,#dc3545,#ff6f61);
      border: none;
      color: #fff;
      font-weight: bold;
      font-size: 16px;
      padding: 12px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .btn-submit:hover {
      background: linear-gradient(90deg,#c82333,#e85c50);
    }
    .alert {
      font-size: 15px;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <div class="form-card">
    <h2>🎉 Need Blood Request 🎉</h2>

    <?php if ($success): ?>
      <div class="alert alert-success text-center"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label>Patient Name:</label>
        <input name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Age:</label>
        <input type="number" name="age" class="form-control" min="1" max="120" required>
      </div>
      <div class="mb-3">
        <label>Blood Group:</label>
        <select name="bloodGroup" class="form-control" required>
          <option value="">-- Select Blood Group --</option>
          <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
          <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Hospital Name:</label>
        <input name="hospital" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Address/Location:</label>
        <input name="address" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Phone Number:</label>
        <input name="phone" class="form-control" pattern="[0-9]{10}" placeholder="e.g., 9876543210" required>
        <small class="text-muted">Format: 10 digits only (No spaces or dashes)</small>
      </div>
      <button type="submit" class="btn btn-submit w-100">📲 Submit Request</button>
    </form>
  </div>
</body>
</html>
