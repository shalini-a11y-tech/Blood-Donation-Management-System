<?php
require_once 'vendor/autoload.php'; // Composer autoload for Twilio SDK

use Twilio\Rest\Client;

// Twilio credentials
$account_sid = 'YOUR_TWILIO_SID';
$auth_token = 'YOUR_TWILIO_AUTH_TOKEN';
$twilio_number = 'YOUR_TWILIO_PHONE_NUMBER';

$conn = new mysqli("localhost", "root", "", "blood_donation_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$alertMsg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO users (name, phone) VALUES ('$name', '$phone')";
    if ($conn->query($sql) === TRUE) {
        // Send SMS
        $client = new Client($account_sid, $auth_token);
        try {
            $client->messages->create(
                $phone,
                [
                    'from' => $twilio_number,
                    'body' => "Hello $name, your registration is successful! Thank you for joining the Blood Donation System."
                ]
            );
            $alertMsg = "✅ Registration successful and SMS sent to $phone";
        } catch (Exception $e) {
            $alertMsg = "Registration saved, but SMS failed: " . $e->getMessage();
        }
    } else {
        $alertMsg = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register with SMS</title>
  <style>
    body { font-family: 'Segoe UI'; background:#fff5f5; margin:0; }
    .form-box {
      width:400px; margin:40px auto; background:#fff; padding:20px;
      border-radius:10px; box-shadow:0 6px 15px rgba(0,0,0,0.2);
    }
    input, button {
      width:100%; padding:10px; margin:10px 0;
      border:1px solid #ccc; border-radius:6px;
    }
    button {
      background:#dc3545; color:#fff; font-weight:bold;
      border:none; cursor:pointer;
    }
    button:hover { background:#a71d2a; }
    .alert-box {
      background:#dc3545; color:#fff; padding:12px;
      text-align:center; border-radius:6px; margin:20px auto; width:80%;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h3 style="text-align:center; color:#dc3545;">📱 Register & Receive SMS</h3>
    <form method="POST">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="text" name="phone" placeholder="Phone Number (+91XXXXXXXXXX)" required>
      <button type="submit">Register</button>
    </form>
  </div>

  <?php if (!empty($alertMsg)) { ?>
    <div class="alert-box"><?php echo $alertMsg; ?></div>
    <script>alert("<?php echo $alertMsg; ?>");</script>
  <?php } ?>
</body>
</html>
