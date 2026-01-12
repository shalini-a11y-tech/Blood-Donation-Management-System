<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blood_donation_db";

$status_message = ""; // स्टेटस मैसेज स्टोर करने के लिए वेरिएबल

// ✅ Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Input validation and sanitization is recommended here.
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $blood   = $_POST['blood_group'];
    
    // Check if password is set before hashing
    if (isset($_POST['password']) && !empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    } else {
        $status_message = "error|Password field is empty.";
        goto end_script; // जंप टू क्लीनअप
    }

    // ✅ Insert into users table
    $stmt = null;
    $history = null;
    
    // Check if email already exists
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        $status_message = "error|This email is already registered.";
        $check_stmt->close();
        goto end_script;
    }
    $check_stmt->close();

    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, blood_group, password) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        $status_message = "error|Prepare failed: " . $conn->error;
        goto end_script;
    }
    
    $stmt->bind_param("sssss", $name, $email, $phone, $blood, $pass);
    
    if ($stmt->execute()) {
        $user_id = $conn->insert_id;

        // ✅ Insert into user_history table
        $history = $conn->prepare("INSERT INTO user_history (user_id, action) VALUES (?, 'Registered')");
        if ($history === false) {
             // Registration was successful, but history failed. Log this issue.
             $status_message = "success|Registration Successful, but history log failed.";
             goto end_script;
        }
        $history->bind_param("i", $user_id);
        $history->execute();
        
        // सफलता का मैसेज सेट करें
        $status_message = "success|🎉 Registration Successful! You will be redirected shortly.";
        
        // 3 सेकंड बाद user_history.php पर रीडायरेक्ट करें
        header("Refresh: 3; url=user_history.php"); 
        
    } else {
        // विफलता का मैसेज सेट करें
        $status_message = "error|❌ Error: " . $stmt->error;
    }

    // ✅ Clean up resources (Labels in PHP using goto for cleanup is common practice)
    end_script:
    if ($stmt) $stmt->close();
    if (isset($history) && $history) $history->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ff9a9e 0%, #ff6a6a 100%);
            margin: 0; padding: 0;
        }
        .form-box {
            width: 420px;
            margin: 60px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #dc3545;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 15px;
        }
        input:focus, select:focus {
            border-color: #dc3545;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        button:hover {
            background: #a71d2a;
        }
        .strength {
            height: 8px;
            border-radius: 4px;
            margin-top: 5px;
            background: #eee;
        }
        .toggle {
            cursor: pointer;
            font-size: 12px;
            color: #dc3545;
            display: block;
            margin-top: 5px;
        }
        /* ✨ New styles for status message */
        .status-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: bold;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .status-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
    <script>
        function validateForm() {
            let email = document.forms["regForm"]["email"].value;
            let phone = document.forms["regForm"]["phone"].value;
            
            // Check for empty fields which are already required, but good to double-check
            if (!document.forms["regForm"]["name"].value || !email || !phone || !document.forms["regForm"]["blood_group"].value || !document.forms["regForm"]["password"].value) {
                 alert("❌ All fields are required.");
                 return false;
            }

            if (!email.includes("@")) {
                alert("❌ Invalid Email");
                return false;
            }
            if (phone.length !== 10 || isNaN(phone)) {
                alert("❌ Phone must be 10 digits");
                return false;
            }
            return true;
        }

        function checkStrength() {
            let pass = document.getElementById("password").value;
            let bar = document.getElementById("strengthBar");
            let strength = 0;
            // Simplified strength check logic
            if (pass.length > 7) strength++;
            if (pass.match(/[a-z]+/)) strength++;
            if (pass.match(/[A-Z]+/)) strength++;
            if (pass.match(/[0-9]+/)) strength++;
            if (pass.match(/[$@#&!%*()_+-={}[\]]+/)) strength++;
            
            // Limit strength to 4 for color display
            strength = Math.min(strength, 4); 

            bar.style.width = (strength * 25) + "%";
            bar.style.background = ["red", "orange", "gold", "green"][strength - 1] || "transparent";
        }

        function togglePassword() {
            let field = document.getElementById("password");
            let toggle = document.querySelector(".toggle");
            if (field.type === "password") {
                field.type = "text";
                toggle.textContent = "🙈 Hide Password";
            } else {
                field.type = "password";
                toggle.textContent = "👁 Show/Hide Password";
            }
        }
    </script>
</head>
<body>
    <div class="form-box">
        <h2>📝 User Registration</h2>
        
        <?php
        // 🚀 स्टेटस मैसेज डिस्प्ले करें
        if (!empty($status_message)) {
            list($type, $message) = explode('|', $status_message, 2);
            $class = ($type == 'success') ? 'status-success' : 'status-error';
            echo '<div class="status-message ' . $class . '">' . htmlspecialchars($message) . '</div>';
        }
        
        // केवल सफलता पर फॉर्म छिपाएँ 
        if (empty($status_message) || strpos($status_message, 'success') === false) {
        ?>
        <form name="regForm" method="POST" onsubmit="return validateForm()">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone (10 digits)" maxlength="10" required>
            <select name="blood_group" required>
                <option value="">Select Blood Group</option>
                <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
            </select>
            <input type="password" id="password" name="password" placeholder="Password" required onkeyup="checkStrength()">
            <div class="strength"><div id="strengthBar" style="height:8px;"></div></div>
            <span class="toggle" onclick="togglePassword()">👁 Show/Hide Password</span>
            <button type="submit">Register</button>
        </form>
        <?php
        }
        ?>
    </div>
</body>
</html>