<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if (!isset($_SESSION['faculty_id'])) {
    header("Location: index.php"); exit();
}

$sub_code = $_GET['sub_code'];
$batch = $_GET['batch'];

// 1. Fetch Subject & Faculty Details
$details = $conn->query("SELECT s.subject_name, f.name as faculty_name 
    FROM subjects s 
    JOIN allocations a ON s.subject_code = a.subject_code 
    JOIN faculty f ON a.faculty_id = f.faculty_id 
    WHERE s.subject_code = '$sub_code' AND a.batch_year = '$batch' LIMIT 1")->fetch_assoc();

// --- STEP 2: INTERNAL ATTAINMENT (40% Weightage) ---
$exams = ['CAT 1', 'CAT 2', 'MODEL'];
$internal_co_attainment = ['CO1'=>0, 'CO2'=>0, 'CO3'=>0, 'CO4'=>0, 'CO5'=>0];
$exam_found_count = 0;

foreach($exams as $ename) {
    // API call to your direct analysis logic
    $url = "http://localhost/nbanewver2/get_exam_co_analysis.php?sub_code=$sub_code&exam_name=".urlencode($ename);
    $json = @file_get_contents($url);
    $data = json_decode($json, true);
    
    if($data && !isset($data['error'])) {
        foreach($data as $co => $val) {
            $internal_co_attainment[$co] += $val;
        }
        $exam_found_count++;
    }
}
// Average Internals
foreach($internal_co_attainment as $co => $val) {
    $internal_co_attainment[$co] = ($exam_found_count > 0) ? $val / $exam_found_count : 0;
}

// --- STEP 3: BOARD EXAM ATTAINMENT (60% Weightage) ---
// HOD entry potta Grade-ah Marks-ah (marks_val) fetch panrom
$board_res = $conn->query("SELECT AVG(marks_val) as avg_board FROM nba_board_marks WHERE subject_code='$sub_code' AND batch_year='$batch'");
$board_avg = $board_res->fetch_assoc()['avg_board'] ?? 0;

// --- STEP 4: INDIRECT ATTAINMENT (20% Overall Weightage) ---
// Student Survey Feedbacks (Excellent=3, Good=2, etc.)
$survey_res = $conn->query("SELECT co1, co2, co3, co4, co5 FROM nba_indirect_feedback WHERE subject_code='$sub_code' AND batch='$batch'");
$total_survey = $survey_res->num_rows;
$indirect_co = ['CO1'=>0, 'CO2'=>0, 'CO3'=>0, 'CO4'=>0, 'CO5'=>0];

if($total_survey > 0) {
    while($row = $survey_res->fetch_assoc()) {
        $indirect_co['CO1'] += (int)$row['co1'];
        $indirect_co['CO2'] += (int)$row['co2'];
        $indirect_co['CO3'] += (int)$row['co3'];
        $indirect_co['CO4'] += (int)$row['co4'];
        $indirect_co['CO5'] += (int)$row['co5'];
    }
    // Percentage calculation (Points / (Students * 3 Max)) * 100
    foreach($indirect_co as $co => $pts) {
        $indirect_co[$co] = ($pts / ($total_survey * 3)) * 100;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Final NBA Attainment Summary</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Arial', sans-serif; margin: 30px; background: #f0f4f8; }
        .report-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        .header-row { background: #01579b; color: white; }
        .sub-header { background: #e1f5fe; font-weight: bold; font-size: 11px; }
        .direct-cell { background: #f1f8e9; font-weight: bold; }
        .final-cell { background: #fff9c4; font-weight: bold; font-size: 1.1em; }
        .lvl-3 { color: #2e7d32; font-weight: bold; }
        .lvl-2 { color: #1565c0; font-weight: bold; }
        .lvl-1 { color: #ef6c00; font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="report-card">
    <div style="text-align:center; border-bottom: 2px solid #01579b; padding-bottom: 15px;">
        <h2 style="margin:0; color:#01579b;">NANJIAH LINGAMMAL POLYTECHNIC COLLEGE</h2>
        <h3 style="margin:5px; color:#555;">OVERALL COURSE ATTAINMENT SUMMARY</h3>
        <p><b>Subject:</b> <?= $sub_code ?> - <?= $details['subject_name'] ?> | <b>Batch:</b> <?= $batch ?></p>
    </div>

    <table>
        <thead>
            <tr class="header-row">
                <th rowspan="2">CO ID</th>
                <th colspan="3">Direct Attainment (80% Weightage)</th>
                <th rowspan="2">Indirect Attainment (20%)</th>
                <th rowspan="2">Overall Attainment %</th>
                <th rowspan="2">Attainment Level</th>
            </tr>
            <tr class="sub-header">
                <th>Internals (40%)</th>
                <th>Board Grade (60%)</th>
                <th>Total Direct</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_course_attainment = 0;
            foreach(['CO1','CO2','CO3','CO4','CO5'] as $co): 
                // 1. Direct = (Internal * 0.4) + (Board * 0.6)
                $int_val = $internal_co_attainment[$co];
                $brd_val = $board_avg; 
                $total_direct = ($int_val * 0.4) + ($brd_val * 0.6);

                // 2. Final = (Direct * 0.8) + (Indirect * 0.2)
                $ind_val = $indirect_co[$co] ?? 0;
                $final_percent = ($total_direct * 0.8) + ($ind_val * 0.2);
                $total_course_attainment += $final_percent;

                // 3. Level Logic
                $level = ($final_percent >= 70) ? 3 : (($final_percent >= 60) ? 2 : (($final_percent >= 50) ? 1 : 0));
            ?>
            <tr>
                <td><b><?= $co ?></b></td>
                <td><?= round($int_val, 2) ?>%</td>
                <td><?= round($brd_val, 2) ?>%</td>
                <td class="direct-cell"><?= round($total_direct, 2) ?>%</td>
                <td><?= round($ind_val, 2) ?>%</td>
                <td class="final-cell"><?= round($final_percent, 2) ?>%</td>
                <td class="lvl-<?= $level ?>"><?= $level ?></td>
            </tr>
            <?php endforeach; ?>

            <tr style="background:#f5f5f5; font-weight:bold;">
                <td colspan="5" style="text-align:right;">AVERAGE COURSE ATTAINMENT (OVERALL)</td>
                <td class="final-cell"><?= round($total_course_attainment / 5, 2) ?>%</td>
                <td>
                    <?php 
                    $avg_attain = $total_course_attainment / 5;
                    echo ($avg_attain >= 70) ? 3 : (($avg_attain >= 60) ? 2 : (($avg_attain >= 50) ? 1 : 0));
                    ?>
                </td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top:60px; display:flex; justify-content: space-between; font-weight:bold;">
        <div style="text-align:center; border-top: 1px solid #000; width: 200px; padding-top: 5px;">Faculty Signature</div>
        <div style="text-align:center; border-top: 1px solid #000; width: 200px; padding-top: 5px;">HOD / CSE</div>
        <div style="text-align:center; border-top: 1px solid #000; width: 200px; padding-top: 5px;">Principal Signature</div>
    </div>

    <div class="no-print" style="margin-top:30px; text-align:center;">
        <button onclick="window.print()" style="padding:12px 35px; background:#01579b; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:bold;">
            <i class="fas fa-print"></i> Print Full Summary Report
        </button>
    </div>
</div>

</body>
</html>