<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

// Security Check: HOD mattum thaan ulla varanum
if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') {
    header("Location: index.php");
    exit();
}

// Inga thaan error vanthathu - dept_code-ah course_code-nu mathitten
$course_code = $_SESSION['course_code'];

// Fetch subjects based on course_code (Department)
$sql = "SELECT subject_code, subject_name, regulation FROM subjects WHERE course_code = '$course_code' ORDER BY regulation DESC, subject_code ASC";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Subject - CO-PO Matrix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 40px; }
        .container { max-width: 950px; margin: auto; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        
        h2 { color: #b91c1c; border-bottom: 3px solid #fce4e4; padding-bottom: 15px; display: flex; align-items: center; gap: 12px; margin-top: 0; }
        p.desc { color: #666; margin-bottom: 25px; font-size: 0.95rem; }

        .sub-list { margin-top: 25px; }
        .sub-item { 
            display: flex; justify-content: space-between; align-items: center; 
            padding: 18px 25px; border: 1px solid #eee; border-radius: 12px; margin-bottom: 12px;
            transition: all 0.3s ease; text-decoration: none; color: #333;
            background: #fff;
        }
        
        .sub-item:hover { 
            border-color: #b91c1c; 
            background: #fff5f5; 
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(185, 28, 28, 0.1);
        }

        .sub-info { display: flex; align-items: center; gap: 15px; }
        .reg-badge { 
            background: #b91c1c; color: white; padding: 4px 12px; 
            border-radius: 6px; font-size: 0.75rem; font-weight: 700; 
            letter-spacing: 0.5px;
        }
        
        .sub-code { font-weight: 700; color: #1e293b; min-width: 90px; }
        .sub-name { color: #475569; font-weight: 500; }

        .btn-map { 
            background: #b91c1c; color: white; padding: 10px 20px; 
            border-radius: 8px; font-size: 0.85rem; font-weight: 600; 
            display: flex; align-items: center; gap: 8px; transition: 0.2s;
        }
        .sub-item:hover .btn-map { background: #991b1b; }

        .back-link { 
            display: inline-flex; align-items: center; gap: 8px;
            margin-bottom: 25px; color: #64748b; text-decoration: none; 
            font-weight: 600; font-size: 0.9rem; transition: 0.2s;
        }
        .back-link:hover { color: #b91c1c; }
        
        .empty-state { text-align: center; padding: 50px; color: #94a3b8; }
    </style>
</head>
<body>

<div class="container">
    <a href="hod_dashboard.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
    
    <h2><i class="fas fa-th-list"></i> Select Subject for CO-PO Matrix</h2>
    <p class="desc">Regulation-wise subjects list for <b><?= $course_code ?></b> Department. Mapping fix panna subject-ah click pannunga.</p>

    <div class="sub-list">
        <?php if($res && $res->num_rows > 0): ?>
            <?php while($row = $res->fetch_assoc()): ?>
                <a href="hod_co_po_matrix.php?sub_code=<?= urlencode($row['subject_code']) ?>" class="sub-item">
                    <div class="sub-info">
                        <span class="reg-badge"><?= $row['regulation'] ?></span>
                        <span class="sub-code"><?= $row['subject_code'] ?></span>
                        <span class="sub-name"><?= $row['subject_name'] ?></span>
                    </div>
                    <div class="btn-map">
                        Fix Matrix <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-folder-open fa-3x" style="margin-bottom: 15px;"></i>
                <p>No subjects found for department <b><?= $course_code ?></b>.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>