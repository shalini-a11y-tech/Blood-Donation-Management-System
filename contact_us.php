<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Contact Us - Blood Donation Dashboard</title>
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  
  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <!-- Custom CSS -->
  <style>
    body {
      background: linear-gradient(to right, #f8f9fa, #e3f2fd);
    }
    .card {
      border-radius: 15px;
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: scale(1.02);
    }
    .btn-gradient {
      background: linear-gradient(45deg, #ff416c, #ff4b2b);
      color: #fff;
      font-weight: bold;
      border-radius: 30px;
      transition: 0.3s;
    }
    .btn-gradient:hover {
      background: linear-gradient(45deg, #ff4b2b, #ff416c);
      transform: scale(1.05);
    }
    .btn-home {
      margin-top: 30px;
      background: linear-gradient(45deg, #007bff, #0056b3);
      color: #fff;
      font-weight: bold;
      border-radius: 30px;
      padding: 12px 25px;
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
<?php 
  $active = 'contact';
  include __DIR__ . '/head.php';   // safer path
?>

<?php
// Database connection
$conn = mysqli_connect("localhost","root","","blood_donation_db") or die("Connection error");

if(isset($_POST["send"])){
  $name   = mysqli_real_escape_string($conn, $_POST['fullname']);
  $number = mysqli_real_escape_string($conn, $_POST['contactno']);
  $email  = mysqli_real_escape_string($conn, $_POST['email']);
  $message= mysqli_real_escape_string($conn, $_POST['message']);

  $sql= "INSERT INTO contact_query (query_name,query_mail,query_number,query_message) 
         VALUES('{$name}','{$email}','{$number}','{$message}')";
  $result = mysqli_query($conn,$sql) or die("Query unsuccessful.");

  echo '<div class="alert alert-success alert-dismissible fade show shadow-lg" role="alert">
          ✅ <strong>Query Sent!</strong> We will contact you shortly.
          <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>';
}
?>

<div id="page-container" style="margin-top:50px; position: relative; min-height: 84vh;">
  <div class="container">
    <div id="content-wrap" style="padding-bottom:50px;">
      <h1 class="mt-4 mb-3 text-center text-primary">📞 Contact Us</h1>
      <div class="row">
        
        <!-- Contact Form -->
        <div class="col-lg-8 mb-4">
          <div class="card shadow-lg border-0">
            <div class="card-body">
              <h3 class="card-title text-primary">💌 Send us a Message</h3>
              <form name="sentMessage" method="post">
                <div class="form-group">
                  <label><i class="fas fa-user"></i> Full Name:</label>
                  <input type="text" class="form-control" name="fullname" required>
                </div>
                <div class="form-group">
                  <label><i class="fas fa-phone"></i> Phone Number:</label>
                  <input type="tel" class="form-control" name="contactno" required>
                </div>
                <div class="form-group">
                  <label><i class="fas fa-envelope"></i> Email Address:</label>
                  <input type="email" class="form-control" name="email" required>
                </div>
                <div class="form-group">
                  <label><i class="fas fa-comment-dots"></i> Message:</label>
                  <textarea rows="6" class="form-control" name="message" required></textarea>
                </div>
                <button type="submit" name="send" class="btn btn-gradient btn-block">🚀 Send Message</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Contact Details -->
        <div class="col-lg-4 mb-4">
          <div class="card shadow-lg border-0">
            <div class="card-body">
              <h3 class="card-title text-success">📍 Contact Details</h3>
              <p><strong>🏠 Address:</strong><br>NTTF College, Girls Hostel, Electronic City, Bangalore</p>
              <p><strong>📞 Phone:</strong><br>9870966016</p>
              <p><strong>✉️ Email:</strong><br>
                <a href="mailto:shalu.ppes@gmail.com">shalu.ppes@gmail.com</a>
              </p>
            </div>
          </div>
        </div>

      </div>

      <!-- ✅ Back to Home Button -->
      <div class="text-center">
        <a href="dashboard.php" class="btn btn-home">
          ⬅️ Back to Home
        </a>
      </div>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
