<?php
include 'conn.php';

$username = 'shalu';
$password = 'shalu123';
$hashed = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO admin_login (username, password) VALUES ('$username', '$hashed')";
if (mysqli_query($conn, $sql)) {
    echo "Admin '$username' added successfully.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
