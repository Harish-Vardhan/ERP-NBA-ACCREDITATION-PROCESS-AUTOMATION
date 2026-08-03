<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

// Security Check: Only HOD
if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') {
    header("Location: index.php");
    exit();
}

$success_msg = "";
$error_msg = "";
$hod_course_code = $_SESSION['course_code'];

// Differntiate panni kaatta course_name-a fetch panrom
$course_res = $conn->query("SELECT course_name FROM courses WHERE course_code = '$hod_course_code'");
$course_data = $course_res->fetch_assoc();
$hod_course_name = $course_data['course_name'] ?? "Unknown Department";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $v_id = mysqli_real_escape_string($conn, $_POST['version_id']);
    $v_name = mysqli_real_escape_string($conn, $_POST['version_name']);

    // Check if Version ID already exists
    $check = $conn->query("SELECT version_id FROM nba_pattern_versions WHERE version_id = '$v_id'");
    
    if ($check->num_rows > 0) {
        $error_msg = "Error: Version ID '$v_id' already exists! Choose a different ID.";
    } else {
        // Insert with Department Lock (Security)
        $stmt = $conn->prepare("INSERT INTO nba_pattern_versions (version_id, version_name, course_code) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $v_id, $v_name, $hod_course_code);
        
        if ($stmt->execute()) {
            $success_msg = "Version Created Successfully! Now you can set patterns for your subjects. 🔥";
        } else {
            $error_msg = "Database Error: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Version - NBA ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; }
        .navbar { background: #0288D1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar a { color: white; text-decoration: none; font-weight: 500; }
        
        .container { max-width: 600px; margin: 50px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .dept-banner { background: #E3F2FD; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #1976D2; }
        .dept-banner h4 { margin: 0; color: #1976D2; }
        
        h2 { color: #2C3E50; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #555; }
        input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-family: 'Poppins'; }
        
        .btn-submit { width: 100%; background: #0288D1; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #0277BD; }
        
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .alert-success { background: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
        .alert-error { background: #FFEBEE; color: #C62828; border: 1px solid #FFCDD2; }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-size: 1.2rem; font-weight: bold;"><i class="fas fa-university"></i> NBA ERP</div>
        <a href="hod_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="container">
        <div class="dept-banner">
            <h4><i class="fas fa-building"></i> <?= $hod_course_name ?></h4>
            <small>Course Code: <strong><?= $hod_course_code ?></strong></small>
        </div>

        <h2>Create Pattern Version</h2>
        
        <?php if($success_msg) echo "<div class='alert alert-success'><i class='fas fa-check-circle'></i> $success_msg</div>"; ?>
        <?php if($error_msg) echo "<div class='alert alert-error'><i class='fas fa-exclamation-triangle'></i> $error_msg</div>"; ?>

        <form method="POST">
            <div class="form-group">
                <label>Version ID (Unique Code) *</label>
                <input type="text" name="version_id" placeholder="e.g., V1_2026_REG" required>
            </div>
            
            <div class="form-group">
                <label>Version Name / Description *</label>
                <input type="text" name="version_name" placeholder="e.g., Standard 2023 Regulation Pattern" required>
            </div>

            <button type="submit" class="btn-submit">Create Version & Continue</button>
        </form>
    </div>

</body>
</html>