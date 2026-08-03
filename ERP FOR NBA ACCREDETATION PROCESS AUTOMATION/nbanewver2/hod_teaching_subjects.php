<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

// HOD check
if (!isset($_SESSION['faculty_id']) || $_SESSION['role'] !== 'HOD') {
    header("Location: index.php"); exit();
}

$hod_id = $_SESSION['faculty_id'];
$hod_name = $_SESSION['name'];

// Year Filter fetching
$batch_res = $conn->query("SELECT DISTINCT batch_year FROM allocations WHERE faculty_id = '$hod_id'");
$batches = [];
while($b = $batch_res->fetch_assoc()) { $batches[] = $b['batch_year']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Teaching Subjects - HOD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #E0F7FA 0%, #E1F5FE 100%); margin: 0; color: #000; }
        .navbar { background: #fff; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-bottom: 3px solid #009688; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .grid-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .card { background: white; border-radius: 15px; padding: 25px; text-decoration: none; color: #000; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border: 1px solid #E1F5FE; transition: 0.3s; display: block; }
        .card:hover { transform: translateY(-5px); border-color: #009688; }
        .sub-code { color: #00796B; font-weight: 600; }
        .sub-name { font-size: 1.1rem; font-weight: 600; margin: 10px 0; min-height: 40px; }
        .badge { position: absolute; top: 20px; right: 20px; padding: 4px 10px; border-radius: 12px; font-size: 0.7rem; color: white; background: #009688; }
    </style>
</head>
<body>

<div class="navbar">
    <h3 style="color:#00796B; margin:0;">📚 HOD Teaching Portal</h3>
    <a href="hod_dashboard.php" style="text-decoration:none; color:#00796B; font-weight:600;"><i class="fas fa-arrow-left"></i> Back to HOD Panel</a>
</div>

<div class="container">
    <div class="header-section">
        <h2>Subjects Handled by You</h2>
        <select id="batchFilter" onchange="filterSubjects()" style="padding:10px; border-radius:8px; border:2px solid #B2DFDB;">
            <option value="all">All Batches</option>
            <?php foreach($batches as $year) echo "<option value='$year'>Batch $year</option>"; ?>
        </select>
    </div>

    <div class="grid-container">
        <?php
        // HOD handle panra subjects mattum fetch aagum
        $sql = "SELECT s.*, a.batch_year FROM subjects s 
                JOIN allocations a ON s.subject_code = a.subject_code 
                WHERE a.faculty_id = '$hod_id'";
        $res = $conn->query($sql);
        while($row = $res->fetch_assoc()):
        ?>
        <a href="faculty_question_mapping.php?sub_code=<?= $row['subject_code'] ?>&batch=<?= $row['batch_year'] ?>" 
           class="card subject-card" data-batch="<?= $row['batch_year'] ?>" style="position:relative;">
            <span class="badge"><?= $row['subject_type'] ?></span>
            <div class="sub-code"><?= $row['subject_code'] ?></div>
            <div class="sub-name"><?= $row['subject_name'] ?></div>
            <div style="font-size:0.85rem; color:#666; margin-top:10px;">
                <i class="fas fa-users"></i> Batch: <?= $row['batch_year'] ?> | Sem: <?= $row['semester'] ?>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
</div>

<script>
function filterSubjects() {
    let selected = document.getElementById('batchFilter').value;
    document.querySelectorAll('.subject-card').forEach(card => {
        card.style.display = (selected === 'all' || card.getAttribute('data-batch') === selected) ? "block" : "none";
    });
}
</script>

</body>
</html>