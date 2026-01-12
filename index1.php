<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Blood Bank Front Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap + jQuery -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fff5f5;
    }

    .navbar-custom {
      background-color: #007bff;
      border: none;
      border-radius: 0;
    }
    .navbar-custom .navbar-brand,
    .navbar-custom .navbar-nav > li > a {
      color: #ffffff;
      font-weight: bold;
    }
    .navbar-custom .navbar-nav > li > a:hover {
      background-color: #0056b3;
      color: #ffffff;
    }

    .sidebar {
      position: fixed;
      top: 50px;
      left: 0;
      width: 220px;
      height: 100%;
      background: #8B0000;
      padding-top: 20px;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    }
    .sidebar a {
      display: block;
      color: #ffffff;
      padding: 12px 20px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .sidebar a:hover {
      background: #b71c1c;
      color: yellow;
    }

    .content {
      margin-left: 240px;
      padding: 20px;
    }
    .carousel-inner img {
      width: 100%;
      height: 550px;
      object-fit: cover;
    }

    .nav-buttons {
      display: flex;
      gap: 10px;
      margin-right: 20px;
      margin-top: 8px;
    }
    .nav-buttons a {
      padding: 8px 15px;
      background-color: #ffffff;
      color: #007bff;
      border-radius: 5px;
      font-weight: bold;
      text-decoration: none;
      border: 2px solid #ffffff;
      transition: 0.3s;
    }
    .nav-buttons a:hover {
      background-color: #ffffff;
      color: #0056b3;
      border-color: #0056b3;
    }

    /* ✅ Back to Home Button */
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

<!-- Header Navbar -->
<nav class="navbar navbar-custom">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href="index1.php">Blood Donation System</a>
    </div>
    <ul class="nav navbar-nav navbar-right">
      <li><a href="home.php">Home</a></li>
      <li><a href="contact_us.php">Contact Us</a></li>
      <li><a href="register.php">Register</a></li>
      <li><a href="login.php">Login</a></li>
    </ul>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
  <a href="about_us.php">About Us</a>         
  <a href="dashboard.php">Dashboard</a>
  <a href="need_blood.php">Need Blood</a>
  <a href="add_donor.php">Add Donor</a>
  <a href="blood_stock.php">Blood Stock</a>
  <a href="upcoming_schedule.php">Upcoming Schedule</a>
  <a href="alert.php">View Alert</a>
  <a href="history.php">History</a>
</div>

<!-- Content -->
<div class="content">
  <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
    </ol>

    <!-- Wrapper for slides -->
    <div class="carousel-inner">
      <div class="item active">
        <img src="_107317099_blooddonor976.jpg" alt="Blood Donor">
      </div>
      <div class="item">
        <img src="Blood-facts_10-illustration-graphics__canteen.png" alt="Blood Facts">
      </div>
      <div class="item">
        <img src="blood_donationcover.jpeg" alt="Blood Donation Cover">
      </div>
    </div>

    <!-- Controls -->
    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>

<!-- ✅ Back to Home Button -->
<a href="front_page.php" class="btn-home">⬅️ Back to Home</a>

</body>
</html>
