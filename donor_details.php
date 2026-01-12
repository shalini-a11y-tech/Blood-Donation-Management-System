<?php
include 'conn.php'; // Database connection

$sql = "SELECT * FROM donor_details ORDER BY donor_id ASC";
$result = mysqli_query($conn, $sql) or die("Query unsuccessful.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donor Details</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & FontAwesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body { background:#f8f9fa; font-family:'Segoe UI', sans-serif; }
    .gradient-header {
      background: linear-gradient(90deg, #e74c3c, #ff7675);
      color: white; padding: 20px; border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      text-align:center;
      margin-bottom:20px;
    }
    table {
      background:#fff;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
    }
    th {
      background:#e74c3c;
      color:#fff;
      text-align:center;
    }
    td {
      text-align:center;
      vertical-align:middle;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <h1 class="gradient-header">🩸 Donor Details</h1>

  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Donor Name</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Blood Group</th>
        <th>Mobile Number</th>
        <th>Address</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if(mysqli_num_rows($result) > 0){
        $count = 1; // numbering start
        while($row = mysqli_fetch_assoc($result)){
          echo "<tr>
                  <td>{$count}</td>
                  <td>{$row['donor_name']}</td>
                  <td>{$row['donor_age']}</td>
                  <td>{$row['donor_gender']}</td>
                  <td><span class='badge badge-danger'>{$row['donor_blood_group']}</span></td>
                  <td>{$row['donor_number']}</td>
                  <td>{$row['donor_address']}</td>
                </tr>";
          $count++;
        }
      } else {
        echo "<tr><td colspan='7' class='text-center text-muted'>No Donors Found</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
