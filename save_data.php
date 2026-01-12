<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "blood_donation");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect and sanitize POST data
$name        = trim($_POST['fullname']);
$number      = trim($_POST['mobileno']);
$email       = trim($_POST['emailid']);
$age         = (int) $_POST['age'];
$gender      = trim($_POST['gender']);
$blood_group = (int) $_POST['blood'];
$address     = trim($_POST['address']);

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO donor_details 
    (donor_name, donor_number, donor_mail, donor_age, donor_gender, donor_blood, donor_address) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssisis", $name, $number, $email, $age, $gender, $blood_group, $address);

// Execute and redirect
if ($stmt->execute()) {
    header("Location: http://localhost/htdocs/home.php");
    exit();
} else {
    echo "<div style='color:red; font-weight:bold;'>Error: " . $stmt->error . "</div>";
}

// Close connections
$stmt->close();
$conn->close();
?>
