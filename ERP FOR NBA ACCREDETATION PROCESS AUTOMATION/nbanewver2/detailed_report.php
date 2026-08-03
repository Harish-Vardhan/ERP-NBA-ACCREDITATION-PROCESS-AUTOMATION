<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if (!isset($_GET['sub_code']) || !isset($_GET['exam_name'])) {
    die("Missing parameters!");
}

$sub_code = $_GET['sub_code'];
$batch = $_GET['batch'];
$exam_name = $_GET['exam_name'];

// 1. Fetch Subject & Faculty Details
$sub_res = $conn->query("SELECT s.subject_name, f.name as fac_name FROM subjects s 
    JOIN allocations a ON s.subject_code = a.subject_code 
    JOIN faculty f ON a.faculty_id = f.faculty_id 
    WHERE s.subject_code = '$sub_code' AND a.batch_year = '$batch' LIMIT 1");
$details = $sub_res->fetch_assoc();

// 2. Fetch Pattern ID and Official Total Marks (to fix the 82 marks issue)
$pat_res = $conn->query("SELECT DISTINCT pattern_id, total_marks FROM nba_master_patterns 
                         WHERE subject_code='$sub_code' AND exam_name='$exam_name' LIMIT 1");
$pat_data = $pat_res->fetch_assoc();
$pid = $pat_data['pattern_id'];
$official_total = $pat_data['total_marks'] ?? 50; // Correct Exam Total (e.g., 50)

// 3. Fetch Questions - Using DISTINCT to avoid duplicate counts in the header
$q_sql = "SELECT DISTINCT section_id, question_no, sub_question_no, co_level 
          FROM nba_assessment_questions 
          WHERE subject_code = '$sub_code' AND exam_name = '$exam_name' 
          ORDER BY section_id, question_no, sub_question_no";
$q_res = $conn->query($q_sql);
$questions = $q_res->fetch_all(MYSQLI_ASSOC);

// 4. Fetch Students
$stu_res = $conn->query("SELECT reg_no, name FROM students WHERE batch_year = '$batch' ORDER BY reg_no ASC");
$students = $stu_res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $exam_name ?> Detailed Attainment Sheet</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 15px; font-size: 11px; color: #333; }
        .report-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .report-table th, .report-table td { border: 1px solid #000; padding: 5px; text-align: center; }
        
        /* Excel Style Colors */
        .header-bg { background-color: #f2f2f2; font-weight: bold; }
        .co-bg { background-color: #FFF9C4; font-weight: bold; } /* Yellow for CO Row */
        .max-mark-bg { background-color: #E1F5FE; font-weight: bold; } /* Light Blue for Max Mark Row */
        
        .title-section { text-align: center; margin-bottom: 20px; }
        .college-name { font-size: 16px; font-weight: bold; color: #01579b; }
        .text-left { text-align: left; padding-left: 8px; }
        .total-cell { font-weight: bold; background-color: #e8f5e9; }

        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

<div class="title-section">
    <div class="college-name">NANJIAH LINGAMMAL POLYTECHNIC COLLEGE, METTUPALAYAM</div>
    <div style="font-weight:bold; font-size:13px; margin-top:5px;">DETAILED ATTAINMENT SHEET - <?= strtoupper($exam_name) ?></div>
    <div style="margin-top:8px;">
        <b>Subject:</b> <?= $sub_code ?> - <?= $details['subject_name'] ?> | 
        <b>Batch:</b> <?= $batch ?> | 
        <b>Staff:</b> <?= $details['fac_name'] ?>
    </div>
</div>

<table class="report-table">
    <thead>
        <tr class="header-bg">
            <th style="width:40px;">SI.NO</th>
            <th style="width:90px;">REG NO</th>
            <th style="width:200px;">NAME</th>
            <?php foreach($questions as $q): 
                $label = $q['question_no'] . ($q['sub_question_no'] ? "(" . $q['sub_question_no'] . ")" : "");
                echo "<th>$label</th>";
            endforeach; ?>
            <th style="width:60px;">TOTAL</th>
        </tr>

        <tr class="co-bg">
            <td colspan="3">COURSE OUTCOME (CO)</td>
            <?php foreach($questions as $q) echo "<td>".$q['co_level']."</td>"; ?>
            <td>-</td>
        </tr>

        <tr class="max-mark-bg">
            <td colspan="3">MAXIMUM MARKS</td>
            <?php 
            foreach($questions as $q):
                $sid = $q['section_id'];
                // Get marks per question for this specific section
                $m_res = $conn->query("SELECT marks_per_question FROM nba_pattern_sections WHERE pattern_id='$pid' AND section_id='$sid' LIMIT 1");
                $m = $m_res->fetch_assoc()['marks_per_question'];
                echo "<td>$m</td>";
            endforeach; ?>
            <td class="total-cell"><?= $official_total ?></td>
        </tr>
    </thead>
    <tbody>
        <?php 
        $si = 1;
        foreach($students as $s): 
            $reg = $s['reg_no'];
            $row_total = 0;
            $marks_list = [];
        ?>
        <tr>
            <td><?= $si++ ?></td>
            <td><?= $reg ?></td>
            <td class="text-left"><?= $s['name'] ?></td>
            <?php foreach($questions as $q): 
                $sid = $q['section_id']; $qn = $q['question_no']; $sq = $q['sub_question_no'];
                
                // Fetch student marks from nba_marks_entry
                $m_sql = "SELECT marks_obtained FROM nba_marks_entry 
                          WHERE reg_no='$reg' AND exam_name='$exam_name' 
                          AND section_id='$sid' AND question_no='$qn' 
                          AND subject_code='$sub_code'";
                if($sq) $m_sql .= " AND sub_question_no='$sq'";
                
                $mark = $conn->query($m_sql)->fetch_assoc()['marks_obtained'] ?? 0;
                $row_total += (float)$mark;
                echo "<td>" . ($mark == 0 ? "-" : $mark) . "</td>";
            endforeach; ?>
            <td class="total-cell"><?= $row_total ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div style="margin-top:40px; display:flex; justify-content: space-between; font-weight:bold;">
    <div>Faculty Incharge</div>
    <div>HOD / CSE</div>
    <div>Principal</div>
</div>

<div class="no-print" style="margin-top:30px; text-align:center;">
    <button onclick="window.print()" style="padding:12px 25px; background:#0288D1; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold;">
        <i class="fas fa-print"></i> Print Report / Save as PDF
    </button>
</div>

</body>
</html>