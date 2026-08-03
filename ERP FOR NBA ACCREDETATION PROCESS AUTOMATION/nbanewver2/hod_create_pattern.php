<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

// Security Check
if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') {
    header("Location: index.php");
    exit();
}

$hod_course_code = $_SESSION['course_code'];

// 1. Fetching Data for Dropdowns
$versions = $conn->query("SELECT version_id, version_name FROM nba_pattern_versions WHERE course_code = '$hod_course_code' ORDER BY created_at DESC");
$subjects = $conn->query("SELECT subject_code, subject_name FROM subjects WHERE course_code = '$hod_course_code'");

$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $v_id = $_POST['version_id'];
    $sub_code = $_POST['subject_code'];
    $exam_name = $_POST['exam_name'];
    $p_id = $_POST['pattern_id']; 
    $p_name = $_POST['pattern_name'];
    $total_marks = (float)$_POST['total_marks'];
    $f_id = $_SESSION['faculty_id'];

    // --- NEW PHP TALLY LOGIC ---
    $sec_names = $_POST['section_name'];
    $m_qs = $_POST['mandatory_to_answer'];
    $m_p_q = $_POST['marks_per_question'];
    $calculated_total = 0;

    for ($i = 0; $i < count($sec_names); $i++) {
        $calculated_total += ((int)$m_qs[$i] * (float)$m_p_q[$i]);
    }

    if ($calculated_total != $total_marks) {
        $error_msg = "Error: Total marks tally failed! Header marks: $total_marks, Calculated: $calculated_total. Please check your section marks.";
    } else {
        $conn->begin_transaction();
        try {
            // A. Insert Master Pattern
            $stmt1 = $conn->prepare("INSERT INTO nba_master_patterns (pattern_id, version_id, subject_code, exam_name, pattern_name, total_marks, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt1->bind_param("sssssis", $p_id, $v_id, $sub_code, $exam_name, $p_name, $total_marks, $f_id);
            $stmt1->execute();

            // B. Insert Sections (Dynamic)
            $sec_ids = $_POST['section_id'];
            $t_qs = $_POST['total_questions'];
            $is_exercise_list = $_POST['is_exercise'] ?? [];

            $stmt2 = $conn->prepare("INSERT INTO nba_pattern_sections (section_id, pattern_id, section_name, total_questions, mandatory_to_answer, marks_per_question, is_exercise) VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            for ($i = 0; $i < count($sec_names); $i++) {
                $is_ex = isset($is_exercise_list[$i]) ? 1 : 0;
                $stmt2->bind_param("sssidii", $sec_ids[$i], $p_id, $sec_names[$i], $t_qs[$i], $m_qs[$i], $m_p_q[$i], $is_ex);
                $stmt2->execute();
            }

            $conn->commit();
            $success_msg = "Pattern '$p_id' saved successfully with Exercise logic! 🎯";
        } catch (Exception $e) {
            $conn->rollback();
            $error_msg = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set Subject Pattern - NBA ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins'; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1250px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .row { display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
        .col { flex: 1; min-width: 250px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #444; font-size: 0.9rem; }
        select, input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .section-card { background: #fafafa; border: 1px solid #eee; padding: 20px; border-radius: 10px; margin-top: 20px; }
        .section-row { display: flex; gap: 12px; background: white; padding: 15px; border-radius: 8px; margin-top: 10px; border: 1px solid #eee; align-items: flex-end; position: relative; }
        .btn-add { background: #4CAF50; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; float: right; }
        .btn-save { width: 100%; background: #0288D1; color: white; padding: 15px; border: none; border-radius: 8px; font-weight: bold; font-size: 1.1rem; cursor: pointer; margin-top: 30px; }
        .qn-range { background: #fff3e0; color: #e65100; padding: 10px; border-radius: 6px; font-weight: bold; min-width: 130px; text-align: center; font-size: 0.85rem; border: 1px solid #ffe0b2; }
        .input-group { flex: 1; display: flex; flex-direction: column; }
        .exercise-toggle { display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 80px; }
        .exercise-toggle input { width: 20px; height: 20px; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #f4f7f6; padding-bottom: 15px;">
        <h2><i class="fas fa-layer-group"></i> Define Question Paper Pattern</h2>
        <a href="hod_dashboard.php" style="text-decoration: none; color: #0288D1; font-weight: 600;"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <?php if($success_msg) echo "<div style='background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:8px; margin-bottom:20px;'>$success_msg</div>"; ?>
    <?php if($error_msg) echo "<div style='background:#ffebee; color:#c62828; padding:15px; border-radius:8px; margin-bottom:20px;'>$error_msg</div>"; ?>

    <form method="POST" onsubmit="return validateTotalMarks()">
        <div class="row">
            <div class="col">
                <label>Pattern Version *</label>
                <select name="version_id" required>
                    <option value="">-- Select Active Version --</option>
                    <?php while($v = $versions->fetch_assoc()) echo "<option value='{$v['version_id']}'>{$v['version_id']} ({$v['version_name']})</option>"; ?>
                </select>
            </div>
            <div class="col">
                <label>Select Subject *</label>
                <select name="subject_code" id="subject_select" onchange="fetchExams(this.value)" required>
                    <option value="">-- Choose Subject --</option>
                    <?php while($s = $subjects->fetch_assoc()) echo "<option value='{$s['subject_code']}'>{$s['subject_code']} - {$s['subject_name']}</option>"; ?>
                </select>
            </div>
            <div class="col">
                <label>Exam Name *</label>
                <select name="exam_name" id="exam_dropdown" required>
                    <option value="">-- First Select Subject --</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Pattern Unique ID *</label>
                <input type="text" name="pattern_id" placeholder="Ex: CS3351_CAT1_V1" required>
            </div>
            <div class="col">
                <label>Pattern Description *</label>
                <input type="text" name="pattern_name" placeholder="Ex: 50 Marks Pattern" required>
            </div>
            <div class="col">
                <label>Total Exam Marks *</label>
                <input type="number" name="total_marks" id="header_total_marks" placeholder="Ex: 50" required>
            </div>
        </div>

        <div class="section-card">
            <button type="button" class="btn-add" onclick="addSection()">+ Add New Part</button>
            <h3 style="margin-top:0;"><i class="fas fa-list-ol"></i> Question Paper Parts & Exercises</h3>
            
            <div id="section_container">
                <div class="section-row" data-index="0">
                    <div class="input-group">
                        <label>Section ID</label>
                        <input type="text" name="section_id[]" placeholder="Ex: SEC-A" required>
                    </div>
                    <div class="input-group" style="flex:2;">
                        <label>Part Heading</label>
                        <input type="text" name="section_name[]" placeholder="Ex: Part-A" required>
                    </div>
                    <div class="input-group">
                        <label>Total Qns</label>
                        <input type="number" name="total_questions[]" class="total-qns" oninput="updateQnNumbers()" required>
                    </div>
                    <div class="input-group">
                        <label>Mandatory</label>
                        <input type="number" name="mandatory_to_answer[]" class="mandatory-qns" required>
                    </div>
                    <div class="input-group">
                        <label>Marks/Qn</label>
                        <input type="number" step="0.5" name="marks_per_question[]" class="marks-per-qn" required>
                    </div>
                    <div class="exercise-toggle">
                        <label style="font-size:0.75rem;">Integrated?</label>
                        <input type="checkbox" name="is_exercise[0]" onchange="updateQnNumbers()">
                    </div>
                    <div class="qn-range">Qns: 1 - ...</div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-save">Save & Finalize Pattern</button>
    </form>
</div>

<script>
// --- NEW CLIENT SIDE VALIDATION ---
function validateTotalMarks() {
    const headerTotal = parseFloat(document.getElementById('header_total_marks').value) || 0;
    const mandatoryInputs = document.querySelectorAll('.mandatory-qns');
    const marksInputs = document.querySelectorAll('.marks-per-qn');
    let calculatedTotal = 0;

    mandatoryInputs.forEach((input, index) => {
        const m = parseInt(input.value) || 0;
        const p = parseFloat(marksInputs[index].value) || 0;
        calculatedTotal += (m * p);
    });

    if (calculatedTotal !== headerTotal) {
        alert("Error: Total marks mismatch!\nHeader marks: " + headerTotal + "\nCalculated total: " + calculatedTotal + "\nPlease ensure Section Marks tally with Total Exam Marks.");
        return false;
    }
    return true;
}

function fetchExams(subjectCode) {
    const examDropdown = document.getElementById('exam_dropdown');
    if (!subjectCode) {
        examDropdown.innerHTML = '<option value="">-- First Select Subject --</option>';
        return;
    }
    fetch('get_exams.php?subject_code=' + subjectCode)
        .then(response => response.json())
        .then(data => {
            examDropdown.innerHTML = '<option value="">-- Choose Exam --</option>';
            data.forEach(exam => {
                let option = document.createElement('option');
                option.value = exam; option.textContent = exam;
                examDropdown.appendChild(option);
            });
        });
}

function updateQnNumbers() {
    const rows = document.querySelectorAll('.section-row');
    let currentStart = 1;

    rows.forEach(row => {
        const totalInput = row.querySelector('.total-qns');
        const rangeDisplay = row.querySelector('.qn-range');
        const exerciseCheck = row.querySelector('input[type="checkbox"]');
        const count = parseInt(totalInput.value) || 0;

        if (count > 0) {
            if (exerciseCheck.checked) {
                rangeDisplay.innerText = `Qns: ${currentStart} (a to ${String.fromCharCode(96 + count)})`;
                currentStart++;
            } else {
                let currentEnd = currentStart + count - 1;
                rangeDisplay.innerText = `Qns: ${currentStart} - ${currentEnd}`;
                currentStart = currentEnd + 1;
            }
        } else {
            rangeDisplay.innerText = `Qns: ${currentStart} - ...`;
        }
    });
}

function addSection() {
    const container = document.getElementById('section_container');
    const index = document.querySelectorAll('.section-row').length;
    const div = document.createElement('div');
    div.className = 'section-row';
    div.innerHTML = `
        <div class="input-group">
            <label>Section ID</label>
            <input type="text" name="section_id[]" required>
        </div>
        <div class="input-group" style="flex:2;">
            <label>Part Heading</label>
            <input type="text" name="section_name[]" required>
        </div>
        <div class="input-group">
            <label>Total Qns</label>
            <input type="number" name="total_questions[]" class="total-qns" oninput="updateQnNumbers()" required>
        </div>
        <div class="input-group">
            <label>Mandatory</label>
            <input type="number" name="mandatory_to_answer[]" class="mandatory-qns" required>
        </div>
        <div class="input-group">
            <label>Marks/Qn</label>
            <input type="number" step="0.5" name="marks_per_question[]" class="marks-per-qn" required>
        </div>
        <div class="exercise-toggle">
            <label style="font-size:0.75rem;">Integrated?</label>
            <input type="checkbox" name="is_exercise[${index}]" onchange="updateQnNumbers()">
        </div>
        <div class="qn-range">Qns: ...</div>
        <button type="button" onclick="this.parentElement.remove(); updateQnNumbers();" style="background:#ff5252; color:white; border:none; padding:10px; border-radius:8px; cursor:pointer;"><i class="fas fa-trash"></i></button>
    `;
    container.appendChild(div);
    updateQnNumbers();
}
</script>

</body>
</html>