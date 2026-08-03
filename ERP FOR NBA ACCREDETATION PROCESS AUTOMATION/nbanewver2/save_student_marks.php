<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sub_code = $_POST['sub_code'];
    $batch = $_POST['batch'];
    $exam_name = $_POST['exam_name'];
    $reg_no = $_POST['reg_no'];
    $idx = (int)$_POST['idx'];
    $total_students = (int)$_POST['total_students'];
    $fac_id = $_SESSION['faculty_id'];
    $marks_data = $_POST['marks'];

    $conn->begin_transaction();
    try {
        // Delete existing for this student & exam
        $conn->query("DELETE FROM nba_marks_entry WHERE reg_no='$reg_no' AND subject_code='$sub_code' AND exam_name='$exam_name'");

        $stmt = $conn->prepare("INSERT INTO nba_marks_entry (reg_no, subject_code, batch_year, exam_name, section_id, question_no, sub_question_no, marks_obtained, faculty_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        foreach ($marks_data as $q_key => $mark) {
            if ($mark === "" || $mark === null) continue;

            $parts = explode('_Q', $q_key);
            $sec_id = $parts[0];
            $sub_parts = explode('_S', $parts[1]);
            $q_no = $sub_parts[0];
            $sub_q = isset($sub_parts[1]) ? $sub_parts[1] : NULL;

            $stmt->bind_param("sssssisis", $reg_no, $sub_code, $batch, $exam_name, $sec_id, $q_no, $sub_q, $mark, $fac_id);
            $stmt->execute();
        }

        $conn->commit();

        $next_idx = $idx + 1;
        if ($next_idx < $total_students) {
            header("Location: faculty_mark_entry.php?sub_code=$sub_code&batch=$batch&exam_name=$exam_name&idx=$next_idx");
        } else {
            echo "<script>alert('Mark Entry Completed for all students!'); window.location.href='faculty_dashboard.php';</script>";
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
}
?>