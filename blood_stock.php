<?php
include 'conn.php';

$sql = "SELECT * FROM blood_stock ORDER BY blood_group ASC";
$result = mysqli_query($conn, $sql) or die("Query unsuccessful.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blood Stock Summary</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background: #fff5f5;
      font-family: 'Segoe UI', sans-serif;
    }

    .header-box {
      background: linear-gradient(135deg, #b71c1c, #e53935);
      color: #fff;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 5px 20px rgba(0,0,0,0.2);
      margin-bottom: 30px;
    }

    .table-wrapper {
      border: 4px solid #b71c1c;
      border-radius: 15px;
      background: #fff;
      padding: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .table {
      margin-bottom: 0;
      border-collapse: separate;
      border-spacing: 0;
    }

    .table th, .table td {
      border: 2px solid #b71c1c !important;
      vertical-align: middle;
      background-color: #fff;
    }

    .table thead th {
      background: linear-gradient(to right, #b71c1c, #e53935);
      color: #fff;
      font-weight: bold;
      text-align: center;
    }

    .table-hover tbody tr:hover {
      background-color: #ffe5e5;
      box-shadow: 0 0 10px rgba(183, 28, 28, 0.3);
      transform: scale(1.01);
      transition: 0.3s;
    }

    .badge-units {
      font-size: 1rem;
      padding: 8px 12px;
      border-radius: 20px;
    }

    .btn-home {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: linear-gradient(45deg, #007bff, #0056b3);
      color: #fff;
      font-weight: bold;
      padding: 12px 25px;
      border-radius: 30px;
      text-decoration: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      transition: 0.3s;
    }

    .btn-home:hover {
      background: linear-gradient(45deg, #0056b3, #007bff);
      transform: scale(1.05);
      color: #fff;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <div class="header-box">
    <h1>🩸 Blood Stock Summary</h1>
    <p>Track available units of each blood group</p>
  </div>

  <div class="table-wrapper">
    <table class="table table-bordered table-hover text-center">
      <thead>
        <tr>
          <th>#</th>
          <th>Blood Group</th>
          <th>Units Available</th>
          <th>Last Updated</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if(mysqli_num_rows($result) > 0){
          $count = 1;
          while($row = mysqli_fetch_assoc($result)){
            $units = (int)$row['units_available'];
            $badgeClass = $units > 10 ? "badge-success" : ($units > 5 ? "badge-warning" : "badge-danger");

            echo "<tr>
                    <td>{$count}</td>
                    <td><strong>".htmlspecialchars($row['blood_group'])."</strong></td>
                    <td><span class='badge {$badgeClass} badge-units'>".htmlspecialchars($row['units_available'])." Units</span></td>
                    <td>".htmlspecialchars($row['last_updated'])."</td>
                  </tr>";
            $count++;
          }
        } else {
          echo "<tr><td colspan='4' class='text-center text-muted'>No Stock Data Found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Back to Home -->
<a href="front_page.php" class="btn-home"⬅️ Back to Home</a>

</body>
</html>
