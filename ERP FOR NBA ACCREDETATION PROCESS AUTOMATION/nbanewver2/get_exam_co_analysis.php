<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if (!isset($_GET['sub_code']) || !isset($_GET['exam_name'])) {
    echo json_encode(["error" => "Missing parameters"]);
    exit;
}

$sub_code = $_GET['sub_code'];
$exam_name = $_GET['exam_name'];

// 1. Get Batch and Questions Mapping with Max Marks
// Joining assessment mapping with pattern sections to get the 'Max Marks' for each question
$q_sql = "SELECT q.co_level, q.section_id, q.question_no, q.sub_question_no, q.batch_year, s.marks_per_question 
          FROM nba_assessment_questions q
          JOIN nba_pattern_sections s ON q.pattern_id = s.pattern_id AND q.section_id = s.section_id
          WHERE q.subject_code = '$sub_code' AND q.exam_name = '$exam_name'";

$q_res = $conn->query($q_sql);
$questions = $q_res->fetch_all(MYSQLI_ASSOC);

if (empty($questions)) {
    echo json_encode(["error" => "No question mapping found for this exam!"]);
    exit;
}

$batch = $questions[0]['batch_year'];

// 2. Count Total Students in this Batch
$stu_res = $conn->query("SELECT COUNT(*) as total FROM students WHERE batch_year = '$batch'");
$total_students = (int)$stu_res->fetch_assoc()['total'];

if ($total_students == 0) {
    echo json_encode(["error" => "No students found for batch $batch"]);
    exit;
}

// 3. Calculation Logic
$co_stats = [];

foreach ($questions as $q) {
    $co = $q['co_level'];
    if (!isset($co_stats[$co])) {
        $co_stats[$co] = ['obtained' => 0, 'total_max' => 0];
    }

    $sid = $q['section_id'];
    $qno = $q['question_no'];
    $sq = $q['sub_question_no'];
    $max_per_qn = (float)$q['marks_per_question'];

    // Expected Max Marks for this CO = Max Marks * Number of Students
    $co_stats[$co]['total_max'] += ($max_per_qn * $total_students);

    // Sum of Marks Obtained by all students for this specific question
    $m_sql = "SELECT SUM(marks_obtained) as sum_val FROM nba_marks_entry 
              WHERE subject_code='$sub_code' AND exam_name='$exam_name' 
              AND section_id='$sid' AND question_no='$qno'";
    if ($sq) $m_sql .= " AND sub_question_no='$sq'";

    $m_res = $conn->query($m_sql);
    $marks_sum = (float)($m_res->fetch_assoc()['sum_val'] ?? 0);
    $co_stats[$co]['obtained'] += $marks_sum;
}

// 4. Final Percentage Format
$final_attainment = [];
foreach ($co_stats as $co => $data) {
    if ($data['total_max'] > 0) {
        $percent = ($data['obtained'] / $data['total_max']) * 100;
        $final_attainment[$co] = round($percent, 2);
    } else {
        $final_attainment[$co] = 0;
    }
}

ksort($final_attainment); // Order by CO1, CO2...
echo json_encode($final_attainment);