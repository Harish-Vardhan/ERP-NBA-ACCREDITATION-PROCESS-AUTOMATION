<?php
session_start();
$conn = new mysqli("localhost", "root", "", "nba_erp_project");

if (!isset($_SESSION['faculty_id'])) {
    header("Location: index.php"); exit();
}

// Automatic fetch from URL
$sub_code = $_GET['sub_code']; 
$batch = $_GET['batch'];
$fac_id = $_SESSION['faculty_id'];

$sub_query = $conn->query("SELECT subject_name FROM subjects WHERE subject_code = '$sub_code'");
$sub_data = $sub_query->fetch_assoc();

$exam_res = $conn->query("SELECT DISTINCT exam_name FROM nba_subject_exams WHERE subject_code = '$sub_code'");
$exam_res_analysis = $conn->query("SELECT DISTINCT exam_name FROM nba_subject_exams WHERE subject_code = '$sub_code'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Question Mapping - NBA ERP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #0288D1; --accent: #0097A7; --bg: #f0f7fa; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); margin: 0; }
        .navbar { background: #fff; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-bottom: 3px solid #4FC3F7; }
        .nav-left { display: flex; align-items: center; gap: 20px; }
        .back-link { text-decoration: none; color: #555; font-weight: 500; display: flex; align-items: center; gap: 5px; transition: 0.3s; }
        .back-link:hover { color: var(--primary); }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .card-box { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); position: relative; }
        
        .card-header-flex { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #E1F5FE; padding-bottom: 20px; margin-bottom: 25px; }
        .subject-info h2 { margin: 0; color: #333; font-size: 1.5rem; }
        .subject-info p { margin: 5px 0 0; color: #666; font-size: 0.9rem; }
        
        /* HORIZONTAL BUTTON GROUP DESIGN */
        .action-group { display: flex; gap: 12px; align-items: center; }
        .btn-card { padding: 10px 18px; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.85rem; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.3s; white-space: nowrap; }
        .btn-card:hover { transform: translateY(-3px); box-shadow: 0 5px 12px rgba(0,0,0,0.15); }
        
        .filter-container { display: flex; gap: 20px; margin-bottom: 25px; flex-wrap: wrap; }
        .filter-box { flex: 1; min-width: 300px; background: #f8fdff; padding: 18px; border-radius: 12px; border: 1px solid #B3E5FC; }
        select { padding: 12px; border: 2px solid #B3E5FC; border-radius: 8px; width: 100%; margin-top: 8px; font-family: 'Poppins'; outline: none; }
        .btn-view { background: var(--accent); color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer; margin-top: 15px; width: 100%; transition: 0.3s; }
        .btn-view:hover { background: #00838F; }
        
        .mapping-table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
        .mapping-table th, .mapping-table td { padding: 14px; border: 1px solid #E1F5FE; text-align: center; }
        .mapping-table th { background: #E1F5FE; color: #0277BD; font-size: 0.9rem; }
        .btn-save { background: var(--primary); color: white; border: none; padding: 14px 40px; border-radius: 8px; font-weight: 600; cursor: pointer; float: right; margin-top: 25px; }
        
        #analysis_modal { display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background:white; padding:30px; border-radius:15px; box-shadow:0 0 50px rgba(0,0,0,0.3); z-index:1000; width:450px; }
        .overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:999; }
    </style>
</head>
<body>

<div class="overlay" id="overlay" onclick="closeModal()"></div>
<div id="analysis_modal">
    <h3 id="modal_title" style="color:var(--primary); margin:0; border-bottom: 2px solid #eee; padding-bottom: 10px;"></h3>
    <div id="analysis_results"></div>
    <button onclick="closeModal()" class="btn-view" style="background:#546e7a; margin-top:20px;">Close</button>
</div>

<div class="navbar">
    <div class="nav-left">
        <a href="javascript:history.back()" class="back-link"><i class="fas fa-chevron-left"></i> Back</a>
        <h3 style="color:var(--primary); margin:0;"><i class="fas fa-graduation-cap"></i> NBA Portal</h3>
    </div>
    <a href="logout.php" style="text-decoration:none; color:#d32f2f; font-weight:600;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="container">
    <div class="card-box">
        <div class="card-header-flex">
            <div class="subject-info">
                <h2>Step 1: Map CO, PO & Blooms Level</h2>
                <p>Subject: <b><?= $sub_code ?> - <?= $sub_data['subject_name'] ?></b> | Batch: <b><?= $batch ?></b></p>
            </div>
            
            <div class="action-group">
                <a href="import_feedback.php?sub_code=<?= $sub_code ?>&batch=<?= $batch ?>" class="btn-card" style="background:#FF9800;">
                    <i class="fas fa-file-import"></i> Import Survey
                </a>
                
                <button onclick="viewIndirectReport()" class="btn-card" style="background:#4CAF50;">
                    <i class="fas fa-chart-line"></i> View Indirect Survey
                </button>
                
                <a href="board_mark_entry.php?sub_code=<?= $sub_code ?>&batch=<?= $batch ?>" class="btn-card" style="background:#607D8B;">
                    <i class="fas fa-edit"></i> Board Exam
                </a>
            </div>
        </div>

        <div class="filter-container">
            <div class="filter-box">
                <label><b>Mapping: Select Internal Exam</b></label>
                <select id="exam_select" onchange="loadMappingForm(this.value)">
                    <option value="">-- Choose Exam --</option>
                    <?php while($ex = $exam_res->fetch_assoc()) echo "<option value='{$ex['exam_name']}'>{$ex['exam_name']}</option>"; ?>
                </select>
            </div>
            <div class="filter-box">
                <label><b>Reports & Direct Analysis</b></label>
                <select id="analysis_exam_select">
                    <option value="">-- Select Exam --</option>
                    <?php 
                    $exam_res_analysis->data_seek(0);
                    while($ex2 = $exam_res_analysis->fetch_assoc()) echo "<option value='{$ex2['exam_name']}'>{$ex2['exam_name']}</option>"; 
                    ?>
                </select>
                
                <div style="display: flex; gap: 8px; margin-top: 10px;">
                    <button type="button" class="btn-view" style="flex: 1; margin-top:0;" onclick="viewExamAnalysis()">CAT Analysis</button>
                    <button type="button" class="btn-view" style="flex: 1; margin-top:0; background:#673AB7;" onclick="viewDetailedExcelReport()">Excel Sheet</button>
                </div>
                <button type="button" class="btn-view" style="background:#E91E63; width:100%; margin-top:8px;" onclick="viewOverallFinalReport()">Overall Attainment (80:20)</button>
            </div>
        </div>

        <form action="save_mapping.php" method="POST">
            <input type="hidden" name="sub_code" value="<?= $sub_code ?>">
            <input type="hidden" name="batch" value="<?= $batch ?>">
            <input type="hidden" name="exam_name" id="hidden_exam_name">
            <input type="hidden" name="pattern_id" id="hidden_pattern_id">

            <div id="mapping_area"></div>
            <button type="submit" class="btn-save" id="save_btn" style="display:none;"><i class="fas fa-save"></i> Save Mapping & Proceed</button>
        </form>
    </div>
</div>

<script>
const getBaseUrl = () => window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/') + 1);

function loadMappingForm(examName) {
    if(!examName) return;
    document.getElementById('hidden_exam_name').value = examName;
    
    fetch(getBaseUrl() + `get_pattern_for_mapping.php?sub_code=<?= $sub_code ?>&batch=<?= $batch ?>&exam_name=` + encodeURIComponent(examName))
    .then(res => res.json())
    .then(data => {
        if(data.error) { alert(data.error); return; }
        document.getElementById('hidden_pattern_id').value = data.pattern_id;
        let html = '';
        let globalQNo = 1;
        let existing = data.existing || {};

        data.sections.forEach(sec => {
            html += `<h3 style="color:var(--primary); margin-top:25px; font-size: 1rem;"><i class="fas fa-arrow-circle-right"></i> ${sec.section_name}</h3>`;
            html += `<table class="mapping-table"><thead><tr><th>Q.No</th><th>CO (Mandatory)</th><th>PO (Optional)</th><th>Blooms Level</th></tr></thead><tbody>`;
            
            for(let i=1; i<=sec.total_questions; i++) {
                let q_key = `${sec.section_id}_Q${i}`;
                let saved = existing[q_key] || {co_level:'', po_level:'N/A', blooms_level:''};

                html += `<tr><td><b>Q${globalQNo}</b></td>
                    <td>
                        <select name="co[${q_key}]" required>
                            <option value="">-- Select CO --</option>
                            ${['CO1','CO2','CO3','CO4','CO5'].map(c => `<option value="${c}" ${saved.co_level == c ? 'selected' : ''}>${c}</option>`).join('')}
                        </select>
                    </td>
                    <td>
                        <select name="po[${q_key}]">
                            <option value="N/A">—</option>
                            ${Array.from({length:12}, (_, k) => `PO${k+1}`).map(p => `<option value="${p}" ${saved.po_level == p ? 'selected' : ''}>${p}</option>`).join('')}
                        </select>
                    </td>
                    <td>
                        <select name="blooms[${q_key}]" required>
                            <option value="">-- Select Blooms --</option>
                            ${['L1','L2','L3','L4','L5','L6'].map(l => `<option value="${l}" ${saved.blooms_level == l ? 'selected' : ''}>${l}</option>`).join('')}
                        </select>
                    </td></tr>`;
                globalQNo++;
            }
            html += `</tbody></table>`;
        });
        document.getElementById('mapping_area').innerHTML = html;
        document.getElementById('save_btn').style.display = 'block';
    });
}

function viewExamAnalysis() {
    let examName = document.getElementById('analysis_exam_select').value;
    if(!examName) { alert("Please select an exam!"); return; }
    showModal("Direct Attainment", "get_exam_co_analysis.php?sub_code=<?= $sub_code ?>&exam_name=" + encodeURIComponent(examName));
}

function viewDetailedExcelReport() {
    let examName = document.getElementById('analysis_exam_select').value;
    if(!examName) { alert("Please select an exam!"); return; }
    window.location.href = `detailed_report.php?sub_code=<?= $sub_code ?>&batch=<?= $batch ?>&exam_name=` + encodeURIComponent(examName);
}

function viewOverallFinalReport() {
    window.location.href = `overall_summary.php?sub_code=<?= $sub_code ?>&batch=<?= $batch ?>`;
}

function viewIndirectReport() {
    showModal("Indirect Attainment", "get_indirect_analysis.php?sub_code=<?= $sub_code ?>&batch=<?= $batch ?>", "#2E7D32");
}

function showModal(title, url, color="#0288D1") {
    document.getElementById('analysis_results').innerHTML = '<p style="text-align:center;">Loading...</p>';
    document.getElementById('analysis_modal').style.display = 'block';
    document.getElementById('overlay').style.display = 'block';
    document.getElementById('modal_title').innerText = title;

    fetch(getBaseUrl() + url)
    .then(res => res.json())
    .then(data => {
        if(data.error) { document.getElementById('analysis_results').innerHTML = `<p style="color:red;">${data.error}</p>`; return; }
        let html = '<table style="width:100%; border-collapse:collapse; margin-top:15px;"><tr style="background:#f1f1f1;"><th style="padding:10px; border:1px solid #ddd;">CO ID</th><th style="padding:10px; border:1px solid #ddd;">Attainment %</th></tr>';
        for (const [co, percent] of Object.entries(data)) {
            html += `<tr><td style="padding:10px; border:1px solid #ddd; text-align:center;"><b>${co}</b></td><td style="padding:10px; border:1px solid #ddd; text-align:center; font-weight:bold; color:${color};">${percent}%</td></tr>`;
        }
        html += '</table>';
        document.getElementById('analysis_results').innerHTML = html;
    });
}

function closeModal() {
    document.getElementById('analysis_modal').style.display = 'none';
    document.getElementById('overlay').style.display = 'none';
}
</script>
</body>
</html>