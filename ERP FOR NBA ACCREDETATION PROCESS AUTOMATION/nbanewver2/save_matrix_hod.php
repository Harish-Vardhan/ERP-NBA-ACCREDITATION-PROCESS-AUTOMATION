<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sub = $_POST['sub_code'];
    $regulation = $_POST['regulation'];
    $matrix = $_POST['matrix'];

    $conn->begin_transaction();

    try {
        foreach ($matrix as $co_id => $pos) {
            // Check if entry exists
            $check = $conn->query("SELECT co_id FROM nba_co_po_matrix 
                                   WHERE subject_code='$sub' AND regulation='$regulation' AND co_id='$co_id'");

            if ($check->num_rows > 0) {
                // Update
                $update_parts = [];
                foreach ($pos as $col => $val) { $update_parts[] = "$col = $val"; }
                $sql = "UPDATE nba_co_po_matrix SET " . implode(", ", $update_parts) . " 
                        WHERE subject_code='$sub' AND regulation='$regulation' AND co_id='$co_id'";
            } else {
                // Insert
                $cols = "subject_code, regulation, co_id, " . implode(", ", array_keys($pos));
                $vals = "'$sub', '$regulation', '$co_id', " . implode(", ", array_values($pos));
                $sql = "INSERT INTO nba_co_po_matrix ($cols) VALUES ($vals)";
            }
            $conn->query($sql);
        }

        $conn->commit();
        echo "<script>alert('Matrix fixed successfully for Regulation $regulation!'); window.location.href='hod_dashboard.php';</script>";

    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
}
?>