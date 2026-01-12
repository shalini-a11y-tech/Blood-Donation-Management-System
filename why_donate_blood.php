<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Why Donate Blood - Blood Donation Dashboard</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>

<?php 
$active = 'why';
include(__DIR__ . '/head.php');  // safer path
?>

<div id="page-container" style="margin-top:50px; position: relative; min-height: 84vh;">
  <div class="container">
    <div id="content-wrap" style="padding-bottom:50px;">
      <div class="row">
        <div class="col-lg-6">
          <h1 class="mt-4 mb-3">Why Should I Donate Blood?</h1>
          <div>
            <?php
              include(__DIR__ . '/conn.php');  // database connection

              // Query matches the table structure above
              $sql = "SELECT page_data FROM pages WHERE page_type='donor'";
              $result = mysqli_query($conn, $sql);

              if ($result) {
                if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                    echo "<p>" . htmlspecialchars($row['page_data']) . "</p>";
                  }
                } else {
                  echo "<p class='text-muted'>No donor content found.</p>";
                }
              } else {
                echo "<p class='text-danger'>Error fetching data: " . mysqli_error($conn) . "</p>";
              }
            ?>
          </div>
        </div>

        <div class="col-lg-6">
          <img class="img-fluid rounded" src="08f2fccc45d2564f74ead4a6d5086871.png"
               style="height:600px; width:500px" alt="Donor Image">
        </div>
      </div>
    </div>
  </div>
</div> 

</body>
</html>
