<?php
session_start();

// 1. Connection setup
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

// 2. Security Check: HOD mattum thaan ulla varanum!
if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') {
    header("Location: index.php");
    exit();
}

$hod_name = $_SESSION['name'];
$hod_id = $_SESSION['faculty_id'];

// 3. Handling course_code session error
if (!isset($_SESSION['course_code'])) {
    $get_dept = $conn->query("SELECT course_code FROM faculty WHERE faculty_id = '$hod_id'");
    if ($row = $get_dept->fetch_assoc()) {
        $_SESSION['course_code'] = $row['course_code'];
    }
}

$hod_course_code = isset($_SESSION['course_code']) ? $_SESSION['course_code'] : 'Unknown';

// 4. Fetch Course Name
$hod_course_name = "Not Assigned";
if ($hod_course_code !== 'Unknown') {
    $course_res = $conn->query("SELECT course_name FROM courses WHERE course_code = '$hod_course_code'");
    if ($course_data = $course_res->fetch_assoc()) {
        $hod_course_name = $course_data['course_name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOD Dashboard - NBA ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; color: #333; }
        .navbar { background: #0288D1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .navbar .logo { font-size: 1.5rem; font-weight: 700; display: flex; align-items: center; gap: 10px; }
        .navbar .user-actions { display: flex; align-items: center; gap: 15px; }
        
        /* New Teaching Button Style */
        .btn-teaching { 
            background: #009688; 
            color: white; 
            padding: 8px 15px; 
            border-radius: 6px; 
            text-decoration: none; 
            font-size: 0.85rem; 
            font-weight: 600; 
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .btn-teaching:hover { background: #00796B; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }

        .btn-logout { background: #D32F2F; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: 0.3s; }
        .btn-logout:hover { background: #B71C1C; }

        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .welcome-text { margin-bottom: 30px; border-left: 5px solid #0288D1; padding-left: 20px; }
        .welcome-text h1 { margin: 0; color: #2C3E50; font-size: 2.2rem; }
        .dept-tag { display: inline-block; background: #E3F2FD; color: #1976D2; padding: 8px 15px; border-radius: 8px; font-weight: 600; margin-top: 10px; font-size: 0.95rem; border: 1px solid #BBDEFB; }

        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 30px; }
        .dash-card { background: white; border-radius: 12px; padding: 35px 20px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-decoration: none; color: #333; transition: all 0.3s ease; border-top: 5px solid transparent; display: flex; flex-direction: column; align-items: center; }
        .dash-card:hover { transform: translateY(-7px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .dash-card .icon-box { width: 70px; height: 70px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 2.2rem; margin-bottom: 20px; }
        .dash-card h3 { margin: 0 0 10px 0; font-size: 1.3rem; font-weight: 700; color: #2C3E50; }
        .dash-card p { margin: 0; font-size: 0.9rem; color: #777; line-height: 1.5; }

        /* Step Colors */
        .card-v { border-color: #673AB7; } 
        .card-v .icon-box { background: #EDE7F6; color: #512DA8; }
        .card-p { border-color: #FF9800; } 
        .card-p .icon-box { background: #FFF3E0; color: #F57C00; }
        .card-a { border-color: #4CAF50; } 
        .card-a .icon-box { background: #E8F5E9; color: #388E3C; }
        .card-other { border-color: #0288D1; } 
        .card-other .icon-box { background: #E1F5FE; color: #0288D1; }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="logo"><i class="fas fa-university"></i> NBA ERP</div>
        <div class="user-actions">
            <span style="margin-right: 10px;"><i class="fas fa-user-circle"></i> <?php echo $hod_name; ?></span>
            
            <a href="hod_teaching_subjects.php" class="btn-teaching">
                <i class="fas fa-chalkboard-teacher"></i> My Teaching
            </a>
            
            <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome-text">
            <h1>Welcome, <?php echo $hod_name; ?>!</h1>
            <div class="dept-tag">
                <i class="fas fa-graduation-cap"></i> 
                Department: <strong><?php echo $hod_course_name; ?></strong> (<?php echo $hod_course_code; ?>)
            </div>
            <p style="margin-top: 15px;">Manage your department and handle your teaching assignments from here.</p>
        </div>

        <div class="dashboard-grid">
            
            <a href="hod_create_version.php" class="dash-card card-v">
                <div class="icon-box"><i class="fas fa-code-branch"></i></div>
                <h3>1. Create Regulation Version</h3>
                <p>Define a new scheme version (e.g., V1, V2) to group all subject patterns together.</p>
            </a>

            <a href="hod_create_pattern.php" class="dash-card card-p">
                <div class="icon-box"><i class="fas fa-file-signature"></i></div>
                <h3>2. Subject-Wise Pattern</h3>
                <p>Fit exam rules (Part A, Part B) for specific subjects under a created version.</p>
            </a>

            <a href="hod_switch_version.php" class="dash-card card-a">
                <div class="icon-box"><i class="fas fa-toggle-on"></i></div>
                <h3>3. Activate Version</h3>
                <p>Switch between versions to make them live for Faculty mark entry and reports.</p>
            </a>

            <a href="hod_select_subject_matrix.php" class="dash-card card-matrix">
    <div class="icon-box"><i class="fas fa-th"></i></div>
    <h3>4. CO-PO Mapping Matrix</h3>
    <p>Fix 1 to 3 correlation levels for each subject based on the current Regulation.</p>
</a>

            <a href="hod_exam_setup.php" class="dash-card card-other">
                <div class="icon-box"><i class="fas fa-clipboard-list"></i></div>
                <h3>Exam Configuration</h3>
                <p>Define the common internal exams (CAT 1, Model) available for your subjects.</p>
            </a>

            <a href="hod_reports.php" class="dash-card card-other">
                <div class="icon-box" style="background: #F3E5F5; color: #7B1FA2;"><i class="fas fa-chart-bar"></i></div>
                <h3>NBA Attainment Reports</h3>
                <p>View consolidated attainment analysis based on the active version.</p>
            </a>

        </div>
    </div>

</body>
</html>