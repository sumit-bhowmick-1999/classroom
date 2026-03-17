<?php
include "db.php";
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance Reports</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* BODY */
body{
margin:0;
font-family:'Segoe UI',sans-serif;
background:#f8fafc;
}

/* HEADER */
.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 25px;
background:#9dbdfd;
border-bottom:1px solid #9dbdfd;
}

.title{
font-weight:600;
font-size:16px;
}

.home-btn{
padding:8px 14px;
background:#2563eb;
color:#fff;
border-radius:6px;
text-decoration:none;
font-size:13px;
}

/* CONTAINER */
.container{
max-width:1000px;
margin:20px auto;
padding:15px;
}

/* CARD */
.card{
background:#b0e7ff;
padding:15px;
border-radius:10px;
border:1px solid #666262;
border:1px solid #b0e7ff;
margin-bottom:15px;
}

/* SELECT */
.select{
width:95%;
padding:10px;
border-radius:6px;
border:1px solid #d1d5db;
margin-top:8px;
font-size:14px;
}

/* EMPTY */
.empty{
text-align:center;
padding:25px;
color:#6b7280;
}

/* STUDENT */
.student{
background:#fff;
border:1px solid #e5e7eb;
border-radius:10px;
padding:14px;
margin-bottom:10px;
}

.name{
font-weight:600;
}

.guardian{
font-size:12px;
color:#6b7280;
margin-top:4px;
}

/* ACTIONS */
.actions{
margin-top:8px;
display:flex;
gap:8px;
flex-wrap:wrap;
}

.btn{
padding:5px 10px;
border-radius:6px;
font-size:12px;
text-decoration:none;
color:#fff;
display:inline-flex;
align-items:center;
gap:5px;
}

.call{background:#3b82f6;}
.whatsapp{background:#22c55e;}

/* BADGES */
.stats{
display:flex;
gap:8px;
margin-top:8px;
flex-wrap:wrap;
}

.badge{
padding:4px 10px;
border-radius:20px;
font-size:11px;
font-weight:600;
border:1px solid;
}

.total{background:#f1f5f9;color:#334155;border-color:#e2e8f0;}
.present{background:#ecfdf5;color:#166534;border-color:#bbf7d0;}
.absent{background:#fef2f2;color:#991b1b;border-color:#fecaca;}

/* BAR */
.bar{
height:6px;
background:#e5e7eb;
border-radius:10px;
margin-top:10px;
overflow:hidden;
}

.fill{
height:100%;
background:#2563eb;
}

.percent{
font-size:11px;
color:#6b7280;
margin-top:4px;
}

</style>
</head>

<body>

<div class="header">
<div class="title"><i class="fa fa-chart-bar"></i> Attendance Reports</div>
<a href="index.php" class="home-btn"><i class="fa fa-home"></i></a>
</div>

<div class="container">

<!-- CLASS -->
<div class="card">
<label>Class</label>
<select id="class_id" class="select">
<option value="">Select Class</option>
<?php while($row=$classes->fetch_assoc()){ ?>
<option value="<?php echo $row['id']; ?>">
<?php echo strtoupper($row['class_name']); ?>
</option>
<?php } ?>
</select>
</div>

<!-- SECTION -->
<div class="card">
<label>Section</label>
<select id="section_id" class="select">
<option value="">Select Section</option>
</select>
</div>

<!-- MONTH -->
<div class="card">
<label>Select Month</label>
<input type="month" id="month" class="select" value="<?php echo date('Y-m'); ?>">
</div>

<!-- REPORT -->
<div class="card">
<div id="report_list" class="empty">
Select class, section and month to view report
</div>
</div>

</div>

<script>

// LOAD SECTIONS
class_id.onchange = function(){
fetch("get_sections.php?class_id="+this.value)
.then(res=>res.text())
.then(data=>section_id.innerHTML=data);
}

// LOAD REPORT
function loadReport(){
let class_id = document.getElementById("class_id").value;
let section_id = document.getElementById("section_id").value;
let month = document.getElementById("month").value;

if(!class_id || !section_id) return;

fetch(`get_attendance_report.php?class_id=${class_id}&section_id=${section_id}&month=${month}`)
.then(res=>res.text())
.then(data=>report_list.innerHTML=data);
}

section_id.onchange = loadReport;
document.getElementById("month").onchange = loadReport;

</script>

</body>
</html>