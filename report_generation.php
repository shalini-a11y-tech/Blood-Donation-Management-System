<?php
include 'conn.php';
include 'session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Report Generation | Blood Bank</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap + FontAwesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body { background: #f5f6f7; font-family: 'Segoe UI', sans-serif; }
    .page-header {
      background: linear-gradient(135deg,#c62828,#e53935);
      color:#fff; padding:30px; border-radius:8px; text-align:center;
      margin-bottom:30px; box-shadow:0 5px 20px rgba(0,0,0,0.2);
    }
    .page-header h1 { font-weight:700; }
    .card {
      border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .card:hover { transform: translateY(-5px); }
    .card h3 { color:#c62828; font-weight:600; }
    .btn-primary {
      background: linear-gradient(45deg,#1976d2,#0d47a1);
      border:none; border-radius:25px; padding:10px 20px;
      transition:0.3s;
    }
    .btn-primary:hover { transform:scale(1.05); }
    /* Back to Home button */
    .btn-home {
      background: linear-gradient(45deg, #007bff, #0056b3);
      color: #fff; font-weight: bold; border-radius: 30px;
      padding: 12px 25px; transition: 0.3s;
      position: fixed; bottom: 20px; right: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      text-decoration: none;
    }
    .btn-home:hover {
      background: linear-gradient(45deg, #0056b3, #007bff);
      transform: scale(1.05); color: #fff;
    }
  </style>
</head>
<body>
<?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin']===true): ?>

  <div class="container mt-4">
    <!-- Page Header -->
    <div class="page-header">
      <h1><i class="fas fa-chart-line"></i> Report Generation</h1>
      <p class="lead">Quick overview of blood bank statistics</p>
    </div>

    <!-- Donors Report -->
    <div class="card p-4 mb-4">
      <h3><i class="fas fa-users"></i> Donors Report</h3>
      <?php
      $sql = "SELECT COUNT(*) AS total FROM donor1"; // ✅ use donor1 table
      $res = mysqli_query($conn, $sql);
      $donors = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res)['total'] : 0;
      ?>
      <p class="mt-2">👥 Total Donors Registered: <b><?php echo $donors; ?></b></p>
      <a href="donor_management.php" class="btn btn-primary mt-2">
        <i class="fas fa-list"></i> View Donor List
      </a>
    </div>

    <!-- You can add more reports here (Blood Requests, Camps, etc.) -->
  </div>

  <!-- ✅ Back to Home Button -->
  <a href="dashboard.php" class="btn-home">
   ⬅️ Back to Home
  </a>

<?php else: ?>
  <div class="alert alert-danger text-center mt-5">
    <i class="fas fa-lock"></i> Please Login First To Access Admin Portal.
  </div>
  <div class="text-center mt-3">
    <a href="login.php" class="btn btn-primary">Go to Login Page</a>
  </div>
<?php endif; ?>
</body>
</html>
