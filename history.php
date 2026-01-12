<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Donor History</title>
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #fff5f5;
      margin: 0;
    }
    header, footer {
      background: linear-gradient(135deg, #ff4b2b, #dc3545);
      color: #fff;
      text-align: center;
      padding: 20px;
      font-size: 22px;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .container {
      width: 90%;
      max-width: 900px;
      margin: 40px auto;
    }
    h2 {
      color: #dc3545;
      text-align: center;
      margin-bottom: 25px;
      font-size: 26px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border: 1px solid #eee;
      text-align: center;
      font-size: 15px;
    }
    th {
      background: #dc3545;
      color: #fff;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    tr:nth-child(even) { background: #fdf2f2; }
    tr:hover { background: #ffe5e5; transition: 0.3s; }
    td:hover { background: #ffcccc; transition: 0.3s; }
    footer p {
      margin: 0;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <header>❤️ Blood Donation Dashboard</header>
  <div class="container">
    <h2>📜 Donor History</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Blood Group</th>
        <th>Mobile</th>
        <th>Submitted At</th>
      </tr>
      <?php
      $res = $conn->query("SELECT id, fullname, blood, mobileno, created_at FROM donors ORDER BY id ASC");
      if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
          echo "<tr>
            <td>" . htmlspecialchars($row['id']) . "</td>
            <td>" . htmlspecialchars($row['fullname']) . "</td>
            <td>" . htmlspecialchars($row['blood']) . "</td>
            <td>" . htmlspecialchars($row['mobileno']) . "</td>
            <td>" . htmlspecialchars($row['created_at']) . "</td>
          </tr>";
        }
      } else {
        echo "<tr><td colspan='5'>No donor history found.</td></tr>";
      }
      ?>
    </table>
  </div>
  <footer><p>&copy; 2025 Blood Donation Dashboard | Designed with ❤️ in Red Theme</p></footer>
</body>
</html>
