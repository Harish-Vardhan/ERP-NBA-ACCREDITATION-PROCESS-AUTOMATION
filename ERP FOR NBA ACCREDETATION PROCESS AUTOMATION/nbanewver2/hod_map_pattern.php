<?php
session_start();

if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "nba_erp_project");
$success_msg = "";
$error_msg = "";

// 1. Fetch Subjects
$subjects_query = $conn->query("SELECT subject_code, subject_name FROM subjects");

// 2. Fetch Batches
$batches_query = $conn->query("SELECT batch_year FROM student_batches");

// 3. Fetch Configured Exams (For JS)
$exams_query = $conn->query("SELECT subject_code, exam_name FROM nba_subject_exams");
$configured_exams = [];
while($row = $exams_query->fetch_assoc()) {
    $configured_exams[] = $row;
}

// 4. Fetch Master Patterns (For JS)
$patterns_query = $conn->query("SELECT pattern_id, pattern_name, subject_code, exam_name FROM nba_master_patterns");
$created_patterns = [];
while($row = $patterns_query->fetch_assoc()) {
    $created_patterns[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject_code = $_POST['subject_code'];
    $batch_year = $_POST['batch_year'];
    $exam_name = $_POST['exam_name'];
    $pattern_id = $_POST['pattern_id'];

    $conn->begin_transaction();
    try {
        // Just directly insert. Composite PK will automatically handle duplicates!
        $stmt = $conn->prepare("INSERT INTO nba_subject_exam_map (subject_code, batch_year, exam_name, pattern_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $subject_code, $batch_year, $exam_name, $pattern_id);
        $stmt->execute();
        $stmt->close();
        
        $conn->commit();
        $success_msg = "Pattern '$pattern_id' successfully mapped to $subject_code for the $batch_year Batch! 🚀";
    } catch (Exception $e) {
        $conn->rollback();
        $error_msg = "DB Error: " . $e->getMessage() . " (Mapping might already exist for this Batch & Exam)";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map Pattern - NBA ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f7f6; margin: 0; padding: 0; color: #333; }
        .navbar { background: #0288D1; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; }
        .navbar a { color: white; text-decoration: none; font-weight: 500; }
        .container { max-width: 800px; margin: 40px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        h2 { color: #2C3E50; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;}
        .form-group { margin-bottom: 20px; display: flex; flex-direction: column; }
        .form-group label { font-size: 0.95rem; font-weight: 600; margin-bottom: 8px; color: #555; }
        .form-group select { padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-family: 'Poppins'; outline: none; font-size: 1rem; }
        .form-group select:focus { border-color: #0288D1; box-shadow: 0 0 5px rgba(2, 136, 209, 0.2); }
        .btn-submit { width: 100%; background: #4CAF50; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; margin-top: 10px; transition: 0.3s;}
        .btn-submit:hover { background: #388E3C; }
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
        <h2><i class="fas fa-project-diagram"></i> Map Exam Pattern to Batch</h2>
        
        <?php if($success_msg) echo "<div class='alert-success'>$success_msg</div>"; ?>
        <?php if($error_msg) echo "<div class='alert-error'>$error_msg</div>"; ?>

        <form method="POST" action="">
            
            <div class="form-group">
                <label>Select Subject *</label>
                <select name="subject_code" id="subject_select" onchange="filterExams()" required>
                    <option value="">-- Choose Subject --</option>
                    <?php while($sub = $subjects_query->fetch_assoc()): ?>
                        <option value="<?= $sub['subject_code'] ?>">
                            <?= $sub['subject_code'] ?> - <?= $sub['subject_name'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Target Batch *</label>
                <select name="batch_year" required>
                    <option value="">-- Choose Batch --</option>
                    <?php while($b = $batches_query->fetch_assoc()): ?>
                        <option value="<?= $b['batch_year'] ?>"><?= $b['batch_year'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Select Exam *</label>
                <select name="exam_name" id="exam_select" onchange="filterPatterns()" required>
                    <option value="">-- Select Subject First --</option>
                </select>
            </div>

            <div class="form-group">
                <label>Select Master Pattern (Version) *</label>
                <select name="pattern_id" id="pattern_select" required>
                    <option value="">-- Select Exam First --</option>
                </select>
            </div>

            <button type="submit" class="btn-submit"><i class="fas fa-link"></i> Lock Mapping for Faculty</button>
        </form>
    </div>

    <script>
        const configuredExams = <?php echo json_encode($configured_exams); ?>;
        const createdPatterns = <?php echo json_encode($created_patterns); ?>;

        function filterExams() {
            const subjectCode = document.getElementById('subject_select').value;
            const examSelect = document.getElementById('exam_select');
            const patternSelect = document.getElementById('pattern_select');
            
            examSelect.innerHTML = '<option value="">-- Choose Exam --</option>';
            patternSelect.innerHTML = '<option value="">-- Select Exam First --</option>';

            let hasExams = false;
            configuredExams.forEach(exam => {
                if (exam.subject_code === subjectCode) {
                    const option = document.createElement('option');
                    option.value = exam.exam_name;
                    option.textContent = exam.exam_name;
                    examSelect.appendChild(option);
                    hasExams = true;
                }
            });

            if(!hasExams && subjectCode !== "") {
                examSelect.innerHTML = '<option value="">-- No Exams Setup for this Subject! --</option>';
            }
        }

        function filterPatterns() {
            const subjectCode = document.getElementById('subject_select').value;
            const examName = document.getElementById('exam_select').value;
            const patternSelect = document.getElementById('pattern_select');
            
            patternSelect.innerHTML = '<option value="">-- Choose Pattern Version --</option>';

            let hasPatterns = false;
            createdPatterns.forEach(pattern => {
                if (pattern.subject_code === subjectCode && pattern.exam_name === examName) {
                    const option = document.createElement('option');
                    option.value = pattern.pattern_id;
                    // Intha idathula thaan Pattern Name use aaguthu!
                    option.textContent = pattern.pattern_name + " (ID: " + pattern.pattern_id + ")";
                    patternSelect.appendChild(option);
                    hasPatterns = true;
                }
            });

            if(!hasPatterns && examName !== "") {
                patternSelect.innerHTML = '<option value="">-- No Patterns Created for this Exam! --</option>';
            }
        }
    </script>
</body>
</html>