<?php
session_start();

// ✅ Correct connection line
$servername = "127.0.0.1";      
$username   = "root";         
$password   = "";                
$database   = "blood_donation_db"; 
$port       = 3306;              

$conn = mysqli_connect($servername, $username, $password, $database, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

include 'session.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo "<div class='alert alert-danger text-center'><b>Please Login First To Access Admin Portal.</b></div>";
    echo "<div class='text-center'><a href='admin_login.php' class='btn btn-primary'>Go to Login Page</a></div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage Queries | Blood Bank</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap + Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body { background:#f8f9fa; font-family:'Segoe UI', sans-serif; padding:30px; }
    h2 { color:#b71c1c; margin-bottom:20px; font-weight:bold; }
    .card { margin-bottom:30px; box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:10px; }
    th { background:#d9534f; color:white; text-align:center; }
    td { text-align:center; vertical-align:middle; }
  </style>
</head>
<body>

<div class="container">
  <h1 class="text-center mb-4"><i class="fas fa-envelope"></i> Manage Contact Queries</h1>

  <!-- All Queries -->
  <div class="card p-3">
    <h2><i class="fas fa-list"></i> All Queries</h2>
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM contact_query ORDER BY query_id DESC";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            $status = ($row['query_status']==2) ? 'Pending' : 'Resolved';
            echo "<tr>
                    <td>{$row['query_id']}</td>
                    <td>{$row['query_name']}</td>
                    <td>{$row['query_mail']}</td>
                    <td title='".htmlspecialchars($row['query_message'])."'>".substr($row['query_message'],0,50)."...</td>
                    <td>$status</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='5' class='text-center text-warning'>No queries found.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Pending Queries -->
  <div class="card p-3">
    <h2><i class="fas fa-hourglass-half"></i> Pending Queries</h2>
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM contact_query WHERE query_status=2 ORDER BY query_id DESC";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['query_id']}</td>
                    <td>{$row['query_name']}</td>
                    <td>{$row['query_mail']}</td>
                    <td>{$row['query_message']}</td>
                    <td><span class='badge badge-warning'>Pending</span></td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='5' class='text-center text-success'>No pending queries.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

  <!-- Resolved Queries -->
  <div class="card p-3">
    <h2><i class="fas fa-check-circle"></i> Resolved Queries</h2>
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $sql = "SELECT * FROM contact_query WHERE query_status!=2 ORDER BY query_id DESC";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['query_id']}</td>
                    <td>{$row['query_name']}</td>
                    <td>{$row['query_mail']}</td>
                    <td>{$row['query_message']}</td>
                    <td><span class='badge badge-success'>Resolved</span></td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='5' class='text-center text-info'>No resolved queries yet.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
