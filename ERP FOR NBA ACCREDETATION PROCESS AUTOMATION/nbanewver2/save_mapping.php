<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sub_code = $_POST['sub_code'];
    $batch = $_POST['batch'];
    $exam_name = $_POST['exam_name'];
    $pattern_id = $_POST['pattern_id'];
    $fac_id = $_SESSION['faculty_id'];

    $co_data = $_POST['co'];
    $po_data = $_POST['po'];
    $blooms_data = $_POST['blooms'];

    $conn->begin_transaction();

    try {
        // 1. Overwrite Protection: Delete old mapping for this specific setup
        $conn->query("DELETE FROM nba_assessment_questions 
                      WHERE subject_code = '$sub_code' 
                      AND batch_year = '$batch' 
                      AND exam_name = '$exam_name'");

        // 2. Prepare Insert Statement (11 columns as per nba_assessment_questions table)
        $stmt = $conn->prepare("INSERT INTO nba_assessment_questions 
                (pattern_id, subject_code, batch_year, exam_name, section_id, question_no, sub_question_no, co_level, po_level, blooms_level, faculty_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        foreach ($co_data as $q_key => $co_val) {
            
            // PO Dash-ah irundhaalum 'N/A' nu store aagum, row skip aagaadhu
            $po_val = (isset($po_data[$q_key]) && $po_data[$q_key] !== "") ? $po_data[$q_key] : "N/A";
            $blooms_val = (isset($blooms_data[$q_key]) && $blooms_data[$q_key] !== "") ? $blooms_data[$q_key] : "L1";

            // Parsing the key (Ex: SEC-A_Q1 or SEC-D_Q16_Sa)
            // Splitting by '_Q' to get Section ID and the rest
            $parts = explode('_Q', $q_key);
            $sec_id = $parts[0];
            
            // Splitting the rest by '_S' to get Question No and Sub Question Letter
            $sub_parts = explode('_S', $parts[1]);
            $q_no = $sub_parts[0]; 
            $sub_q = isset($sub_parts[1]) ? $sub_parts[1] : NULL; 

            // Binding 11 parameters to the query
            // Data types: s = string, i = integer
            $stmt->bind_param("ssssssissss", 
                $pattern_id, 
                $sub_code, 
                $batch, 
                $exam_name, 
                $sec_id, 
                $q_no, 
                $sub_q, 
                $co_val, 
                $po_val, 
                $blooms_val, 
                $fac_id
            );
            $stmt->execute();
        }

        $conn->commit();
        
        // 3. SUCCESS! Redirecting to Individual Mark Entry (Student Index 0)
        // Updated filename to match your latest structure: faculty_mark_entry.php
        header("Location: faculty_mark_entry.php?sub_code=$sub_code&batch=$batch&exam_name=$exam_name&idx=0");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        echo "Critical Error: " . $e->getMessage();
    }
}
?>