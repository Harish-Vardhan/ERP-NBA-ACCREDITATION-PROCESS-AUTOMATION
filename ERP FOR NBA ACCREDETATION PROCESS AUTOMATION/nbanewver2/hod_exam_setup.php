<?php
session_start();

if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "nba_erp_project");
$success_msg = "";
$error_msg = "";

$subjects_query = $conn->query("SELECT subject_code, subject_name FROM subjects");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject_code = $_POST['subject_code'];
    $exam_names = $_POST['exam_name']; 

    $conn->begin_transaction();

    try {
        // Just Subject Code & Exam Name thaan. No IDs!
        $stmt = $conn->prepare("INSERT INTO nba_subject_exams (subject_code, exam_name) VALUES (?, ?)");
        
        for ($i = 0; $i < count($exam_names); $i++) {
            $e_name = $exam_names[$i];
            
            $stmt->bind_param("ss", $subject_code, $e_name);
            $stmt->execute();
        }
        
        $stmt->close();
        $conn->commit();
        $success_msg = "Exams configured successfully! Clean & Strict DB rules applied. 🔥";
        
    } catch (Exception $e) {
        $conn->rollback();
        $error_msg = "DB Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Setup - NBA ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; color: #333; }
        .navbar { background: #0288D1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar a { color: white; text-decoration: none; font-weight: 500; }
        .container { max-width: 800px; margin: 40px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        h2 { color: #2C3E50; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;}
        
        .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-group { flex: 1; display: flex; flex-direction: column; }
        .form-group label { font-size: 0.95rem; font-weight: 600; margin-bottom: 8px; color: #555; }
        .form-group select, .form-group input { padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-family: 'Poppins'; outline: none; font-size: 1rem; }
        .form-group select:focus, .form-group input:focus { border-color: #0288D1; }
        
        .exam-box { background: #F8FDFF; border: 1px dashed #0288D1; padding: 20px; border-radius: 8px; margin-top: 10px; }
        .exam-row { display: flex; gap: 15px; margin-bottom: 15px; align-items: center;}
        .exam-row input { flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-family: 'Poppins'; font-size: 1rem; }
        
        .btn-add { background: #4CAF50; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; margin-bottom: 15px;}
        .btn-remove { background: #F44336; color: white; border: none; padding: 12px 15px; border-radius: 6px; cursor: pointer; }
        
        .btn-submit { width: 100%; background: #0288D1; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; margin-top: 20px; transition: 0.3s;}
        .btn-submit:hover { background: #0277BD; }
        
        .alert-success { background: #E8F5E9; color: #2E7D32; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 600;}
        .alert-error { background: #FFEBEE; color: #C62828; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 600;}
    </style>
</head>
<body>

    <div class="navbar">
        <div style="font-size: 1.2rem; font-weight: bold;"><i class="fas fa-university"></i> NBA ERP - HOD Panel</div>
        <a href="hod_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="container">
        <h2><i class="fas fa-tasks"></i> Configure Exams for Subject</h2>
        
        <?php if($success_msg) echo "<div class='alert-success'>$success_msg</div>"; ?>
        <?php if($error_msg) echo "<div class='alert-error'>$error_msg</div>"; ?>

        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label>Select Subject *</label>
                    <select name="subject_code" required>
                        <option value="">-- Choose Subject --</option>
                        <?php while($sub = $subjects_query->fetch_assoc()): ?>
                            <option value="<?= $sub['subject_code'] ?>"><?= $sub['subject_code'] ?> - <?= $sub['subject_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="exam-box">
                <button type="button" class="btn-add" onclick="addExam()"><i class="fas fa-plus"></i> Add New Exam Component</button>
                
                <div id="exams-container">
                    <div class="exam-row">
                        <input type="text" name="exam_name[]" placeholder="Exam Name (e.g., CAT 1)" required>
                        <button type="button" class="btn-remove" disabled style="opacity:0.5;"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Save Exam Configuration</button>
        </form>
    </div>

    <script>
        function addExam() {
            const container = document.getElementById('exams-container');
            const row = document.createElement('div');
            row.className = 'exam-row';
            row.innerHTML = `
                <input type="text" name="exam_name[]" placeholder="Exam Name (e.g., CAT 2)" required>
                <button type="button" class="btn-remove" onclick="this.parentElement.remove()"><i class="fas fa-trash"></i></button>
            `;
            container.appendChild(row);
        }
    </script>
</body>
</html>