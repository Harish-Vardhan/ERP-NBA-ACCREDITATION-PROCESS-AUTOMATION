<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if (!isset($_SESSION['faculty_id'])) {
    header("Location: index.php"); exit();
}

// URL-la irundhu vara values
$sub_code = $_GET['sub_code'] ?? '';
$batch = $_GET['batch'] ?? '';
$message = "";

// Rating to Number Mapping
function mapRating($val) {
    $val = trim(strtolower($val));
    if ($val == "excellent") return 3;
    if ($val == "good")      return 2;
    if ($val == "fair")      return 1;
    if ($val == "poor")      return 0;
    return 0; 
}

if (isset($_POST['import_csv'])) {
    if ($_FILES["csv_file"]["size"] > 0) {
        $file = fopen($_FILES["csv_file"]["tmp_name"], "r");
        fgetcsv($file); // Header line skip (Name, RegNo, COs...)

        $count = 0;
        while (($row = fgetcsv($file, 10000, ",")) !== FALSE) {
            // Row[0]: Name, Row[1]: RegNo, Row[2-6]: COs
            $reg_no = $conn->real_escape_string($row[1]);
            $c1 = mapRating($row[2]);
            $c2 = mapRating($row[3]);
            $c3 = mapRating($row[4]);
            $c4 = mapRating($row[5]);
            $c5 = mapRating($row[6]);

            if(!empty($reg_no)) {
                // Inga dhaan table name correct-ah irukanum
                $sql = "INSERT INTO nba_indirect_feedback (reg_no, subject_code, batch, co1, co2, co3, co4, co5) 
                        VALUES ('$reg_no', '$sub_code', '$batch', $c1, $c2, $c3, $c4, $c5)
                        ON DUPLICATE KEY UPDATE co1=$c1, co2=$c2, co3=$c3, co4=$c4, co5=$c5";
                
                if($conn->query($sql)) $count++;
            }
        }
        fclose($file);
        $message = "<div class='alert success'>Successfully imported $count records!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Import Indirect Survey</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f0f7fa; display: flex; justify-content: center; align-items: center; height: 100vh; margin:0; }
        .card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 420px; text-align: center; }
        .info { background: #E1F5FE; padding: 15px; border-radius: 8px; margin: 20px 0; text-align: left; font-size: 0.85rem; border-left: 4px solid #0288D1; }
        .btn-upload { background: #0288D1; color: white; border: none; width: 100%; padding: 14px; border-radius: 8px; font-weight: 600; cursor: pointer; margin-top: 15px; }
        .alert { padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.85rem; font-weight: 500; }
        .success { background: #E8F5E9; color: #2E7D32; border: 1px solid #C8E6C9; }
    </style>
</head>
<body>
<div class="card">
    <h2 style="color:#0288D1; margin:0;">Indirect Survey Import</h2>
    <p style="color:#888; font-size:0.8rem;">Upload student feedback CSV</p>
    
    <?php echo $message; ?>

    <div class="info">
        <b>Subject:</b> <?= $sub_code ?><br>
        <b>Batch:</b> <?= $batch ?>
    </div>

    <form action="" method="POST" enctype="multipart/form-data">
        <input type="file" name="csv_file" accept=".csv" required style="font-size: 0.8rem; margin-bottom: 10px;">
        <button type="submit" name="import_csv" class="btn-upload">Upload & Sync Data</button>
    </form>
    <br><a href="javascript:history.back()" style="color:#666; font-size:0.8rem; text-decoration:none;"><i class="fas fa-arrow-left"></i> Back to Mapping</a>
</div>
</body>
</html>