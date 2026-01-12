<?php
session_start();

// ✅ Hardcoded credentials
$valid_username = "admin";
$valid_password = "admin123";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: index1.php"); // ✅ Redirect to index1.php
        exit;
    } else {
        $error = "❌ Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #f857a6 0%, #ff5858 100%);
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      animation: fadeIn 0.8s ease-in-out;
    }
    .card-header {
      background: #fff;
      color: #d50000;
      font-size: 24px;
      font-weight: bold;
      text-align: center;
      border-bottom: 2px solid #d50000;
    }
    .btn-primary {
      background: #d50000;
      border: none;
      transition: 0.3s;
    }
    .btn-primary:hover {
      background: #ff1744;
      transform: scale(1.05);
    }
    .error-msg {
      color: #fff;
      background: #d32f2f;
      padding: 8px;
      border-radius: 5px;
      text-align: center;
      margin-bottom: 10px;
      font-weight: bold;
    }
    .register-text {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
      color: #333;
    }
    .register-text a {
      color: #d50000;
      font-weight: bold;
      text-decoration: none;
    }
    .register-text a:hover {
      text-decoration: underline;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
<div class="col-md-4">
  <div class="card">
    <div class="card-header">
      Admin Login
    </div>
    <div class="card-body">
      <?php if($error): ?>
        <div class="error-msg"><?php echo $error; ?></div>
      <?php endif; ?>
      <form method="POST" action="login.php" onsubmit="return validateForm()">
        <div class="mb-3">
          <label for="username" class="form-label">👤 Username</label>
          <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">🔑 Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-primary btn-lg">Login</button>
        </div>
      </form>

      <div class="register-text">
        Don't have an account? <a href="register.php">Register here</a>
      </div>
    </div>
  </div>
</div>

<script>
function validateForm() {
  let user = document.getElementById("username").value.trim();
  let pass = document.getElementById("password").value.trim();
  if(user === "" || pass === "") {
    alert("⚠️ Both fields are required!");
    return false;
  }
  return true;
}
</script>

</body>
</html>
