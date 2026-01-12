<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

    if ($username === "" || $email === "" || $password === "" || $confirm === "") {
        $error = "⚠️ All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "⚠️ Invalid email format!";
    } elseif ($password !== $confirm) {
        $error = "⚠️ Passwords do not match!";
    } else {
        // ✅ Registration successful — redirect to login.php
        $_SESSION['registered'] = true;
        $_SESSION['username'] = $username;
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Attendance System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 15px;
      animation: fadeIn 0.8s ease-in-out;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .card-header {
      background: #fff;
      color: #c2185b;
      font-size: 24px;
      font-weight: bold;
      text-align: center;
      border-bottom: 2px solid #c2185b;
    }
    .btn-success {
      background: #c2185b;
      border: none;
      transition: 0.3s;
    }
    .btn-success:hover {
      background: #e91e63;
      transform: scale(1.05);
    }
    .message {
      padding: 8px;
      border-radius: 5px;
      text-align: center;
      margin-bottom: 10px;
      font-weight: bold;
    }
    .error-msg { background: #f44336; color: #fff; }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
<div class="col-md-5">
  <div class="card">
    <div class="card-header">
      Register
    </div>
    <div class="card-body">
      <?php if($error): ?>
        <div class="message error-msg"><?php echo $error; ?></div>
      <?php endif; ?>
      <form method="POST" action="register.php" onsubmit="return validateForm()">
        <div class="mb-3">
          <label for="username" class="form-label">👤 Username</label>
          <input type="text" class="form-control" id="username" name="username" placeholder="Choose a username" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">📧 Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">🔑 Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required>
        </div>

        <div class="mb-3">
          <label for="confirm" class="form-label">🔁 Confirm Password</label>
          <input type="password" class="form-control" id="confirm" name="confirm" placeholder="Confirm your password" required>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-success btn-lg">Register</button>
        </div>
      </form>
    </div>
    <div class="card-footer text-center">
      <small class="text-muted">
        Already have an account? <a href="login.php" style="color:#c2185b; font-weight:bold;">Login here</a>
      </small>
    </div>
  </div>
</div>

<script>
function validateForm() {
  let pass = document.getElementById("password").value.trim();
  let confirm = document.getElementById("confirm").value.trim();
  if (pass !== confirm) {
    alert("⚠️ Passwords do not match!");
    return false;
  }
  return true;
}
</script>

</body>
</html>
