<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");
if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Blood Requests</title>
  <link rel="stylesheet" href=https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css>
  <style>
    body {
      background: #fff5f5;
      font-family: 'Segoe UI', Arial, sans-serif;
    }
    h2 {
      text-align: center;
      margin: 30px 0;
      color: #fff;
      font-weight: bold;
      background: linear-gradient(135deg, #c62828, #e53935);
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .form-inline {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      margin-bottom: 30px;
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .form-control {
      border-radius: 8px;
      box-shadow: none;
    }
    .btn-danger {
      background: #c62828;
      border: none;
      padding: 10px 20px;
      font-weight: bold;
      border-radius: 8px;
    }
    .btn-danger:hover {
      background: #b71c1c;
    }
    .msg {
      text-align: center;
      font-weight: bold;
      margin-bottom: 15px;
    }
    table {
      background: #fff;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 12px;
      overflow: hidden;
    }
    th {
      background: linear-gradient(to right, #c62828, #e53935);
      color: white;
      text-align: center;
      font-weight: bold;
      border: 2px solid #c62828;
    }
    td {
      text-align: center;
      border: 2px solid #f1f1f1;
      vertical-align: middle;
    }
    .table-hover tbody tr:hover {
      background-color: #ffe5e5;
      transition: 0.3s;
    }
    .badge-group {
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: bold;
    }
    .badge-A, .badge-B, .badge-O, .badge-AB {
      background-color: #fdd835;
      color: #000;
    }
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
  <h2>🩸 Blood Requests</h2>

  <!-- Add Request Form -->
  <form action="" method="POST" class="form-inline">
    <input type="text" name="patient_name" class="form-control" placeholder="Patient Name" required>

    <select name="blood_group" class="form-control" required>
      <option value="" disabled selected>Select Blood Group</option>
      <option value="A+">A+</option>
      <option value="A−">A−</option>
      <option value="B+">B+</option>
      <option value="B−">B−</option>
      <option value="O+">O+</option>
      <option value="O−">O−</option>
      <option value="AB+">AB+</option>
      <option value="AB−">AB−</option>
    </select>

    <select name="hospital" class="form-control" required>
      <option value="" disabled selected>Select Hospital</option>
      <option value="Apollo Hospital, Electronic City">Apollo Hospital, Electronic City</option>
      <option value="Narayana Health City">Narayana Health City</option>
      <option value="Sparsh Hospital">Sparsh Hospital</option>
      <option value="Vimalalaya Hospital">Vimalalaya Hospital</option>
      <option value="Motherhood Hospital">Motherhood Hospital</option>
      <option value="Sanjeevini Hospital">Sanjeevini Hospital</option>
      <option value="Ramkrishna Hospital">Ramkrishna Hospital</option>
      <option value="Sagar Hospitals">Sagar Hospitals</option>
      <option value="Fortis Hospital">Fortis Hospital</option>
      <option value="ESI Hospital">ESI Hospital</option>
    </select>

    <button type="submit" class="btn btn-danger">➕ Add Request</button>
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patient  = trim($_POST['patient_name']);
    $group    = trim($_POST['blood_group']);
    $hospital = trim($_POST['hospital']);

    if ($patient !== '' && $group !== '' && $hospital !== '') {
      $stmt = $conn->prepare("INSERT INTO blood_requests (patient_name, blood_group, hospital) VALUES (?, ?, ?)");
      if ($stmt) {
        $stmt->bind_param("sss", $patient, $group, $hospital);
        if ($stmt->execute()) {
          echo "<div class='msg' style='color:green;'>✅ Request added successfully!</div>";
        } else {
          echo "<div class='msg' style='color:red;'>❌ Insert failed: " . htmlspecialchars($stmt->error) . "</div>";
        }
        $stmt->close();
      } else {
        echo "<div class='msg' style='color:red;'>❌ Prepare failed: " . htmlspecialchars($conn->error) . "</div>";
      }
    } else {
      echo "<div class='msg' style='color:red;'>⚠️ All fields are required.</div>";
    }
  }

  $query = "SELECT patient_name, blood_group, hospital FROM blood_requests ORDER BY id ASC";
  $res = $conn->query($query);

  if ($res) {
    echo "<table class='table table-bordered table-hover'>";
    echo "<thead><tr><th>Patient</th><th>Blood Group</th><th>Hospital</th></tr></thead><tbody>";
    if ($res->num_rows > 0) {
      while ($row = $res->fetch_assoc()) {
        $group = htmlspecialchars($row['blood_group']);
        $badgeClass = strpos($group, 'A') !== false ? 'badge-A' :
                      (strpos($group, 'B') !== false ? 'badge-B' :
                      (strpos($group, 'O') !== false ? 'badge-O' : 'badge-AB'));

        echo "<tr>
                <td>" . htmlspecialchars($row['patient_name']) . "</td>
                <td><span class='badge badge-group {$badgeClass}'>" . $group . "</span></td>
                <td>" . htmlspecialchars($row['hospital']) . "</td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='3'>No requests found.</td></tr>";
    }
    echo "</tbody></table>";
    $res->free();
  } else {
    echo "<div class='msg' style='color:red;'>❌ SQL Error: " . htmlspecialchars($conn->error) . "</div>";
  }

  $conn->close();
  ?>

  <!-- ✅ Back to Home Button -->
  <a href="dashboard.php" class="btn-home">⬅️ Back to Home</a>

</body>
</html>
