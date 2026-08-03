<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

// Security Check
if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') {
    header("Location: index.php");
    exit();
}

$hod_course_code = $_SESSION['course_code'];
$success_msg = "";

// Version-ah activate panra logic
if (isset($_GET['activate'])) {
    $v_id = $_GET['activate'];
    
    // 1. First, intha department-oda ella versions-aiyum deactivate pannu
    $conn->query("UPDATE nba_pattern_versions SET is_active = 0 WHERE course_code = '$hod_course_code'");
    
    // 2. Ippo selected version-ah mattum activate pannu
    $stmt = $conn->prepare("UPDATE nba_pattern_versions SET is_active = 1 WHERE version_id = ? AND course_code = ?");
    $stmt->bind_param("ss", $v_id, $hod_course_code);
    
    if ($stmt->execute()) {
        $success_msg = "Version '$v_id' is now ACTIVE! Faculty will use this pattern. 🚀";
    }
}

// Fetch all versions for this department to show in table
$versions = $conn->query("SELECT * FROM nba_pattern_versions WHERE course_code = '$hod_course_code' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activate Version - NBA ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins'; background: #f4f7f6; padding: 40px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #555; }
        .status-active { background: #E8F5E9; color: #2E7D32; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .status-inactive { background: #FFEBEE; color: #C62828; padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .btn-activate { background: #0288D1; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: bold; }
        .btn-disabled { background: #ccc; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; cursor: not-allowed; }
        .alert { padding: 15px; background: #E3F2FD; color: #0D47A1; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #0288D1; }
    </style>
</head>
<body>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2><i class="fas fa-toggle-on"></i> 3. Activate Regulation Version</h2>
        <a href="hod_dashboard.php" style="text-decoration: none; color: #0288D1; font-weight: 600;"><i class="fas fa-arrow-left"></i> Dashboard</a>
    </div>

    <p style="color: #666;">Select which version should be used by Faculty members for mark entry.</p>

    <?php if($success_msg) echo "<div class='alert'>$success_msg</div>"; ?>

    <table>
        <thead>
            <tr>
                <th>Version ID</th>
                <th>Description</th>
                <th>Created Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $versions->fetch_assoc()): ?>
            <tr>
                <td><strong><?= $row['version_id'] ?></strong></td>
                <td><?= $row['version_name'] ?></td>
                <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                <td>
                    <?php if($row['is_active']): ?>
                        <span class="status-active"><i class="fas fa-check-circle"></i> Active</span>
                    <?php else: ?>
                        <span class="status-inactive">Inactive</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($row['is_active']): ?>
                        <span class="btn-disabled">Currently Active</span>
                    <?php else: ?>
                        <a href="?activate=<?= $row['version_id'] ?>" class="btn-activate" onclick="return confirm('Switch to this version?')">Activate</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>