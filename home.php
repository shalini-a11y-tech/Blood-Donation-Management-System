<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Blood Donation - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap + Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }

    .hero {
      background: url('image/blood_donationcover.jpeg') center/cover no-repeat;
      height: 500px;
      position: relative;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }
    .hero h1 { font-size: 3rem; font-weight: 700; }
    .hero p { font-size: 1.2rem; }

    .card { transition: transform 0.3s; }
    .card:hover { transform: translateY(-5px); }

    .btn-donate {
      background-color: #dc3545; color: #fff; font-weight: bold;
    }
    .btn-donate:hover { background-color: #c82333; }

    footer {
      background: #343a40; color: #ccc; padding: 30px 0; margin-top: 40px;
    }
    footer a { color: #ddd; }
    footer a:hover { color: #fff; text-decoration: none; }
  </style>
</head>
<body>

<!-- ✅ Navbar (brand text updated) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <a class="navbar-brand" href="#">Welcome to the Home Page</a>
</nav>

<!-- ✅ Hero Section -->
<div class="hero">
  <div class="hero-content">
    <h1><i class="fas fa-heartbeat"></i> Give Blood, Save Lives</h1>
    <p>Every drop counts. Be a hero today.</p>
    <a href="donate_blood.php" class="btn btn-donate btn-lg mt-3">Become a Donor</a>
  </div>
</div>

<!-- ✅ Features Section -->
<div class="container mt-5">
  <div class="row text-center">
    <div class="col-md-4 mb-4">
      <div class="card shadow">
        <div class="card-body">
          <i class="fas fa-tint fa-3x text-danger mb-3"></i>
          <h4>The Need for Blood</h4>
          <p>Blood is needed every 2 seconds. Your donation can save up to 3 lives.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card shadow">
        <div class="card-body">
          <i class="fas fa-hand-holding-heart fa-3x text-danger mb-3"></i>
          <h4>Safe Donation</h4>
          <p>Our centers follow strict safety protocols to ensure safe and easy donation.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card shadow">
        <div class="card-body">
          <i class="fas fa-users fa-3x text-danger mb-3"></i>
          <h4>Community Impact</h4>
          <p>Join thousands of donors making a difference in their communities.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Donor Highlights -->
<div class="container mt-5">
  <h2 class="text-center mb-4">Recent Donors</h2>
  <div class="row">
    <div class="col-md-4 mb-4">
      <div class="card">
        <img src="image/blood_drop_logo.jpg" class="card-img-top" alt="Donor">
        <div class="card-body">
          <h5 class="card-title">Rahul Sharma</h5>
          <p class="card-text">Blood Group: O+ <br> Age: 28 <br> Location: Bengaluru</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card">
        <img src="image/blood_drop_logo.jpg" class="card-img-top" alt="Donor">
        <div class="card-body">
          <h5 class="card-title">Priya Singh</h5>
          <p class="card-text">Blood Group: A+ <br> Age: 24 <br> Location: Delhi</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card">
        <img src="image/blood_drop_logo.jpg" class="card-img-top" alt="Donor">
        <div class="card-body">
          <h5 class="card-title">Amit Verma</h5>
          <p class="card-text">Blood Group: B+ <br> Age: 30 <br> Location: Mumbai</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Footer -->
<footer class="text-center">
  <p>&copy; 2025 Blood Donation System| Designed with ❤️ for saving lives</p>
</footer>

<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>  
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>  
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
