<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

$sub_code = $_GET['sub_code'];
$exam_name = $_GET['exam_name']; // CAT 1, CAT 2 etc.
$regulation = $_GET['regulation'];

// 1. Fetch Exam Weightage (How many marks for each CO in this exam)
$q_sql = "SELECT co_level, SUM(marks_per_question) as co_weight 
          FROM nba_assessment_questions q
          JOIN nba_pattern_sections s ON q.pattern_id = s.pattern_id AND q.section_id = s.section_id
          WHERE q.subject_code = '$sub_code' AND q.exam_name = '$exam_name'
          GROUP BY co_level";
$q_res = $conn->query($q_sql);

$exam_co_weights = [];
while($row = $q_res->fetch_assoc()) {
    $exam_co_weights[$row['co_level']] = $row['co_weight'];
}

// 2. Fetch HOD Fixed Matrix for PO Contribution
$matrix_sql = "SELECT * FROM nba_co_po_matrix WHERE subject_code='$sub_code' AND regulation='$regulation'";
$matrix_res = $conn->query($matrix_sql);

$po_contribution = array_fill(1, 12, 0); // Initialize PO1 to PO12
$co_mapped_count = array_fill(1, 12, 0);

while($m = $matrix_res->fetch_assoc()) {
    $co = $m['co_id'];
    if(isset($exam_co_weights[$co])) {
        for($i=1; $i<=12; $i++) {
            $po_val = $m["po$i"];
            if($po_val > 0) {
                // Calculation: Exam CO Weight * Matrix Level
                $po_contribution[$i] += ($exam_co_weights[$co] * $po_val);
                $co_mapped_count[$i]++;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exam Analytics - <?= $exam_name ?></title>
    <style>
        .container { font-family: 'Poppins', sans-serif; padding: 20px; }
        .grid { display: flex; gap: 20px; margin-top: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); flex: 1; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #f8fafc; color: #b91c1c; }
        .highlight { font-weight: bold; color: #0288D1; }
    </style>
</head>
<body>
<div class="container">
    <h2>Analysis for <?= $exam_name ?> (<?= $sub_code ?>)</h2>

    <div class="grid">
        <div class="card">
            <h3><i class="fas fa-bullseye"></i> CO Weightage in Exam</h3>
            <table>
                <tr><th>Course Outcome</th><th>Marks Allocated</th><th>% Weightage</th></tr>
                <?php 
                $total_exam_marks = array_sum($exam_co_weights);
                foreach($exam_co_weights as $co => $mark): 
                ?>
                <tr>
                    <td><?= $co ?></td>
                    <td><?= $mark ?></td>
                    <td><?= number_format(($mark/$total_exam_marks)*100, 1) ?>%</td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="card">
            <h3><i class="fas fa-chart-line"></i> PO Contribution Impact</h3>
            <table>
                <tr><th>PO</th><th>Weighted Score</th><th>Impact Level</th></tr>
                <?php for($i=1; $i<=12; $i++): 
                    $score = $po_contribution[$i];
                    if($score > 0):
                ?>
                <tr>
                    <td>PO<?= $i ?></td>
                    <td><?= $score ?></td>
                    <td class="highlight"><?= ($score > ($total_exam_marks*2)) ? 'High' : 'Moderate' ?></td>
                </tr>
                <?php endif; endfor; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>