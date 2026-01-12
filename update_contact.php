<?php
session_start();
include 'conn.php';
include 'session.php';

$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';

// FETCH EXISTING CONTACT INFO
$query = "SELECT * FROM contact_info WHERE id = 1";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
$data = mysqli_fetch_assoc($result);

// UPDATE CONTACT INFO
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address     = mysqli_real_escape_string($conn, $_POST['address']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $phone       = mysqli_real_escape_string($conn, $_POST['phone']);
    $map_link    = mysqli_real_escape_string($conn, $_POST['map_link']);
    $footer_text = mysqli_real_escape_string($conn, $_POST['footer_text']);

    $sql = "UPDATE contact_info 
            SET address='$address', email='$email', phone='$phone', 
                map_link='$map_link', footer_text='$footer_text'
            WHERE id = 1";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success text-center'>Contact Information Updated Successfully!</div>";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_assoc($result);
    } else {
        $message = "<div class='alert alert-danger text-center'>Failed to Update. Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Update Contact Info</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

  <style>
    body {
      background: linear-gradient(90deg, #ff9800, #fff176);
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
    }
    .form-box {
      max-width: 700px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #d32f2f;
      font-weight: bold;
    }
    label {
      font-weight: bold;
    }
    .btn-danger {
      background-color: #d32f2f;
      border: none;
    }
  </style>
</head>
<body>

<div class="form-box">
  <h2>Edit Contact Info</h2>

  <?php echo $message; ?>

  <form method="POST">
    <div class="form-group">
      <label>Address:</label>
      <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($data['address']); ?>" required>
    </div>

    <div class="form-group">
      <label>Email:</label>
      <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($data['email']); ?>" required>
    </div>

    <div class="form-group">
      <label>Phone:</label>
      <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($data['phone']); ?>" required>
    </div>

    <div class="form-group">
      <label>Google Map Link:</label>
      <input type="text" name="map_link" class="form-control" value="<?php echo htmlspecialchars($data['map_link']); ?>" required>
    </div>

    <div class="form-group">
      <label>Footer Text:</label>
      <input type="text" name="footer_text" class="form-control" value="<?php echo htmlspecialchars($data['footer_text']); ?>" required>
    </div>

    <button type="submit" class="btn btn-danger btn-block">Update Contact Info</button>
  </form>
</div>

</body>
</html>
