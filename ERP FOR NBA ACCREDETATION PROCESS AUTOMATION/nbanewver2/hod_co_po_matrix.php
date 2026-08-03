<?php
// ... Existing Session and DB Connection same as before ...
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') { 
    header("Location: index.php"); 
    exit(); 
}

$sub_code = $conn->real_escape_string($_GET['sub_code']);
$sub_sql = "SELECT subject_name, regulation FROM subjects WHERE subject_code = '$sub_code'";
$sub_res = $conn->query($sub_sql);
$sub_data = $sub_res->fetch_assoc();
$regulation = $sub_data['regulation'];
$sub_name = $sub_data['subject_name'];

$cos = ['CO1', 'CO2', 'CO3', 'CO4', 'CO5'];
$po_count = 12;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NBA Report - CO/PO Matrix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f1f5f9; padding: 25px; margin: 0; }
        .admin-card { background: white; padding: 30px; border-radius: 15px; border-top: 6px solid #b91c1c; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-width: 1200px; margin: auto; position: relative; }
        
        .no-print { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        
        /* Print Header - Screen-la hidden-ah irukkum */
        .print-header { display: none; text-align: center; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #000; padding: 10px; text-align: center; font-size: 0.9rem; }
        th { background: #f8fafc; }
        
        .avg-row { background: #fff1f2; font-weight: bold; }
        
        .btn-print { background: #455A64; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .btn-save { background: #b91c1c; color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 20px; float: right; }

        /* --- PRINT STYLES --- */
        @media print {
            body { background: white; padding: 0; }
            .no-print, .btn-save { display: none !important; }
            .admin-card { border: none; box-shadow: none; width: 100%; max-width: 100%; }
            .print-header { display: block; }
            
            /* Dropdown-ah thookittu verum value-ah mattum display panna */
            select { display: none; }
            .print-val { display: block !important; font-weight: bold; }
            
            th { background: #eee !important; color: black !important; }
            .avg-row { background: #f9f9f9 !important; }
        }
        .print-val { display: none; }
    </style>
</head>
<body>

<div class="admin-card">
    <div class="print-header">
        <h2 style="margin:0;">Course Outcome - Program Outcome Mapping</h2>
        <p><b>Subject:</b> <?= $sub_code ?> - <?= $sub_name ?> | <b>Regulation:</b> <?= $regulation ?></p>
        <hr>
    </div>

    <div class="no-print">
        <div>
            <h2 style="margin:0; color:#b91c1c;">Fix & Calculate Matrix</h2>
            <small>Regulation: <?= $regulation ?></small>
        </div>
        <div style="display:flex; gap:10px;">
            <button onclick="window.print()" class="btn-print"><i class="fas fa-print"></i> Print Report</button>
            <a href="hod_select_subject_matrix.php" style="text-decoration:none; color:#666; font-weight:600;"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <form action="save_matrix_hod.php" method="POST">
        <input type="hidden" name="sub_code" value="<?= $sub_code ?>">
        <input type="hidden" name="regulation" value="<?= $regulation ?>">

        <table>
            <thead>
                <tr>
                    <th>CO / PO</th>
                    <?php for($i=1; $i<=$po_count; $i++) echo "<th>PO$i</th>"; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach($cos as $co): 
                    $q = "SELECT * FROM nba_co_po_matrix WHERE subject_code='$sub_code' AND regulation='$regulation' AND co_id='$co'";
                    $res_matrix = $conn->query($q);
                    $row_matrix = ($res_matrix) ? $res_matrix->fetch_assoc() : null;
                ?>
                <tr>
                    <td style="font-weight:700;"><?= $co ?></td>
                    <?php for($i=1; $i<=$po_count; $i++): 
                        $col = "po$i";
                        $val = isset($row_matrix[$col]) ? $row_matrix[$col] : 0;
                        $display_val = ($val == 0) ? '-' : $val;
                    ?>
                    <td>
                        <span class="print-val"><?= $display_val ?></span>
                        <select name="matrix[<?= $co ?>][<?= $col ?>]" class="po-select" data-po="<?= $i ?>" onchange="updatePrintVal(this)">
                            <option value="0" <?= $val==0?'selected':'' ?>>-</option>
                            <option value="1" <?= $val==1?'selected':'' ?>>1</option>
                            <option value="2" <?= $val==2?'selected':'' ?>>2</option>
                            <option value="3" <?= $val==3?'selected':'' ?>>3</option>
                        </select>
                    </td>
                    <?php endfor; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="avg-row">
                    <td>AVERAGE</td>
                    <?php for($i=1; $i<=$po_count; $i++): ?>
                        <td id="avg-po<?= $i ?>">-</td>
                    <?php endfor; ?>
                </tr>
            </tfoot>
        </table>

        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save & Finalize</button>
    </form>
</div>

<script>
// Logic to update the hidden span for printing when select changes
function updatePrintVal(sel) {
    let val = sel.value;
    sel.previousElementSibling.innerText = (val == "0") ? "-" : val;
    calcAvg();
}

function calcAvg() {
    for (let i = 1; i <= <?= $po_count ?>; i++) {
        let sum = 0, count = 0;
        let selects = document.querySelectorAll(`select[data-po="${i}"]`);
        selects.forEach(s => {
            let v = parseInt(s.value);
            if(v > 0) { sum += v; count++; }
        });
        let avg = count > 0 ? (sum/count).toFixed(2) : "-";
        document.getElementById('avg-po' + i).innerText = avg;
    }
}

document.querySelectorAll('.po-select').forEach(s => s.addEventListener('change', calcAvg));
window.onload = calcAvg;
</script>

</body>
</html>