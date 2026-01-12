<?php
$conn = new mysqli("localhost", "root", "", "blood_donation_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$alertMsg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $time = $_POST['schedule_time'];

    $sql = "INSERT INTO schedules (title, schedule_time) VALUES ('$title', '$time')";
    if ($conn->query($sql) === TRUE) {
        $alertMsg = "✅ New Schedule Added: $title at $time";
    } else {
        $alertMsg = "Error: " . $conn->error;
    }
}

// Fetch upcoming schedules
$now = date("Y-m-d H:i:s");
$res = $conn->query("SELECT id, title, schedule_time FROM schedules WHERE schedule_time > '$now' ORDER BY schedule_time ASC");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Upcoming Schedule</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background:#fff5f5; margin:0; }
    header { background:#dc3545; color:#fff; padding:15px; text-align:center; font-size:20px; }
    .form-box {
      width:400px; margin:20px auto; background:#fff; padding:20px;
      border-radius:10px; box-shadow:0 6px 15px rgba(0,0,0,0.2);
    }
    input { width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:6px; }
    button {
      width:100%; padding:10px; background:#dc3545; color:#fff;
      border:none; border-radius:6px; font-weight:bold;
    }
    button:hover { background:#a71d2a; }
    .alert-box {
      background:#dc3545; color:#fff; padding:12px; text-align:center;
      border-radius:6px; margin:20px auto; width:80%;
      box-shadow:0 4px 10px rgba(0,0,0,0.2);
    }
    table { width:80%; margin:20px auto; border-collapse:collapse; background:#fff; }
    th, td { border:1px solid #ddd; padding:10px; text-align:center; }
    th { background:#dc3545; color:#fff; }
    a.delete-btn {
      background:#dc3545; color:#fff; padding:6px 12px;
      border-radius:6px; text-decoration:none; font-weight:bold;
    }
    a.delete-btn:hover { background:#a71d2a; }
  </style>
</head>
<body>
  <header>📅 Upcoming Scheduling Dashboard</header>

  <div class="form-box">
    <h3 style="color:#dc3545; text-align:center;">Add New Schedule</h3>
    <form method="POST">
      <input type="text" name="title" placeholder="Schedule Title" required>
      <input type="datetime-local" name="schedule_time" required>
      <button type="submit">Add Schedule</button>
    </form>
  </div>

  <?php if (!empty($alertMsg)) { ?>
    <div class="alert-box"><?php echo $alertMsg; ?></div>
    <script>alert("<?php echo $alertMsg; ?>");</script>
  <?php } ?>

  <h3 style="text-align:center; color:#dc3545;">Upcoming Schedules</h3>
  <table>
    <tr><th>Title</th><th>Time</th><th>Delete</th></tr>
    <?php
    if ($res && $res->num_rows > 0) {
      while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>".htmlspecialchars($row['title'])."</td>
                <td>".htmlspecialchars($row['schedule_time'])."</td>
                <td>
                  <a href='delete_schedule.php?id=".$row['id']."' 
                     class='delete-btn'
                     onclick=\"return confirm('Are you sure you want to delete this schedule?');\">
                     🗑 Delete
                  </a>
                </td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='3'>No upcoming schedules found.</td></tr>";
    }
    ?>
  </table>
</body>
</html>
