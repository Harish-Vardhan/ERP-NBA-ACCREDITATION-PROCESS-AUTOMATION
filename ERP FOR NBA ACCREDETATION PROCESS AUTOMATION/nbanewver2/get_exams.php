<?php
// get_exams.php
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if ($conn->connect_error) {
    die(json_encode([]));
}

if (isset($_GET['subject_code'])) {
    $sub_code = $conn->real_escape_string($_GET['subject_code']);
    
    // Unga nba_subject_exams table-la irunthu exams-ah fetch pannuvom
    $query = "SELECT DISTINCT exam_name FROM nba_subject_exams WHERE subject_code = '$sub_code'";
    $result = $conn->query($query);
    
    $exams = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $exams[] = $row['exam_name'];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($exams);
}
?>