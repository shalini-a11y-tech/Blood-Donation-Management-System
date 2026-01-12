<?php include 'conn.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Live Blood Report</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #eef; margin: 0; padding: 0; }
    header { background: navy; color: white; padding: 20px; text-align: center; }
    section { padding: 30px; max-width: 1000px; margin: auto; }
    h2 { color: #333; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 10px #ccc; margin-bottom: 40px; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    th { background: navy; color: white; }
  </style>
</head>
<body>
  <header>
    <h1>📊 Live Blood Report</h1>
  </header>
  <section>

    <!-- Blood Group Summary -->
    <h2>Blood Donation Summary</h2>
    <table>
      <tr>
        <th>Blood Group</th>
        <th>Total Donors</th>
        <th>Last Registered</th>
      </tr>
      <?php
        $summary_query = "
          SELECT blood_group, COUNT(*) AS total, MAX(registered_at) AS last_donation 
          FROM donors 
          GROUP BY blood_group
        ";
        $summary_result = $conn->query($summary_query);
        if ($summary_result && $summary_result->num_rows > 0) {
          while ($row = $summary_result->fetch_assoc()) {
            $formatted_date = date("d M Y, h:i A", strtotime($row['last_donation']));
            echo "<tr>
                    <td>{$row['blood_group']}</td>
                    <td>{$row['total']}</td>
                    <td>{$formatted_date}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='3'>No donor data available.</td></tr>";
        }
      ?>
    </table>

    <!-- Full Donor List -->
    <h2>All Donors (Latest First)</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Blood Group</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Address</th>
        <th>Registered At</th>
      </tr>
      <?php
        $list_query = "SELECT * FROM donors ORDER BY registered_at DESC";
        $list_result = $conn->query($list_query);
        if ($list_result && $list_result->num_rows > 0) {
          while ($row = $list_result->fetch_assoc()) {
            $formatted_date = date("d M Y, h:i A", strtotime($row['registered_at']));
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['blood_group']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['address']}</td>
                    <td>{$formatted_date}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='7'>No donors found.</td></tr>";
        }
      ?>
    </table>

  </section>
</body>
</html>
