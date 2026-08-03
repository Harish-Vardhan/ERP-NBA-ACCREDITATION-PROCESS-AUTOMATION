<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if (!isset($_SESSION['faculty_id'])) {
    header("Location: index.php");
    exit();
}

$fac_id = $_SESSION['faculty_id'];
$fac_name = $_SESSION['name'];

// Year Filter-kaga unique batches fetch panrom
$batch_res = $conn->query("SELECT DISTINCT batch_year FROM allocations WHERE faculty_id = '$fac_id'");
$batches = [];
while($b = $batch_res->fetch_assoc()) { $batches[] = $b['batch_year']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Dashboard - Subjects</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #E0F7FA 0%, #E1F5FE 100%); margin: 0; color: #000; }
        .navbar { background: #fff; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-bottom: 3px solid #4FC3F7; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .header-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        /* Filter Style */
        .filter-box select { padding: 10px 15px; border: 2px solid #B3E5FC; border-radius: 8px; font-size: 1rem; cursor: pointer; }

        /* Subject Cards */
        .grid-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .card { background: white; border-radius: 15px; padding: 25px; text-decoration: none; color: #000; position: relative; box-shadow: 0 5px 20px rgba(135, 206, 250, 0.15); border: 1px solid #E1F5FE; transition: 0.3s; display: block; }
        .card:hover { transform: translateY(-5px); border-color: #4FC3F7; }
        
        .sub-code { color: #0288D1; font-weight: 600; font-size: 0.9rem; }
        .sub-name { font-size: 1.2rem; font-weight: 600; margin: 10px 0; min-height: 50px; }
        .card-footer { margin-top: 15px; padding-top: 15px; border-top: 1px solid #E0F7FA; display: flex; justify-content: space-between; font-size: 0.85rem; color: #555; }
        
        .badge { position: absolute; top: 20px; right: 20px; padding: 4px 10px; border-radius: 12px; font-size: 0.7rem; color: white; background: #0288D1; }
    </style>
</head>
<body>

<div class="navbar">
    <h3 style="color:#0288D1; margin:0;">🎓 NBA Faculty Portal</h3>
    <div class="user-info">
        <span>Welcome, <b><?= $fac_name ?></b></span>
        <a href="logout.php" style="margin-left:20px; color:#d32f2f; text-decoration:none;">Logout</a>
    </div>
</div>

<div class="container">
    <div class="header-section">
        <h2>My Allocated Subjects</h2>
        <div class="filter-box">
            <select id="batchFilter" onchange="filterSubjects()">
                <option value="all">All Batches</option>
                <?php foreach($batches as $year) echo "<option value='$year'>Batch $year</option>"; ?>
            </select>
        </div>
    </div>

    <div class="grid-container" id="subjectGrid">
        <?php
        $sql = "SELECT s.*, a.batch_year FROM subjects s 
                JOIN allocations a ON s.subject_code = a.subject_code 
                WHERE a.faculty_id = '$fac_id'";
        $res = $conn->query($sql);
        while($row = $res->fetch_assoc()):
        ?>
        <a href="faculty_question_mapping.php?sub_code=<?= $row['subject_code'] ?>&batch=<?= $row['batch_year'] ?>" 
           class="card subject-card" data-batch="<?= $row['batch_year'] ?>">
            <span class="badge"><?= $row['subject_type'] ?></span>
            <div class="sub-code"><?= $row['subject_code'] ?></div>
            <div class="sub-name"><?= $row['subject_name'] ?></div>
            <div class="card-footer">
                <span><i class="fas fa-calendar-alt"></i> Batch: <?= $row['batch_year'] ?></span>
                <span><i class="fas fa-layer-group"></i> Sem: <?= $row['semester'] ?></span>
            </div>
        </a>
        
        <?php endwhile; ?>
    </div>
    
</div>

<script>
function filterSubjects() {
    let selected = document.getElementById('batchFilter').value;
    let cards = document.querySelectorAll('.subject-card');
    cards.forEach(card => {
        if (selected === 'all' || card.getAttribute('data-batch') === selected) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
}
</script>

</body>
</html>