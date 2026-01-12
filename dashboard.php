<?php
session_start();
include 'conn.php';
include 'session.php';

if (!isset($_SESSION['loggedin'])) {
  header("Location: admin_login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href=https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css>

  <style>
    body {
      font-family: Segoe UI, Arial, sans-serif;
      margin: 0;
      background: #f8f9fa;
    }

    .dashboard-header {
      background: #1a3e5c;
      color: white;
      padding: 15px 30px;
      font-size: 24px;
      font-weight: bold;
      border-bottom: 3px solid #fff;
    }

    .dashboard {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 15px;
      padding: 30px;
    }

    .tile {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 140px;
      border-radius: 10px;
      color: white;
      font-size: 18px;
      font-weight: bold;
      border: 2px solid white;
      transition: transform 0.2s ease;
      cursor: pointer;
      text-align: center;
    }

    .tile:hover {
      transform: scale(1.05);
    }

    /* Individual module colors */
    .about { background: #e53935; }
    .contact { background: #8e24aa; }
    .donate { background: #00acc1; }
    .need { background: #ff9800; }
    .camps { background: #3949ab; }
    .requests { background: #43a047; }
    .donorlist { background: #00796b; }
    .reports { background: #c62828; }
    .alerts { background: #6d4c41; } /* ✅ New color for Alerts */

    a {
      text-decoration: none;
      color: white;
    }

    /* Back to Home button */
    .back-home {
      text-align: right;
      padding: 20px 30px;
    }

    .back-home a {
      background: #007bff;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .back-home a:hover {
      background: #0056b3;
    }

    @media screen and (max-width: 768px) {
      .dashboard {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media screen and (max-width: 480px) {
      .dashboard {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <div class="dashboard-header">
    Blood Donation System – Admin Modules
  </div>

  <div class="dashboard">
    <a href="about_us.php"><div class="tile about">About Us</div></a>
    <a href="contact_us.php"><div class="tile contact">Contact Us</div></a>
    <a href="donate_blood.php"><div class="tile donate">Donate Blood</div></a>
    <a href="need_blood.php"><div class="tile need">Need Blood</div></a>

    <!-- ✅ New Modules -->
    <a href="blood_camps.php"><div class="tile camps">Blood Camps</div></a>
    <a href="blood_requests.php"><div class="tile requests">Blood Requests</div></a>
    <a href="donor_list.php"><div class="tile donorlist">Donor List</div></a>
    <a href="report_generation.php"><div class="tile reports">Reports</div></a>

    <!-- ✅ Newly added Alerts module -->
    <a href="alert.php"><div class="tile alerts">Alerts</div></a>
  </div>

  <div class="back-home">
    <a href="index1.php">← Back to Home</a>
  </div>

</body>
</html>
