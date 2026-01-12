<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blood_donation_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM users WHERE id = $id");
if ($result->num_rows == 0) { die("User not found."); }

$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $blood = $_POST['blood_group'];

    $update = "UPDATE users SET name='$name', email='$email', phone='$phone', blood_group='$blood' WHERE id=$id";
    if ($conn->query($update) === TRUE) {
        echo "<script>alert('✅ User updated successfully'); window.location='user_history.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { font-family: 'Segoe UI'; background: #ffe5e5; }
        .form-box {
            width:400px; margin:60px auto; padding:20px;
            background:#fff; border-radius:10px;
            box-shadow:0 6px 15px rgba(0,0,0,0.2);
        }
        h2 { text-align:center; color:#dc3545; }
        input, select {
            width:100%; padding:10px; margin:10px 0;
            border:1px solid #ccc; border-radius:6px;
        }
        button {
            width:100%; padding:10px;
            background:#dc3545; color:#fff; border:none;
            border-radius:6px; font-weight:bold;
        }
        button:hover { background:#a71d2a; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>✏️ Edit User</h2>
        <form method="POST">
            <input type="text" name="name" value="<?= $user['name'] ?>" required>
            <input type="email" name="email" value="<?= $user['email'] ?>" required>
            <input type="text" name="phone" value="<?= $user['phone'] ?>" required>
            <select name="blood_group" required>
                <option <?= $user['blood_group']=="A+"?"selected":"" ?>>A+</option>
                <option <?= $user['blood_group']=="A-"?"selected":"" ?>>A-</option>
                <option <?= $user['blood_group']=="B+"?"selected":"" ?>>B+</option>
                <option <?= $user['blood_group']=="B-"?"selected":"" ?>>B-</option>
                <option <?= $user['blood_group']=="O+"?"selected":"" ?>>O+</option>
                <option <?= $user['blood_group']=="O-"?"selected":"" ?>>O-</option>
                <option <?= $user['blood_group']=="AB+"?"selected":"" ?>>AB+</option>
                <option <?= $user['blood_group']=="AB-"?"selected":"" ?>>AB-</option>
            </select>
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>
