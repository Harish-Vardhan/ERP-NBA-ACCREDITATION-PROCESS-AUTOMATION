<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

$sub_code = $_GET['sub_code'] ?? '';
$batch = $_GET['batch'] ?? '';

if (empty($sub_code) || empty($batch)) {
    echo json_encode(["error" => "Missing Subject or Batch Parameters!"]);
    exit;
}

// ---------------------------------------------------------
// STEP 1: FETCH DIRECT ATTAINMENT (80%)
// ---------------------------------------------------------
// Ippo namma CAT exams ellathoda average analysis-ah edukirom
$exam_res = $conn->query("SELECT DISTINCT exam_name FROM nba_subject_exams WHERE subject_code = '$sub_code'");
$direct_attainments = [];
$exam_count = 0;

while($ex = $exam_res->fetch_assoc()) {
    $ename = $ex['exam_name'];
    // Namma munnadi ezhudhuna logic-ah inga function-ah call panrom
    $url = "http://localhost/nba_erp_project/get_exam_co_analysis.php?sub_code=$sub_code&exam_name=" . urlencode($ename);
    $json = file_get_contents($url);
    $data = json_decode($json, true);
    
    if($data && !isset($data['error'])) {
        foreach($data as $co => $val) {
            $direct_attainments[$co] = ($direct_attainments[$co] ?? 0) + $val;
        }
        $exam_count++;
    }
}

// Average Direct attainment for each CO
foreach($direct_attainments as $co => $sum) {
    $direct_attainments[$co] = $sum / $exam_count;
}

// ---------------------------------------------------------
// STEP 2: FETCH INDIRECT ATTAINMENT (20%)
// ---------------------------------------------------------
$i_url = "http://localhost/nba_erp_project/get_indirect_analysis.php?sub_code=$sub_code&batch=$batch";
$i_json = file_get_contents($i_url);
$indirect_attainments = json_decode($i_json, true);

if(!$indirect_attainments || isset($indirect_attainments['error'])) {
    $indirect_attainments = ['CO1'=>0, 'CO2'=>0, 'CO3'=>0, 'CO4'=>0, 'CO5'=>0];
}

// ---------------------------------------------------------
// STEP 3: FINAL CALCULATION (80/20 Rule)
// ---------------------------------------------------------
$final_report = [];
$cos = ['CO1', 'CO2', 'CO3', 'CO4', 'CO5'];

foreach($cos as $co) {
    $direct = $direct_attainments[$co] ?? 0;
    $indirect = $indirect_attainments[$co] ?? 0;
    
    // Formula: (Direct * 0.8) + (Indirect * 0.2)
    $final_val = ($direct * 0.8) + ($indirect * 0.2);
    
    $final_report[$co] = [
        "direct_80" => round($direct, 2),
        "indirect_20" => round($indirect, 2),
        "total_attainment" => round($final_val, 2),
        "level" => ($final_val >= 70) ? 3 : (($final_val >= 60) ? 2 : (($final_val >= 50) ? 1 : 0))
    ];
}

echo json_encode($final_report);