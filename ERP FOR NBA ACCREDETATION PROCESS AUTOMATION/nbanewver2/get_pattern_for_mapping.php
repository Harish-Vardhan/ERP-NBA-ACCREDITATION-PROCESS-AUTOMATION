<?php
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

$sub = $_GET['sub_code'];
$exam = $_GET['exam_name'];
$batch = $_GET['batch'];

// 1. Fetch Pattern ID
$p_sql = "SELECT pattern_id FROM nba_master_patterns WHERE subject_code='$sub' AND exam_name='$exam'";
$p_res = $conn->query($p_sql);
$p_data = $p_res->fetch_assoc();
$pid = $p_data['pattern_id'];

// 2. Fetch Pattern Sections
$s_res = $conn->query("SELECT * FROM nba_pattern_sections WHERE pattern_id='$pid' ORDER BY section_id ASC");
$sections = $s_res->fetch_all(MYSQLI_ASSOC);

// 3. Fetch Already Saved Mapping (The key part!)
$m_res = $conn->query("SELECT * FROM nba_assessment_questions 
                     WHERE subject_code='$sub' AND exam_name='$exam' AND batch_year='$batch'");
$existing = [];
while($row = $m_res->fetch_assoc()){
    // Unique key generate panrom (Ex: SEC-A_Q1)
    $key = $row['section_id'] . "_Q" . $row['question_no'];
    $existing[$key] = $row;
}

// Moththa data-vaiyum sethu JSON-a anuppurom
echo json_encode([
    'pattern_id' => $pid, 
    'sections' => $sections, 
    'existing' => $existing
]);
?>