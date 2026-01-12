<?php
session_start();
include 'conn.php';
include 'session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blood Donation Management System</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f0f0f0;
    }

    .dashboard {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 15px;
      padding: 20px;
    }

    .profile-header {
      background: #1a3e5c;
      color: white;
      display: flex;
      align-items: center;
      padding: 10px 20px;
      border-bottom: 3px solid #fff;
    }

    .profile-header img {
      border-radius: 50%;
      height: 80px;
      width: 80px;
      margin-right: 20px;
      border: 2px solid white;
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
    .about { background: #e53935; }          /* Red */
    .contact { background: #8e24aa; }        /* Purple */
    .donate { background: #00acc1; }         /* Cyan */
    .need { background: #ff9800; }           /* Orange */
    .queries { background: #43a047; }        /* Green */
    .pages { background: #3949ab; }          /* Indigo */
    .admin { background: #5e35b1; }          /* Deep Purple */
    .donorlist { background: #00796b; }      /* Teal */
    .reports { background: #c62828; }        /* Deep Red */

    a {
      text-decoration: none;
      color: white;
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

  <div class="profile-header">
    <img src="image/blood_drop_logo.jpg" alt="Profile Photo">
    <h2>Welcome To Blood Donation Management System</h2>
  </div>

  <div class="dashboard">
    <a href="about_us.php"><div class="tile about">About Us</div></a>
    <a href="contact_us.php"><div class="tile contact">Contact Us</div></a>
    <a href="donate_blood.php"><div class="tile donate">Donate Blood</div></a>
    <a href="need_blood.php"><div class="tile need">Need Blood</div></a>
    <a href="query.php"><div class="tile queries">Manage Queries</div></a>
    <a href="pages.php"><div class="tile pages">Manage Pages</div></a>
    <a href="dashboard.php"><div class="tile admin">Admin Dashboard</div></a>
    <a href="donor_list.php"><div class="tile donorlist">Donor List</div></a>
    <a href="report_generation.php"><div class="tile reports">Reports</div></a>
  </div>

</body>
</html>
