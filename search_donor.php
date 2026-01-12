<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Donor</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background:#f8f9fa; font-family:'Segoe UI', sans-serif; }
    .header {
      background: linear-gradient(90deg, #e74c3c, #ff7675);
      color: white; padding: 20px; border-radius: 10px;
      text-align:center; margin-bottom:30px;
    }
    .card:hover {
      transform: translateY(-5px);
      transition: 0.3s;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .btn-danger {
      background: linear-gradient(90deg, #c0392b, #e74c3c);
      border: none;
    }
    .btn-danger:hover {
      background: linear-gradient(90deg, #a93226, #d63031);
    }
  </style>
</head>
<body>

<div class="container">
  <!-- Header -->
  <div class="header">
    <h1>🩸 Search Donor</h1>
    <p class="lead">Find donors by blood group</p>
  </div>

  <!-- Search Form -->
  <form action="" method="post" class="p-4 bg-white rounded shadow mb-4">
    <div class="form-group">
      <label><i class="fas fa-tint text-danger"></i> Select Blood Group *</label>
    <form action="search_donor.php" method="post">
  <select name="blood" required>
    <option value="" disabled selected>Select Blood Group</option>
    <option value="A+">A+</option>
    <option value="A-">A-</option>
    <option value="B+">B+</option>
    <option value="B-">B-</option>
    <option value="O+">O+</option>
    <option value="O-">O-</option>
    <option value="AB+">AB+</option>
    <option value="AB-">AB-</option>
  </select>
  <button type="submit" name="search">🔍 Search Donors</button>
</form>

    </div>
    <div class="text-center">
      <button type="submit" name="search" class="btn btn-danger btn-lg">🔍 Search Donors</button>
    </div>
  </form>

  <!-- Donor Results -->
  <div class="row">
    <?php
    if(isset($_POST['search'])){
      include 'conn.php';
      $bg = $_POST['blood'];

      // Query donors whose blood group matches
      $sql = "SELECT * FROM donor_details WHERE donor_blood_group = '{$bg}' ORDER BY RAND() LIMIT 6";
      $result = mysqli_query($conn,$sql) or die("Query unsuccessful.");

      if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
          echo "
          <div class='col-lg-4 col-sm-6 mb-4'>
            <div class='card shadow-lg border-0 h-100'>
              <img class='card-img-top' src='image/blood_drop_logo.jpg' alt='Blood Drop' style='height:200px; object-fit:cover;'>
              <div class='card-body text-center'>
                <h4 class='card-title text-danger'>{$row['donor_name']}</h4>
                <span class='badge badge-pill badge-danger mb-2'>{$row['donor_blood_group']}</span>
                <p class='card-text text-muted'>
                  📞 {$row['donor_number']}<br>
                  👤 {$row['donor_gender']} | 🎂 {$row['donor_age']}<br>
                  📍 {$row['donor_address']}
                </p>
              </div>
            </div>
          </div>";
        }
      } else {
        echo "
        <div class='col-12'>
          <div class='alert alert-warning text-center shadow'>
            <i class='fas fa-exclamation-triangle'></i> No Donor Found for {$bg}
          </div>
        </div>";
      }
    }
    ?>
  </div>
</div>

</body>
</html>
