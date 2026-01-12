<?php
include 'conn.php'; // Database connection

$message = "";

// ✅ Handle Add Donor
if (isset($_POST['add'])) {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $phone       = mysqli_real_escape_string($conn, $_POST['phone']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $address     = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "INSERT INTO donor1 (name, blood_group, phone, email, address)
            VALUES ('$name', '$blood_group', '$phone', '$email', '$address')";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success text-center'>✅ Donor Added Successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ Error: " . mysqli_error($conn) . "</div>";
    }
}

// ✅ Handle Delete Donor
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM donor1 WHERE id={$id}";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success text-center'>✅ Donor Deleted Successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ Error deleting donor!</div>";
    }
}

// ✅ Handle Edit Donor
if (isset($_POST['update'])) {
    $id          = intval($_POST['id']);
    $name        = $_POST['name'];
    $blood_group = $_POST['blood_group'];
    $phone       = $_POST['phone'];
    $email       = $_POST['email'];
    $address     = $_POST['address'];

    $sql = "UPDATE donor1 SET 
            name='$name', 
            blood_group='$blood_group', 
            phone='$phone', 
            email='$email', 
            address='$address' 
            WHERE id={$id}";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success text-center'>✅ Donor Updated Successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ Error updating donor!</div>";
    }
}

// ✅ Fetch Donors
$sql = "SELECT * FROM donor1 ORDER BY id ASC";
$result = mysqli_query($conn, $sql) or die("Query unsuccessful.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donor Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    body { background:#f8f9fa; font-family:'Segoe UI', sans-serif; }
    .gradient-header {
      background: linear-gradient(90deg, #e74c3c, #ff7675);
      color: white; padding: 20px; border-radius: 10px;
      text-align:center; margin-bottom:20px;
    }
    table { background:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
    th { background:#e74c3c; color:#fff; text-align:center; }
    td { text-align:center; }
    .btn-sm { margin: 2px; }
    .form-box { background:#fff; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); margin-bottom:20px; }
    /* Back to Home button */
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
      text-decoration: none;
    }
    .btn-home:hover {
      background: linear-gradient(45deg, #0056b3, #007bff);
      transform: scale(1.05);
      color: #fff;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <h1 class="gradient-header">🩸 Donor Management</h1>
  <?php echo $message; ?>

  <!-- ✅ Add Donor Form -->
  <div class="form-box">
    <h3>Add New Donor</h3>
    <form method="POST">
      <div class="form-group">
        <label>Full Name:</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Blood Group:</label>
        <select name="blood_group" class="form-control" required>
          <option value="">Select Blood Group</option>
          <option>A+</option><option>A-</option>
          <option>B+</option><option>B-</option>
          <option>AB+</option><option>AB-</option>
          <option>O+</option><option>O-</option>
        </select>
      </div>
      <div class="form-group">
        <label>Phone:</label>
        <input type="text" name="phone" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Email:</label>
        <input type="email" name="email" class="form-control">
      </div>
      <div class="form-group">
        <label>Address:</label>
        <textarea name="address" class="form-control" required></textarea>
      </div>
      <button type="submit" name="add" class="btn btn-danger btn-block">Add Donor</button>
    </form>
  </div>

  <!-- ✅ Donor List -->
  <h3 class="mb-3">Donor List</h3>
  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Blood Group</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Address</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if(mysqli_num_rows($result) > 0){
        $count = 1;
        while($row = mysqli_fetch_assoc($result)){
          echo "<tr>
                  <td>{$count}</td>
                  <td>".htmlspecialchars($row['name'])."</td>
                  <td>".htmlspecialchars($row['blood_group'])."</td>
                  <td>".htmlspecialchars($row['phone'])."</td>
                  <td>".htmlspecialchars($row['email'])."</td>
                  <td>".htmlspecialchars($row['address'])."</td>
                  <td>
                    <button class='btn btn-primary btn-sm' data-toggle='modal' data-target='#editModal{$row['id']}'>Edit</button>
                    <a href='donor_list.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this donor?');\">Delete</a>
                  </td>
                </tr>";

          // ✅ Edit Modal
          echo "
          <div class='modal fade' id='editModal{$row['id']}' tabindex='-1'>
            <div class='modal-dialog'>
              <div class='modal-content'>
                <div class='modal-header'>
                  <h5 class='modal-title'>Edit Donor</h5>
                  <button type='button' class='close' data-dismiss='modal'>&times;</button>
                </div>
                <div class='modal-body'>
                  <form method='POST'>
                    <input type='hidden' name='id' value='{$row['id']}'>
                    <div class='form-group'>
                      <label>Full Name:</label>
                      <input type='text' name='name' class='form-control' value='".htmlspecialchars($row['name'])."' required>
                    </div>
                    <div class='form-group'>
                      <label>Blood Group:</label>
                      <input type='text' name='blood_group' class='form-control' value='".htmlspecialchars($row['blood_group'])."' required>
                    </div>
                    <div class='form-group'>
                      <label>Phone:</label>
                      <input type='text' name='phone' class='form-control' value='".htmlspecialchars($row['phone'])."' required>
                    </div>
                                       <div class='form-group'>
                      <label>Email:</label>
                      <input type='email' name='email' class='form-control' value='".htmlspecialchars($row['email'])."'>
                    </div>
                    <div class='form-group'>
                      <label>Address:</label>
                      <textarea name='address' class='form-control' required>".htmlspecialchars($row['address'])."</textarea>
                    </div>
                    <button type='submit' name='update' class='btn btn-success'>Update Donor</button>
                  </form>
                </div>
              </div>
            </div>
          </div>";
          $count++;
        }
      } else {
        echo "<tr><td colspan='7' class='text-center text-muted'>No Donors Found</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<!-- ✅ Back to Home Button -->
<a href="dashboard.php" class="btn-home">
  ⬅️ Back to Home
</a>

<!-- Bootstrap JS (for modal functionality) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>

               