<?php
// ✅ Safe POST check for blood group
$blood = isset($_POST['blood']) ? $_POST['blood'] : '';

if (!empty($blood)) {
    // ✅ Connect to database
    $conn = mysqli_connect("localhost", "root", "", "blood_donation");

    if (!$conn) {
        die("<div class='alert alert-danger'>Connection failed: " . mysqli_connect_error() . "</div>");
    }

    // ✅ Query donor details
    $sql = "SELECT * FROM donor_details WHERE blood_group='{$blood}' ORDER BY RAND() LIMIT 5";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="row">
              <div class="col-lg-4 col-sm-6 portfolio-item"><br>
                <div class="card" style="width:300px">
                  <img class="card-img-top" src="image/blood_drop_logo.jpg" alt="Card image" style="width:100%;height:300px">
                  <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($row['donor_name']); ?></h3>
                    <p class="card-text">
                      <b>Blood Group:</b> <?php echo htmlspecialchars($row['blood_group']); ?><br>
                      <b>Mobile No.:</b> <?php echo htmlspecialchars($row['donor_number']); ?><br>
                      <b>Gender:</b> <?php echo htmlspecialchars($row['donor_gender']); ?><br>
                      <b>Age:</b> <?php echo htmlspecialchars($row['donor_age']); ?><br>
                      <b>Address:</b> <?php echo htmlspecialchars($row['donor_address']); ?>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <?php
        }
    } else {
        echo '<div class="alert alert-danger text-center">No Donor Found For Your Selected Blood Group</div>';
    }

    // ✅ Close connection
    mysqli_close($conn);

} else {
    echo '<div class="alert alert-warning text-center">Please select a blood group before searching.</div>';
}
?>
