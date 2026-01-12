<?php
session_start();
include 'conn.php';
include 'session.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
  echo "<div class='alert alert-danger text-center'><b>Please Login First To Access Admin Portal.</b></div>";
  echo "<div class='text-center'><form method='post' action='login.php'>
        <button class='btn btn-primary' name='submit' type='submit'>Go to Login Page</button>
        </form></div>";
  exit;
}

$sql = "SELECT * FROM contact_query ORDER BY query_id ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>All Contact Queries</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

  <style>
    body {
      background: linear-gradient(to right, #ff4e50, #f9d423);
      font-family: "Segoe UI", sans-serif;
      padding: 40px;
    }
    .table-box {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #d9534f;
      font-weight: bold;
    }
    th {
      background-color: #d9534f;
      color: white;
      text-align: center;
    }
    td {
      text-align: center;
      vertical-align: middle;
    }
    tr:hover {
      background-color: #fff3cd;
    }
  </style>
</head>
<body>

<div class="table-box">
  <h2>All Contact Queries</h2>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>S.No.</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $serial = 1;
      if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo "<tr>
                  <td>{$serial}</td>
                  <td>{$row['query_name']}</td>
                  <td>".($row['query_mail'] ?? 'N/A')."</td>
                  <td>{$row['query_message']}</td>
                  <td>".($row['query_status']==2 ? 'Pending' : 'Resolved')."</td>
                </tr>";
          $serial++;
        }
      } else {
        echo "<tr><td colspan='5'>No queries found.</td></tr>";
        if (!$result) {
          echo "<tr><td colspan='5' class='text-danger'>Error: ".mysqli_error($conn)."</td></tr>";
        }
      }
      ?>
    </tbody>
  </table>
</div>

</body>
</html>
