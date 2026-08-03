<?php
// get_indirect_analysis.php
header('Content-Type: application/json');
error_reporting(0);

$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if ($conn->connect_error) {
    echo json_encode(["error" => "Database Connection Failed"]);
    exit;
}

$sub_code = $_GET['sub_code'] ?? '';
$batch = $_GET['batch'] ?? '';

if (empty($sub_code) || empty($batch)) {
    echo json_encode(["error" => "Subject or Batch missing!"]);
    exit;
}

// 1. Indirect feedback data-va fetch panrom
$sql = "SELECT co1, co2, co3, co4, co5 FROM nba_indirect_feedback 
        WHERE subject_code = '$sub_code' AND batch = '$batch'";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
    echo json_encode(["error" => "No indirect feedback found for this subject/batch."]);
    exit;
}

$total_students = $res->num_rows;
$co_totals = ['CO1' => 0, 'CO2' => 0, 'CO3' => 0, 'CO4' => 0, 'CO5' => 0];

// 2. Ovvoru CO-voda total points-ah calculate panrom (Excellent=3, Good=2, etc.)
while ($row = $res->fetch_assoc()) {
    $co_totals['CO1'] += (int)$row['co1'];
    $co_totals['CO2'] += (int)$row['co2'];
    $co_totals['CO3'] += (int)$row['co3'];
    $co_totals['CO4'] += (int)$row['co4'];
    $co_totals['CO5'] += (int)$row['co5'];
}

// 3. Attainment Percentage Calculation
// Formula: (Total Points Obtained / (Total Students * 3)) * 100
// Note: 3 thaan max rating (Excellent)
$final_analysis = [];
foreach ($co_totals as $co => $total_score) {
    $max_possible = $total_students * 3;
    $percentage = ($total_score / $max_possible) * 100;
    $final_analysis[$co] = round($percentage, 2);
}

echo json_encode($final_analysis);
exit;
?>