<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if (!isset($_SESSION['faculty_id'])) { header("Location: index.php"); exit(); }

// 1. GET PARAMETERS
$sub_code = $_GET['sub_code'];
$batch = $_GET['batch'];
$exam_name = $_GET['exam_name'];
$current_idx = isset($_GET['idx']) ? (int)$_GET['idx'] : 0;

// 2. FETCH STUDENT FOR CURRENT INDEX
$stu_sql = "SELECT reg_no, name FROM students WHERE batch_year = '$batch' ORDER BY reg_no ASC";
$stu_res = $conn->query($stu_sql);
$students = $stu_res->fetch_all(MYSQLI_ASSOC);
$total_students = count($students);
$current_student = $students[$current_idx];
$reg_no = $current_student['reg_no'];

// 3. FETCH PATTERN ID & LIMITS (Using Table linked to Procedures logic)
// Inga pattern_id auto-ah mapping table-la irundhu edukirom
$pat_query = $conn->query("SELECT DISTINCT pattern_id FROM nba_assessment_questions 
                           WHERE subject_code = '$sub_code' AND exam_name = '$exam_name' LIMIT 1");
$pat_data = $pat_query->fetch_assoc();
$pattern_id = $pat_data['pattern_id'] ?? '';

// Pattern Sections (HOD set panna Rules/Limits inga irundhu varum)
$sec_sql = "SELECT * FROM nba_pattern_sections WHERE pattern_id = '$pattern_id' ORDER BY section_id ASC";
$sec_res = $conn->query($sec_sql);

$parts_data = [];
$total_exam_max = 0;
$part_limits_js = [];

while ($sec = $sec_res->fetch_assoc()) {
    $sid = $sec['section_id'];
    $parts_data[$sid] = [
        'name' => $sec['section_name'],
        'max_mark' => $sec['marks_per_question'],
        'limit' => $sec['mandatory_to_answer'],
        'total_qs' => $sec['total_questions'],
        'is_ex' => $sec['is_exercise']
    ];
    $total_exam_max += ($sec['mandatory_to_answer'] * $sec['marks_per_question']);
    $part_limits_js[$sid] = $sec['mandatory_to_answer'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Entry - <?= $reg_no ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins'; background: #f8fafc; margin: 0; overflow: hidden; height: 100vh; display: flex; flex-direction: column; }
        .header { background: white; padding: 15px 35px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .content { flex: 1; display: flex; gap: 20px; padding: 25px; overflow-x: auto; align-items: flex-start; }
        .part-col { min-width: 330px; background: white; border-radius: 15px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; max-height: 90%; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .col-header { background: #f1f5f9; padding: 15px; border-radius: 15px 15px 0 0; border-bottom: 2px solid #e2e8f0; }
        .q-container { overflow-y: auto; flex: 1; padding: 10px; }
        .q-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 15px; border-bottom: 1px solid #f1f5f9; }
        .mark-box { width: 65px; padding: 8px; text-align: center; border: 2px solid #cbd5e0; border-radius: 8px; font-weight: bold; font-size: 1rem; color: #1e293b; }
        .footer { background: white; padding: 15px; display: flex; justify-content: center; gap: 25px; border-top: 1px solid #e2e8f0; }
        .btn { padding: 12px 30px; border-radius: 10px; border: none; color: white; cursor: pointer; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 10px; transition: 0.2s; }
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }
    </style>
</head>
<body>

<div class="header">
    <div>
        <h3 style="margin:0; color:#0288D1;"><?= $reg_no ?> - <?= $current_student['name'] ?></h3>
        <small style="color:#64748b;">Exam: <b><?= $exam_name ?></b> | Pattern ID: <b><?= $pattern_id ?></b></small>
    </div>
    <div style="background:#dcfce7; color:#166534; padding:10px 25px; border-radius:30px; font-weight:800; border:1px solid #bbf7d0;">
        Total Marks: <span id="live-total">0</span> / <?= $total_exam_max ?>
    </div>
</div>

<form id="markForm" method="POST" action="save_student_marks.php" class="content">
    <input type="hidden" name="sub_code" value="<?= $sub_code ?>">
    <input type="hidden" name="batch" value="<?= $batch ?>">
    <input type="hidden" name="exam_name" value="<?= $exam_name ?>">
    <input type="hidden" name="pattern_id" value="<?= $pattern_id ?>">
    <input type="hidden" name="reg_no" value="<?= $reg_no ?>">
    <input type="hidden" name="idx" value="<?= $current_idx ?>">
    <input type="hidden" name="total_students" value="<?= $total_students ?>">

    <?php 
    $global_q_no = 1;
    foreach ($parts_data as $sid => $pdata): 
    ?>
        <div class="part-col">
            <div class="col-header">
                <div style="font-weight:700; color:#334155; font-size:1.1rem;"><?= $pdata['name'] ?></div>
                <small style="color:#64748b;">Rule: Any <b><?= $pdata['limit'] ?></b> Questions (Max <?= $pdata['max_mark'] ?>M/Q)</small>
            </div>
            
            <div class="q-container">
            <?php for ($i = 1; $i <= $pdata['total_qs']; $i++): 
                // FETCH MAPPING INFO (CO/Blooms)
                $map_res = $conn->query("SELECT co_level, blooms_level, sub_question_no FROM nba_assessment_questions 
                                         WHERE subject_code='$sub_code' AND exam_name='$exam_name' 
                                         AND section_id='$sid' AND question_no='$i' LIMIT 1");
                $map = $map_res->fetch_assoc();
                
                $label = ($pdata['is_ex'] == 1) ? "Q$global_q_no(".($map['sub_question_no'] ?? 'a').")" : "Q$global_q_no";
                $q_key = $sid . "_Q" . $i . (isset($map['sub_question_no']) ? "_S".$map['sub_question_no'] : "");
                
                // FETCH PREVIOUSLY SAVED MARKS (From nba_marks_entry)
                $m_res = $conn->query("SELECT marks_obtained FROM nba_marks_entry 
                                       WHERE reg_no='$reg_no' AND subject_code='$sub_code' AND exam_name='$exam_name' 
                                       AND section_id='$sid' AND question_no='$i'");
                $val = ($m_res && $m_res->num_rows > 0) ? $m_res->fetch_assoc()['marks_obtained'] : '';
            ?>
                <div class="q-item">
                    <div>
                        <div style="font-weight:700; color:#475569;"><?= $label ?></div>
                        <small style="color: #94a3b8; font-weight:600;"><?= ($map['co_level'] ?? '-') ?> | <?= ($map['blooms_level'] ?? '-') ?></small>
                    </div>
                    <input type="number" step="0.5" class="mark-box" 
                           name="marks[<?= $q_key ?>]" value="<?= $val ?>" 
                           data-max="<?= $pdata['max_mark'] ?>" 
                           data-part-id="<?= $sid ?>" oninput="updateTotal(this)">
                </div>
            <?php 
                if ($pdata['is_ex'] == 0) $global_q_no++;
            endfor; 
            if ($pdata['is_ex'] == 1) $global_q_no++;
            ?>
            </div>
        </div>
    <?php endforeach; ?>
</form>

<div class="footer">
    <a href="faculty_dashboard.php" class="btn" style="background: #64748b;"><i class="fas fa-sign-out-alt"></i> Exit</a>
    <div style="display:flex; gap:15px;">
        <?php if($current_idx > 0): ?>
            <button type="submit" form="markForm" name="action" value="prev" class="btn" style="background: #334155;"><i class="fas fa-chevron-left"></i> Previous</button>
        <?php endif; ?>
        <button type="submit" form="markForm" name="action" value="next" class="btn" style="background: #0288D1;">
            <?= ($current_idx + 1 == $total_students) ? 'Final Save & Finish' : 'Save & Next Student' ?> <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</div>

<script>
    const limits = <?= json_encode($part_limits_js); ?>;
    function updateTotal(inputEl) {
        let grandTotal = 0;
        const inputs = document.querySelectorAll('.mark-box');
        
        if(inputEl && inputEl.value !== "") {
            let pid = inputEl.dataset.partId;
            let filled = Array.from(document.querySelectorAll(`.mark-box[data-part-id="${pid}"]`)).filter(i => i.value !== "").length;
            if(filled > limits[pid]) {
                alert("⚠️ Section Limit Exceeded!\nYou can only enter " + limits[pid] + " questions in this part.");
                inputEl.value = "";
            }
        }

        inputs.forEach(input => {
            let val = parseFloat(input.value) || 0;
            let max = parseFloat(input.dataset.max);
            if(val > max) { alert("Max marks allowed is " + max); input.value = ""; val = 0; }
            grandTotal += val;
        });
        document.getElementById('live-total').innerText = grandTotal;
    }
    window.onload = () => updateTotal(null);
</script>

</body>
</html>