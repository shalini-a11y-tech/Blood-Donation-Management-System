<?php
include 'conn.php';
include 'session.php';

$active = "contact";

$sql = "SELECT * FROM contact_queries ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    $query_error = mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Blood Bank Admin Panel — Contact Queries</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- BOOTSTRAP + ICONS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(90deg, #ff4e50, #f9d423);
      overflow-x: hidden;
    }

    /* FIXED HEADER */
    .header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 65px;
      background: rgba(255,255,255,0.22);
      backdrop-filter: blur(15px);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 25px;
      z-index: 2000;
      border-bottom: 1px solid rgba(255,255,255,0.3);
    }

    .brand {
      color: #fff;
      font-size: 22px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* RIGHT SIDE USERNAME FIXED */
    .user-box {
      color: white;
      font-weight: 600;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 14px;
      background: rgba(0,0,0,0.2);
      border-radius: 8px;
      backdrop-filter: blur(10px);
    }

    /* FIXED SIDEBAR */
    .sidebar {
      width: 240px;
      position: fixed;
      top: 65px;                /* PERFECT ALIGNMENT WITH HEADER */
      left: 0;
      height: calc(100vh - 65px);
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(12px);
      padding: 15px;
      overflow-y: auto;
    }

    .menu-item {
      color: white;
      padding: 13px;
      margin-bottom: 10px;
      border-radius: 8px;
      background: rgba(0,0,0,0.25);
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
    }

    .menu-item:hover {
      background: rgba(0,0,0,0.45);
    }

    .menu-item.active {
      background: #d9534f;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }

    /* CONTENT */
    .content {
      margin-left: 260px;
      margin-top: 90px;
      padding: 20px;
    }

    .card {
      background: rgba(255,255,255,0.22);
      padding: 20px;
      border-radius: 12px;
      backdrop-filter: blur(12px);
      color: white;
    }

    th {
      background: #d9534f !important;
      color: white !important;
      text-align: center;
    }
  </style>
</head>

<body>

<?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) { ?>

<!-- HEADER -->
<div class="header">
    <div class="brand">
        <i class="fa-solid fa-envelope"></i> Contact Queries
    </div>

    <div class="user-box">
        <i class="fa-solid fa-user"></i>
        <?php echo $_SESSION['username']; ?>
    </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php" class="menu-item"><i class="fa fa-home"></i> Dashboard</a>
    <a href="add_donor.php" class="menu-item"><i class="fa fa-user-plus"></i> Add Donor</a>
    <a href="donor_list.php" class="menu-item"><i class="fa fa-users"></i> Donor List</a>
    <a href="contact_queries.php" class="menu-item active"><i class="fa fa-envelope"></i> Contact Queries</a>
    <a href="manage_pages.php" class="menu-item"><i class="fa fa-file"></i> Manage Pages</a>
    <a href="update_contact.php" class="menu-item"><i class="fa fa-address-book"></i> Update Contact Info</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">
    <h2 style="color:white; margin-bottom:15px;">📨 All Contact Messages</h2>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    if (!$result) {
                        echo "<tr><td colspan='6' class='text-center text-danger'>SQL Error: $query_error</td></tr>";
                    } elseif (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>{$row['id']}</td>";
                            echo "<td>{$row['name']}</td>";
                            echo "<td>{$row['email']}</td>";
                            echo "<td>{$row['mobile']}</td>";
                            echo "<td>{$row['message']}</td>";
                            echo "<td>{$row['date']}</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center text-warning'>No Messages Found!</td></tr>";
                    }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php } else { ?>
<div class="alert alert-danger text-center" style="margin-top:80px;">
    <b>Please Login First</b>
</div>
<?php } ?>

</body>
</html>
