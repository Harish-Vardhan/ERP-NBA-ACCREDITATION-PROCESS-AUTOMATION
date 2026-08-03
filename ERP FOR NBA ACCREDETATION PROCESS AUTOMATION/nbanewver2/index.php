<?php
session_start();

// Database Connection
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error_message = "";

// Form submit aagumbothu
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $faculty_id = mysqli_real_escape_string($conn, $_POST['faculty_id']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check in faculty table (Fetching course_code as well)
    $sql = "SELECT * FROM faculty WHERE faculty_id = '$faculty_id' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        
        // Session variables set panrom
        $_SESSION['faculty_id'] = $row['faculty_id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];
        
        // --- IMPORTANT UPDATE ---
        // Course code-a session-la save panrom, appo thaan dashboard differntiate panni kaatum
        $_SESSION['course_code'] = $row['course_code']; 

        // Role-based Redirect
        if ($row['role'] == 'HOD') {
            header("Location: hod_dashboard.php");
        } else {
            header("Location: faculty_dashboard.php");
        }
        exit();
    } else {
        $error_message = "Invalid Faculty ID or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NBA ERP System - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            margin: 0; padding: 0;
            height: 100vh;
            display: flex; justify-content: center; align-items: center;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%; max-width: 400px;
            text-align: center;
        }
        .login-logo {
            font-size: 3rem;
            color: #0288D1;
            margin-bottom: 10px;
        }
        .login-container h2 {
            margin: 0 0 5px; color: #333; font-weight: 600;
        }
        .login-container p {
            color: #666; font-size: 0.9rem; margin-bottom: 30px;
        }
        .input-group {
            position: relative; margin-bottom: 20px; text-align: left;
        }
        .input-group i {
            position: absolute; left: 15px; top: 14px; color: #888;
        }
        .input-group input {
            width: 100%; padding: 12px 12px 12px 45px;
            border: 1px solid #ccc; border-radius: 8px;
            font-size: 1rem; box-sizing: border-box; outline: none; transition: 0.3s;
        }
        .input-group input:focus { border-color: #0288D1; box-shadow: 0 0 8px rgba(2, 136, 209, 0.2); }
        .btn-login {
            width: 100%; background: #0288D1; color: white; border: none;
            padding: 12px; border-radius: 8px; font-size: 1.1rem; font-weight: 600;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-login:hover { background: #0277BD; transform: translateY(-2px); }
        .error-msg {
            color: #D32F2F; background: #FFEBEE; padding: 10px;
            border-radius: 6px; font-size: 0.9rem; margin-bottom: 20px; font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-logo">
            <i class="fas fa-university"></i>
        </div>
        <h2>NBA ERP System</h2>
        <p>Faculty & HOD Login Portal</p>

        <?php if($error_message != ""): ?>
            <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="faculty_id" placeholder="Enter Faculty ID" required>
            </div>
            
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Enter Password" required>
            </div>

            <button type="submit" class="btn-login">Login Securely</button>
        </form>
    </div>

</body>
</html>