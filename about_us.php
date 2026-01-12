<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Blood Bank Management - About Us">
  <meta name="author" content="">

  <!-- Bootstrap + Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <style>
    body { background:#f5f6f7; font-family:'Segoe UI', sans-serif; }
    .page-header {
      background: linear-gradient(135deg,#1a3e5c,#3498db);
      color:#fff; padding:40px 20px; border-radius:8px; text-align:center;
      margin-bottom:30px; box-shadow:0 5px 20px rgba(0,0,0,0.2);
    }
    .page-header h1 { font-weight:700; }
    .about-card {
      background:#fff; border-radius:12px; padding:25px; 
      box-shadow:0 5px 15px rgba(0,0,0,0.1); transition:transform 0.3s ease;
    }
    .about-card:hover { transform:translateY(-5px); }
    .about-img {
      border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.15);
      transition:transform 0.3s ease;
      width:100%; height:400px; object-fit:cover;
      margin-bottom:15px;
    }
    .about-img:hover { transform:scale(1.05); }
    /* Back to Home button style */
    .btn-home {
      background: linear-gradient(45deg, #007bff, #0056b3);
      color: #fff;
      font-weight: bold;
      border-radius: 30px;
      padding: 12px 25px;
      transition: 0.3s;
      position: fixed;
      bottom: 20px;
      right: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .btn-home:hover {
      background: linear-gradient(45deg, #0056b3, #007bff);
      transform: scale(1.05);
      color: #fff;
    }
  </style>
</head>
<body>

<?php 
$active = 'about';
// include('head.php'); // Commented out to make standalone
?>

<div id="page-container" style="margin-top:50px; position: relative; min-height: 84vh;">
  <div class="container">
    <div id="content-wrap" style="padding-bottom:50px;">
      
      <!-- Page Header -->
      <div class="page-header">
        <h1><i class="fas fa-info-circle"></i> About Us</h1>
        <p class="lead">Learn more about our mission and values</p>
      </div>

      <div class="row">
        <!-- About Content -->
        <div class="col-lg-6">
          <div class="about-card">
            <?php
              // Static content instead of database
              echo "<p>Welcome to our Blood Bank Management System. Our mission is to ensure safe and timely blood donations, connect donors with recipients, and promote awareness about the importance of blood donation.</p>";
              echo "<p>We are committed to transparency, efficiency, and compassion. Our platform is designed to be user-friendly, secure, and scalable to serve communities better.</p>";
            ?>
          </div>
        </div>

        <!-- About Images -->
        <div class="col-lg-6 text-center">
          <!-- First Image -->
          <img class="img-fluid about-img" src="banner_590x300.jpg" alt="About Us Banner">
        </div>
      </div>
    </div>
  </div>

  <?php 
  // include('footer.php'); // Commented out to make standalone
  ?>
</div>

<!-- ✅ Back to Home Button -->
<a href="dashboard.php" class="btn-home">
  ⬅️ Back to Home
</a>

</body>
</html>
