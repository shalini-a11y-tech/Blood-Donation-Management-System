<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome to the Blood Donation System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap + Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }

    /* Navbar */
    .navbar {
      background: #b30000;
    }
    .navbar a {
      color: #fff !important;
      font-weight: 500;
    }
    .navbar a:hover {
      color: #ffd6d6 !important;
    }

    /* Banner */
    .banner {
      background: linear-gradient(120deg, #ff4d4f, #b30000);
      height: 400px;
      position: relative;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .banner::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.3);
    }
    .banner-content {
      position: relative;
      z-index: 2;
    }
    .banner h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .banner p {
      font-size: 1.2rem;
    }
    .btn-custom {
      margin-top: 20px;
      padding: 12px 25px;
      font-size: 1.1rem;
      border-radius: 8px;
      transition: 0.3s;
    }
    .btn-custom:hover {
      transform: scale(1.05);
    }

    /* Feature Cards */
    .features {
      padding: 50px 20px;
      text-align: center;
    }
    .feature-card {
      background: #fff;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .feature-card i {
      font-size: 40px;
      color: #b30000;
      margin-bottom: 15px;
    }

    /* Footer */
    footer {
      background: #343a40;
      color: #ccc;
      padding: 30px 0;
      margin-top: 40px;
    }
    footer a {
      color: #ddd;
    }
    footer a:hover {
      color: #fff;
      text-decoration: none;
    }
  </style>
</head>
<body>

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg">
  <a class="navbar-brand text-white" href="#">Blood Donation System</a>
  <div class="ml-auto">
    <a href="front_page.php" class="nav-link d-inline">Home</a>
    <a href="user_register.php" class="nav-link d-inline">User Registration</a>
    <a href="add_donor.php" class="nav-link d-inline">Donor Registration</a>
    <a href="user_history.php" class="nav-link d-inline">User History</a>
  </div>
</nav>

<!-- ✅ Banner Section -->
<div class="banner">
  <div class="banner-content">
    <h1><i class="fas fa-hand-holding-medical"></i> Welcome To Blood Donation System</h1>
    <p>Empowering new donors with knowledge and purpose</p>
    <a href="index1.php" class="btn btn-light btn-custom">
      <i class="fas fa-tachometer-alt"></i> Go to Dashboard
    </a>
    <a href="user_register.php" class="btn btn-outline-light btn-custom ml-2">
      <i class="fas fa-user-plus"></i> Register as User
    </a>
  </div>
</div>

<!-- ✅ Feature Cards -->
<div class="container features">
  <div class="row">
    <div class="col-md-3 mb-4">
      <div class="feature-card">
        <i class="fas fa-user"></i>
        <h4>Become a Donor</h4>
        <p>Register yourself as a donor and help save lives.</p>
        <a href="add_donor.php" class="btn btn-danger btn-sm">Register</a>
      </div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="feature-card">
        <i class="fas fa-hand-holding-droplet"></i>
        <h4>Request Blood</h4>
        <p>Submit a request for blood and get quick support.</p>
        <a href="blood_requests.php" class="btn btn-danger btn-sm">Request</a>
      </div>
    </div>
    <div class="col-md-3 mb-4">
      <div class="feature-card">
        <i class="fas fa-user-shield"></i>
        <h4>Admin Dashboard</h4>
        <p>Manage donors, requests, and blood stock efficiently.</p>
        <a href="index1.php" class="btn btn-danger btn-sm">Go to Admin</a>
      </div>
    </div>
    <!-- ✅ User History Card -->
    <div class="col-md-3 mb-4">
      <div class="feature-card">
        <i class="fas fa-user-clock"></i>
        <h4>User History</h4>
        <p>See all registered users and their actions.</p>
        <a href="user_history.php" class="btn btn-danger btn-sm">View History</a>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Awareness Content -->
<div class="container mt-5">
  <h2 class="text-danger">🩸 What is Blood Donation?</h2>
  <p>Blood donation is a voluntary act where a person gives blood to help someone in need. This blood is used in surgeries, trauma cases, cancer treatments, and for patients with chronic illnesses. The process is safe, quick, and can save lives.</p>

  <h2 class="text-danger mt-4">❤️ Why is Blood Donation Important?</h2>
  <p>Every 2 seconds, someone in the world needs blood. Donated blood is essential for emergency care, surgeries, and treating diseases. Since blood cannot be manufactured, it relies entirely on donors. Your contribution can be the difference between life and death.</p>

  <h2 class="text-danger mt-4">🎁 Benefits of Donating Blood</h2>
  <ul>
    <li>Helps reduce harmful iron stores in the body</li>
    <li>Stimulates production of new blood cells</li>
    <li>Improves cardiovascular health</li>
    <li>Provides a free mini health check-up</li>
    <li>Gives a sense of satisfaction and purpose</li>
  </ul>

  <h2 class="text-danger mt-4">🔄 Blood Donation Process</h2>
  <p><strong>Step 1:</strong> Registration and health screening<br>
     <strong>Step 2:</strong> Blood donation (10–15 minutes)<br>
     <strong>Step 3:</strong> Rest and refreshments<br>
     <strong>Step 4:</strong> Resume normal activities after 30 minutes</p>
</div>

<!-- ✅ Footer -->
<footer class="text-center">
  <p>&copy; 2025 Blood Donation System | Designed to Save Lives</p>
  <p>
    <a href="front_page.php">Home</a> | 
    <a href="user_register.php">User Registration</a> | 
    <a href="add_donor.php">Become a Donor</a> | 
    <a href="blood_requests.php">Blood Requests</a> | 
    <a href="user_history.php">User History</a>
  </p>
</footer>

<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>  
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>  
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
