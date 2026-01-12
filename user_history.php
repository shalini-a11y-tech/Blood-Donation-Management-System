<?php
// 1. Database Connection (ज़रूरी: अपने क्रेडेंशियल्स सही रखें)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blood_donation_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    // डेटाबेस कनेक्शन विफल होने पर स्पष्ट संदेश
    die("Database connection failed: " . $conn->connect_error);
}

// 4. Delete Logic (वैकल्पिक: Delete बटन के लिए लॉजिक)
// यदि आप Delete बटन को काम करवाना चाहते हैं, तो यह लॉजिक जोड़ें:
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    // सुरक्षा के लिए Prepared Statement का उपयोग करें
    $delete_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $delete_stmt->bind_param("i", $delete_id);
    
    if ($delete_stmt->execute()) {
        // सफलता पर पेज को रीलोड करें ताकि डिलीटेड रो गायब हो जाए
        echo "<script>alert('User deleted successfully!'); window.location.href='user_history.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting user: " . $delete_stmt->error . "');</script>";
    }
    $delete_stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User History</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    
    <style>
        /* 2. Style - आपके स्क्रीनशॉट के अनुसार */
        body {
            background: #fff5f5;
            font-family: 'Segoe UI', Arial, sans-serif;
            padding-bottom: 80px; 
        }
        h2 {
            text-align: center;
            margin: 30px 0;
            color: #fff;
            font-weight: bold;
            background: linear-gradient(135deg, #c62828, #e53935);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        table {
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        th {
            background: linear-gradient(to right, #c62828, #e53935);
            color: white;
            text-align: center;
            font-weight: bold;
            border: 2px solid #c62828;
            vertical-align: middle !important;
        }
        td {
            text-align: center;
            border: 2px solid #f1f1f1;
            vertical-align: middle;
        }
        .table-hover tbody tr:hover {
            background-color: #ffe5e5;
            transition: 0.3s;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            min-width: 60px;
        }
        /* Action Badges */
        .badge-success { background-color: #4CAF50; color: white; }
        .badge-group { background-color: #fdd835; color: #000; }
        /* Action Buttons */
        .btn-warning { background-color: #ffc107; border: none; color: #212529; font-weight: bold; }
        .btn-danger { background-color: #dc3545; border: none; color: white; font-weight: bold; }

        /* Back to Home Button */
        .btn-home {
            background: linear-gradient(45deg, #c62828, #e53935);
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            padding: 10px 25px;
            transition: 0.3s;
            text-decoration: none;
            display: block;
            width: 200px;
            margin: 20px auto;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .btn-home:hover {
            background: linear-gradient(45deg, #b71c1c, #d32f2f);
            transform: scale(1.05);
            color: #fff;
        }
    </style>
</head>
<body class="container" style="margin-top:40px;">
    <h2>🩸 User History</h2>
    
    <div class="table-responsive">
        <table class='table table-bordered table-hover'>
            <thead>
                <tr>
                    <th>S.No.</th> <th>NAME</th>
                    <th>EMAIL</th>
                    <th>PHONE</th>
                    <th>BLOOD GROUP</th>
                    <th>ACTION</th>
                    <th>TIME</th>
                    <th>EDIT</th>
                    <th>DELETE</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // 3. Data Retrieval and Display Logic
                
                // SQL Query: यह सभी यूज़र्स को उनके रजिस्ट्रेशन की तारीख के हिसाब से दिखाता है।
                $query = "SELECT id, name, email, phone, blood_group, status, created_at FROM users ORDER BY id ASC";
                $res = $conn->query($query);
                
                if ($res && $res->num_rows > 0) {
                    
                    // SERIAL NUMBER COUNTER शुरू करें
                    $sno = 1; 

                    while ($row = $res->fetch_assoc()) {
                        
                        // Time Formatting
                        $dateTime = new DateTime($row['created_at']);
                        $formattedTime = $dateTime->format('Y-m-d H:i:s'); 
                        
                        $group = htmlspecialchars($row['blood_group']);
                        // यदि 'status' कॉलम खाली है, तो डिफ़ॉल्ट रूप से 'Registered' दिखाएँ
                        $actionStatus = htmlspecialchars($row['status'] ?? 'Registered'); 
                        
                        echo "<tr>";
                        
                        // SERIAL NUMBER प्रिंट करें
                        echo "<td>" . $sno . "</td>"; 
                        
                        // सभी आउटपुट को सुरक्षा के लिए htmlspecialchars से गुजारें
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                        echo "<td><span class='badge badge-group'>" . $group . "</span></td>";
                        echo "<td><span class='badge badge-success'>" . $actionStatus . "</span></td>"; 
                        echo "<td>" . $formattedTime . "</td>";
                        
                        // Action Buttons (असली ID का उपयोग Edit/Delete लिंक में करें)
                        echo "<td><a href='edit_user.php?id=" . $row['id'] . "' class='btn btn-warning btn-xs'>Edit</a></td>";
                        // Delete लिंक को delete_id के साथ अपडेट करें
                        echo "<td><a href='user_history.php?delete_id=" . $row['id'] . "' class='btn btn-danger btn-xs' onclick='return confirm(\"Are you sure you want to delete " . htmlspecialchars($row['name']) . "?\")'>Delete</a></td>";
                        
                        echo "</tr>";
                        
                        // SERIAL NUMBER COUNTER बढ़ाएँ
                        $sno++; 
                    }
                } else {
                    echo "<tr><td colspan='9'>No user records found. Please check your 'users' table in the database.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <a href="dashboard.php" class="btn-home">← Back to Home</a>

</body>
</html>