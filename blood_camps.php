<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Blood Donation Camps</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Arial, sans-serif;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #d32f2f;
      font-weight: bold;
    }
    .form-inline {
      display: flex;
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 20px;
    }
    .btn-danger {
      background-color: #d32f2f;
      border: none;
    }
    .btn-danger:hover {
      background-color: #b71c1c;
    }
    .success-msg {
      text-align: center;
      font-weight: bold;
      color: green;
      margin-bottom: 20px;
    }
    .camp-table {
      background: white;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    th {
      background: #d32f2f;
      color: white;
      text-align: center;
    }
    td {
      text-align: center;
    }
    /* Back to Home button */
    .btn-home {
      background: linear-gradient(45deg, #007bff, #0056b3);
      color: #fff;
      font-weight: bold;
      border-radius: 30px;
      padding: 12px 25px;
      transition: 0.3s;
      position: fixed;
      bottom: 20px;
      right: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      text-decoration: none;
    }
    .btn-home:hover {
      background: linear-gradient(45deg, #0056b3, #007bff);
      transform: scale(1.05);
      color: #fff;
    }
  </style>
</head>
<body class="container" style="margin-top:40px;">
  <h2>🏥 Upcoming Blood Donation Camps</h2>

  <!-- Camp Form -->
  <form action="" method="POST" class="form-inline">
    <!-- Camp Name Dropdown -->
    <select name="camp_name" class="form-control" required>
      <option value="" disabled selected>Select Camp Name</option>
      <option value="Apollo Blood Donation Camp">Apollo Blood Donation Camp</option>
      <option value="Narayana Health Blood Drive">Narayana Health Blood Drive</option>
      <option value="Sparsh Hospital Blood Camp">Sparsh Hospital Blood Camp</option>
      <option value="Vimalalaya Blood Donation Camp">Vimalalaya Blood Donation Camp</option>
      <option value="Motherhood Hospital Blood Drive">Motherhood Hospital Blood Drive</option>
      <option value="Sanjeevini Blood Donation Camp">Sanjeevini Blood Donation Camp</option>
      <option value="Ramkrishna Hospital Blood Drive">Ramkrishna Hospital Blood Drive</option>
      <option value="Sagar Hospitals Blood Camp">Sagar Hospitals Blood Camp</option>
      <option value="Fortis Hospital Blood Drive">Fortis Hospital Blood Drive</option>
      <option value="ESI Hospital Blood Donation Camp">ESI Hospital Blood Donation Camp</option>
    </select>

    <!-- Date -->
    <input type="date" name="camp_date" class="form-control" required>

    <!-- Location Dropdown -->
    <select name="location" class="form-control" required>
      <option value="" disabled selected>Select Location</option>
      <option value="Electronic City Phase 1">Electronic City Phase 1</option>
      <option value="Electronic City Phase 2">Electronic City Phase 2</option>
      <option value="Hosur Road">Hosur Road</option>
      <option value="Bommasandra">Bommasandra</option>
      <option value="Hebbagodi">Hebbagodi</option>
      <option value="Neeladri Road">Neeladri Road</option>
      <option value="Konappana Agrahara">Konappana Agrahara</option>
      <option value="Doddathoguru">Doddathoguru</option>
      <option value="Heelalige">Heelalige</option>
      <option value="Singasandra">Singasandra</option>
    </select>

    <button type="submit" class="btn btn-danger">➕ Add Camp</button>
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $camp = $conn->real_escape_string($_POST['camp_name']);
    $date = $conn->real_escape_string($_POST['camp_date']);
    $loc  = $conn->real_escape_string($_POST['location']);
    $sql = "INSERT INTO blood_camps (camp_name, camp_date, location) VALUES ('$camp', '$date', '$loc')";
    if ($conn->query($sql)) {
      echo "<div class='success-msg'>✅ Camp added successfully!</div>";
    } else {
      echo "<div class='success-msg' style='color:red;'>❌ Error: " . $conn->error . "</div>";
    }
  }

  $res = $conn->query("SELECT * FROM blood_camps ORDER BY camp_date ASC");
  echo "<table class='table table-bordered table-striped camp-table'>";
  echo "<tr><th>Camp Name</th><th>Date</th><th>Location</th></tr>";
  if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
      echo "<tr><td>" . htmlspecialchars($row['camp_name']) . "</td><td>" . htmlspecialchars($row['camp_date']) . "</td><td>" . htmlspecialchars($row['location']) . "</td></tr>";
    }
  } else {
    echo "<tr><td colspan='3'>No camps scheduled yet.</td></tr>";
  }
  echo "</table>";
  ?>

  <!-- ✅ Back to Home Button -->
  <a href="dashboard.php" class="btn-home">
    ⬅️ Back to Home
  </a>

</body>
</html>
