<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

// Faculty login check
if (!isset($_SESSION['faculty_id'])) {
    header("Location: index.php"); exit();
}

$sub_code = $_GET['sub_code'];
$batch = $_GET['batch'];
$fac_id = $_SESSION['faculty_id'];

// Check if this faculty is assigned to this subject
$check = $conn->query("SELECT * FROM allocations WHERE subject_code='$sub_code' AND batch_year='$batch' AND faculty_id='$fac_id'");
if($check->num_rows == 0) {
    die("<h2 style='color:red; text-align:center;'>Access Denied! You are not assigned to this subject.</h2>");
}

// Fetch Students
$stu_res = $conn->query("SELECT reg_no, name FROM students WHERE batch_year = '$batch' ORDER BY reg_no ASC");

// Fetch already existing marks if any
$existing_res = $conn->query("SELECT reg_no, grade FROM nba_board_marks WHERE subject_code='$sub_code' AND batch_year='$batch'");
$existing_data = [];
while($ex = $existing_res->fetch_assoc()) {
    $existing_data[$ex['reg_no']] = $ex['grade'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Board Grade Entry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f0f7fa; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #E1F5FE; text-align: center; }
        th { background: #0288D1; color: white; }
        select { padding: 8px; border: 2px solid #B3E5FC; border-radius: 6px; width: 100%; outline: none; font-weight: 600; }
        .btn-save { background: #2E7D32; color: white; padding: 12px 30px; border: none; border-radius: 8px; cursor: pointer; float: right; margin-top: 25px; font-weight: 600; }
        .back-link { text-decoration: none; color: #555; margin-bottom: 20px; display: inline-block; }
    </style>
</head>
<body>

<div class="container">
    <a href="javascript:history.back()" class="back-link"><i class="fas fa-arrow-left"></i> Back to Mapping</a>
    <h2 style="color:#0288D1; margin:0;">Board Exam Grade Entry</h2>
    <p>Subject: <b><?= $sub_code ?></b> | Batch: <b><?= $batch ?></b></p>

    <form action="save_board_marks.php" method="POST">
        <input type="hidden" name="sub_code" value="<?= $sub_code ?>">
        <input type="hidden" name="batch" value="<?= $batch ?>">

        <table>
            <thead>
                <tr>
                    <th>Reg No</th>
                    <th>Student Name</th>
                    <th>Board Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php while($s = $stu_res->fetch_assoc()): 
                    $curr_grade = $existing_data[$s['reg_no']] ?? '';
                ?>
                <tr>
                    <td><?= $s['reg_no'] ?></td>
                    <td style="text-align: left;"><?= $s['name'] ?></td>
                    <td>
                        <select name="grade[<?= $s['reg_no'] ?>]" required>
                            <option value="">-- Select Grade --</option>
                            <option value="O" <?= $curr_grade=='O'?'selected':'' ?>>O (91-100)</option>
                            <option value="A+" <?= $curr_grade=='A+'?'selected':'' ?>>A+ (81-90)</option>
                            <option value="A" <?= $curr_grade=='A'?'selected':'' ?>>A (71-80)</option>
                            <option value="B+" <?= $curr_grade=='B+'?'selected':'' ?>>B+ (61-70)</option>
                            <option value="B" <?= $curr_grade=='B'?'selected':'' ?>>B (51-60)</option>
                            <option value="C" <?= $curr_grade=='C'?'selected':'' ?>>C (40-50)</option>
                            <option value="RA" <?= $curr_grade=='RA'?'selected':'' ?>>RA (Fail)</option>
                        </select>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save Board Grades</button>
    </form>
</div>

</body>
</html>