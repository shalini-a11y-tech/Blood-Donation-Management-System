<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🩸 Alert Message</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #ffe6e6, #fff5f5);
      font-family: 'Segoe UI', sans-serif;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
    }
    .header {
      text-align: center;
      color: #dc3545;
      font-size: 30px;
      font-weight: bold;
      margin-bottom: 30px;
      text-shadow: 1px 1px #f5c6cb;
    }
    .request-card {
      background: #fff;
      border-left: 6px solid #dc3545;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      padding: 20px;
      border-radius: 12px;
      margin-bottom: 20px;
      transition: 0.3s;
    }
    .request-card:hover {
      transform: scale(1.02);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .request-title {
      font-weight: bold;
      color: #dc3545;
      margin-bottom: 10px;
      font-size: 18px;
    }
    .request-details {
      font-size: 16px;
      line-height: 1.6;
      color: #333;
    }
    .request-details strong {
      color: #000;
    }
    .timestamp {
      font-size: 13px;
      color: #888;
      margin-top: 10px;
    }
    .btn-back {
      display: inline-block;
      margin-top: 30px;
      padding: 12px 20px;
      background: linear-gradient(90deg,#dc3545,#ff6f61);
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      transition: 0.3s;
    }
    .btn-back:hover {
      background: linear-gradient(90deg,#c82333,#e85c50);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">Alert Message</div>
    <?php
    $sql = "SELECT id, name, age, blood_group, phone, address, hospital, created_at 
            FROM blood_requests ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $i = 1;
        while ($row = $result->fetch_assoc()) {
            echo "<div class='request-card'>
                    <div class='request-title'>Request #{$i}</div>
                    <div class='request-details'>
                      <strong>Name:</strong> " . htmlspecialchars($row['name']) . "<br>
                      <strong>Age:</strong> " . htmlspecialchars($row['age']) . "<br>
                      <strong>Blood Group:</strong> " . htmlspecialchars($row['blood_group']) . "<br>
                      <strong>Hospital:</strong> " . htmlspecialchars($row['hospital']) . "<br>
                      <strong>Address:</strong> " . htmlspecialchars($row['address']) . "<br>
                      <strong>Phone:</strong> " . htmlspecialchars($row['phone']) . "
                    </div>
                    <div class='timestamp'>Submitted on: " . $row['created_at'] . "</div>
                  </div>";
            $i++;
        }
    } else {
        echo "<p class='text-center'>No blood requests found.</p>";
    }

    $conn->close();
    ?>
    <div class="text-center">
      <a href="need_blood.php" class="btn-back">⬅ Back to Form</a>
    </div>
  </div>
</body>
</html>
