<?php
include "db.php";

date_default_timezone_set("Asia/Kolkata");
$today = date("d M Y");

$classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fees Panel</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ===== BODY ===== */
body{
margin:0;
font-family:'Segoe UI',sans-serif;
background:linear-gradient(135deg,#4f46e5,#06b6d4,#9333ea);
background-size:300% 300%;
animation:bgMove 10s ease infinite;
color:#1e293b;
}

@keyframes bgMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* ===== HEADER ===== */
.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 25px;
backdrop-filter:blur(12px);
background:rgba(255,255,255,0.7);
box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

.title{
font-weight:700;
font-size:20px;
}

.date{
font-size:13px;
color:#475569;
}

.home-btn{
padding:10px 16px;
background:linear-gradient(135deg,#2563eb,#4f46e5);
color:#fff;
border-radius:10px;
text-decoration:none;
font-weight:600;
box-shadow:0 6px 18px rgba(37,99,235,0.4);
transition:0.3s;
}

.home-btn:hover{
transform:translateY(-2px) scale(1.05);
}

/* ===== CONTAINER ===== */
.container{
max-width:1100px;
margin:25px auto;
padding:15px;
}

/* CARD */
.card{
background:rgba(223, 223, 223, 0.9);
backdrop-filter:blur(10px);
padding:18px;
border-radius:14px;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
margin-bottom:15px;
}

/* SELECT */
.select{
width:95%;
padding:12px;
border-radius:10px;
border:none;
margin-top:8px;
background:#f1f5f9;
font-weight:500;
}

/* ===== COUNTER ===== */
.stats{
display:flex;
gap:12px;
margin-top:15px;
}

.box{
flex:1;
padding:15px;
border-radius:12px;
text-align:center;
color:#fff;
font-weight:600;
box-shadow:0 6px 18px rgba(0,0,0,0.2);
}

.box span{
font-size:22px;
display:block;
}

.box.total{
background:linear-gradient(135deg,#3b82f6,#2563eb);
}
.box.paid{
background:linear-gradient(135deg,#22c55e,#16a34a);
}
.box.pending{
background:linear-gradient(135deg,#ef4444,#dc2626);
}

/* ===== STUDENT ===== */
.student{
display:flex;
justify-content:space-between;
align-items:center;
padding:14px;
border-radius:12px;
margin-top:10px;
transition:0.3s;
background:#fff;
box-shadow:0 4px 12px rgba(0,0,0,0.05);
flex-direction:column;
}

.student-row{
width:100%;
}

.student.paid-row{
background:linear-gradient(135deg,#dcfce7,#bbf7d0);
border-left:5px solid #22c55e;
}

.student.pending-row{
background:linear-gradient(135deg,#fee2e2,#fecaca);
border-left:5px solid #ef4444;
}

.student.default-row{
background:#fff;
}

.student:hover{
transform:translateY(-2px);
}

.name{
font-weight:600;
font-size:15px;
}

.guardian{
font-size:12px;
color:#475569;
margin-top:4px;
}

/* BUTTONS */
.actions{
display:flex;
gap:8px;
margin-top:6px;
}

.btn{
padding:7px 12px;
border-radius:8px;
border:none;
cursor:pointer;
font-size:13px;
font-weight:600;
}

.paid{background:#22c55e;color:#fff;}
.pending{background:#ef4444;color:#fff;}
.notmarked{background:#fbbf24;color:#000;}

/* ACTIVE */
.active{
outline:2px solid #000;
}

/* BULK */
.bulk{
display:flex;
gap:10px;
margin-bottom:12px;
}

.bulk button{
flex:1;
padding:12px;
border:none;
border-radius:10px;
font-weight:700;
cursor:pointer;
}

.allP{background:#22c55e;color:#fff;}
.allA{background:#ef4444;color:#fff;}
.clear{background:#334155;color:#fff;}

</style>
</head>

<body>

<div class="header">
<div>
<div class="title"><i class="fa fa-money-bill-wave"></i> Fees Panel</div>
<div class="date"><?php echo $today; ?></div>
</div>

<a href="index.php" class="home-btn">
<i class="fa fa-home"></i>
</a>
</div>

<div class="container">

<!-- CLASS -->
<div class="card">
<label>Select Class</label>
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
<label>Select Section</label>
<select id="section_id" class="select">
<option>Select Section</option>
</select>
</div>

<!-- MONTH -->
<div class="card">
<label>Select Month</label>
<input type="month" id="month" class="select" value="<?php echo date('Y-m'); ?>">
</div>

<!-- COUNTER -->
<div class="stats">

<div class="box total">
<span id="total_count">0</span>
Total
</div>

<div class="box paid">
<span id="paid_count">0</span>
Paid
</div>

<div class="box pending">
<span id="pending_count">0</span>
Pending
</div>

</div>
<br>

<!-- STUDENTS -->
<div class="card">

<div class="bulk">
<button class="allP" onclick="bulk('1')">Mark All Paid</button>
<button class="allA" onclick="bulk('0')">Mark All Pending</button>
<button class="clear" onclick="bulk('D')">Clear All</button>
</div>

<div id="students_list"></div>

</div>

</div>

<script>

// LOAD SECTIONS
class_id.onchange = function(){
fetch("get_sections.php?class_id="+this.value)
.then(res=>res.text())
.then(data=>section_id.innerHTML=data);
}

// LOAD STUDENTS FEES
section_id.onchange = function(){
loadStudents();
}

month.onchange = function(){
if(section_id.value){
loadStudents();
}
}

function loadStudents(){
fetch(`get_fees_students.php?class_id=${class_id.value}&section_id=${section_id.value}&month=${month.value}`)
.then(res=>res.text())
.then(data=>{
students_list.innerHTML=data;
applyRowState();
updateCounter();
});
}

// APPLY ROW COLORS
function applyRowState(){
document.querySelectorAll(".student").forEach(row=>{
let paid = row.querySelector('.paid').classList.contains('active');
let pending = row.querySelector('.pending').classList.contains('active');

row.classList.remove('paid-row','pending-row','default-row');

if(paid) row.classList.add('paid-row');
else if(pending) row.classList.add('pending-row');
else row.classList.add('default-row');
});
}

// MARK SINGLE
function mark(student_id, status, btn){
fetch(`mark_fees.php?student_id=${student_id}&status=${status}&month=${month.value}`)
.then(()=>{
let parent = btn.parentElement;
let row = btn.closest('.student');

parent.querySelectorAll('.btn').forEach(b=>b.classList.remove('active'));

if(status!='D'){
btn.classList.add('active');
}

row.classList.remove('paid-row','pending-row','default-row');

if(status=='1') row.classList.add('paid-row');
else if(status=='0') row.classList.add('pending-row');
else row.classList.add('default-row');

updateCounter();
});
}

// BULK MARK
function bulk(type){
let students = document.querySelectorAll(".student");

students.forEach(row=>{
let id = row.dataset.id;

fetch(`mark_fees.php?student_id=${id}&status=${type}&month=${month.value}`);

row.querySelectorAll('.btn').forEach(b=>b.classList.remove('active'));

if(type=='1'){
row.querySelector('.paid').classList.add('active');
row.classList.add('paid-row');
row.classList.remove('pending-row','default-row');
}
else if(type=='0'){
row.querySelector('.pending').classList.add('active');
row.classList.add('pending-row');
row.classList.remove('paid-row','default-row');
}
else{
row.classList.add('default-row');
row.classList.remove('paid-row','pending-row');
}
});

updateCounter();
}

// COUNTER
function updateCounter(){
let total = document.querySelectorAll(".student").length;
let paid = document.querySelectorAll(".student.paid-row").length;
let pending = document.querySelectorAll(".student.pending-row").length;

document.getElementById("total_count").innerText = total;
document.getElementById("paid_count").innerText = paid;
document.getElementById("pending_count").innerText = pending;
}

</script>

</body>
</html>