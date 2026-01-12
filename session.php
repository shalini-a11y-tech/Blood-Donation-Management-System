<?php
// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Agar user login nahi hai to redirect karna ho
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Yahan tum decide kar sakti ho ki redirect karna hai ya sirf warning deni hai
    // Example: redirect to login.php
    // header("Location: login.php");
    // exit;
}
?>
