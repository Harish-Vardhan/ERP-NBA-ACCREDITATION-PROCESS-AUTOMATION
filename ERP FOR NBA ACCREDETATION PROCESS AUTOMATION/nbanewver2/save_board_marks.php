<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['faculty_id'])) {
    $sub = $_POST['sub_code'];
    $batch = $_POST['batch'];
    $grades = $_POST['grade'];
    $fac_id = $_SESSION['faculty_id']; // Current logged-in faculty ID

    // Grade to Marks Mapping
    $points = ["O"=>95, "A+"=>85, "A"=>75, "B+"=>65, "B"=>55, "C"=>45, "RA"=>0];

    $conn->begin_transaction();

    try {
        foreach ($grades as $reg => $g) {
            $mark_val = $points[$g];
            
            // Primary key (reg_no, subject_code, batch_year) unique-ah irukkum
            // So, oru student-ku oru subject-la oru vaati dhaan record create aagum
            $sql = "INSERT INTO nba_board_marks (reg_no, subject_code, batch_year, grade, marks_val, faculty_id) 
                    VALUES (?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE grade = VALUES(grade), marks_val = VALUES(marks_val), faculty_id = VALUES(faculty_id)";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssis", $reg, $sub, $batch, $g, $mark_val, $fac_id);
            $stmt->execute();
        }

        $conn->commit();
        header("Location: faculty_question_mapping.php?sub_code=$sub&batch=$batch&msg=Success");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
}
?>