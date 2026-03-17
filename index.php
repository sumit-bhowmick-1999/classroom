<?php
include "db.php";

$sql="SELECT * FROM classes ORDER BY id DESC";
$result=$conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tuition Center</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* GOOGLE FONT */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* BODY */
body{
background:linear-gradient(135deg,#eef2ff,#a6aaad);
color:#1e293b;
}

/* Header styling */
.header {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 15px;
  padding: 20px;
  background: #f9f9fb;
  border-bottom: 2px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Header title */
.header h3 {
  flex: 1 1 100%;
  font-size: 1.5rem;
  font-weight: 600;
  color: #333;
  display: flex;
  align-items: center;
  gap: 10px;
}

/* Common button/link styling */
.header .btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 12px 22px;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 600;
  text-decoration: none;
  color: #fff;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  cursor: pointer;
}

/* Add Class button */
.header .add-class-btn {
  background: linear-gradient(135deg,#8b5cf6,#6366f1);
  border: none;
}

.header .add-class-btn:hover {
  transform: translateY(-2px) scale(1.02);
  box-shadow: 0 8px 20px rgba(99,102,241,0.4);
}

/* Attendance button */
.btn-attendance {
  background: linear-gradient(135deg,#4f46e5,#2563eb);
}

.btn-attendance:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(37,99,235,0.4);
}

/* Fees button */
.btn-fees {
  background: linear-gradient(135deg,#059669,#10b981);
}

.btn-fees:hover {
  transform: translateY(-2px) scale(1.02);
  box-shadow: 0 8px 20px rgba(16,185,129,0.45);
}

/* Report buttons */
.btn-report {
  background: linear-gradient(135deg,#f97316,#facc15);
}

.btn-report:hover {
  transform: translateY(-2px) scale(1.02);
  box-shadow: 0 8px 20px rgba(250,204,21,0.45);
  color: #000;
}

/* Icon size for all buttons */
.header .btn i {
  font-size: 16px;
}

/* Responsive */
@media(max-width: 768px){
  .header {
    flex-direction: column;
    align-items: flex-start;
  }
  .header .btn {
    width: 100%;
    justify-content: center;
  }
}
/* GRID */
.class-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
padding:50px;
}

/* CARD */
.class-card{
background:rgba(255,255,255,0.6);
backdrop-filter:blur(20px);
border-radius:20px;
overflow:hidden;
box-shadow:0 15px 40px rgba(0,0,0,0.08);
transition:all 0.35s ease;
position:relative;
}

.class-card:hover{
transform:translateY(-10px) scale(1.02);
box-shadow:0 25px 60px rgba(0,0,0,0.15);
}

/* TOP */
.card-top{
background:linear-gradient(135deg,#4f46e5,#2563eb);
color:white;
text-align:center;
padding:25px 15px;
position:relative;
}

.card-top h3{
font-size:30px;
font-weight:600;
z-index:2;
position:relative;
}

/* ICON FLOAT */
.card-top i{
font-size:40px;
margin-bottom:10px;
display:block;
animation:floatIcon 3s ease-in-out infinite;
}

@keyframes floatIcon{
0%,100%{transform:translateY(0);}
50%{transform:translateY(-8px);}
}

/* SECTION AREA */
.section-badges{
display:flex;
flex-wrap:wrap;
gap:10px;
justify-content:center;
padding:30px 15px 15px;
}

/* BADGE */
.badge{
padding:10px 18px;
border-radius:50px;
background:linear-gradient(135deg,#2563eb,#4f46e5);
color:white;
font-size:15px;
font-weight:500;
text-decoration:none;
transition:all 0.3s ease;
box-shadow:0 5px 15px rgba(37,99,235,0.3);
}

.badge:hover{
transform:translateY(-3px) scale(1.05);
background:linear-gradient(135deg,#1e40af,#3730a3);
box-shadow:0 10px 25px rgba(37,99,235,0.5);
}

/* NO SECTION */
.no-sec{
background:linear-gradient(135deg,#ef4444,#dc2626);
color:white;
padding:8px 16px;
border-radius:20px;
font-size:13px;
}

/* BUTTON */
.view-btn{
display:block;
margin:15px auto 20px;
background:linear-gradient(135deg,#7162f8,#22c55e);
border:none;
color:white;
padding:12px 20px;
border-radius:30px;
font-weight:500;
transition:all 0.3s ease;
box-shadow:0 8px 20px rgba(16,185,129,0.4);
}

.view-btn:hover{
transform:translateY(-3px);
box-shadow:0 15px 35px rgba(16,185,129,0.6);
}

/* MODAL PREMIUM */
.modal-content{
border-radius:25px;
border:none;
background:rgba(255,255,255,0.7);
backdrop-filter:blur(20px);
box-shadow:0 30px 80px rgba(0,0,0,0.3);
}

/* MODAL HEADER */
.modal-header{
background:linear-gradient(135deg,#4f46e5,#2563eb);
color:white;
border:none;
padding:20px;
}

/* INPUT */
.modal-body input{
border-radius:12px;
border: 1px solid #6366f1;
padding:12px;
background:#f1f5f9;
transition:0.3s;
box-shadow:0 0 0 2px #6366f1;
}

.modal-body input:focus{
background:white;
box-shadow:0 0 0 2px #6366f1;
}

/* BUTTON */
.modal-body button{
border-radius:12px;
padding:12px;
background:linear-gradient(135deg,#4f46e5,#2563eb);
border:none;
transition:0.3s;
}

.modal-body button:hover{
transform:translateY(-2px);
box-shadow:0 10px 25px rgba(79,70,229,0.4);
}

/* CLOSE BUTTON GOLD */
.btn-close{
filter:invert(1);
border:2px solid gold;
color: white;
border-radius:50%;
padding:6px;
transition:0.3s;
}

.add-class-btn{
background:linear-gradient(135deg,#8f9494d3,#99a09d21);
border:none;
color:white;
padding:10px 18px;
border-radius:30px;
font-weight:500;
display:flex;
align-items:center;
gap:8px;
box-shadow:0 8px 20px rgba(138, 139, 138, 0.4);
transition:0.3s;
}

.add-class-btn:hover{
transform:translateY(-2px);
box-shadow:0 12px 30px rgba(95, 99, 96, 0.6);
}

/* TOAST */
.toast{
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
font-weight:500;
}

/* ANIMATION ENTRY */
.class-card{
animation:fadeUp 0.6s ease;
}

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(30px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* RESPONSIVE */
@media(max-width:768px){
.header{
flex-direction:column;
gap:10px;
text-align:center;
padding:15px;
}
.class-grid{
padding:20px;
}
}
</style>    

</head>

<body>

<header class="header">
  <h3><i class="fa fa-graduation-cap"></i> My Tuition Center</h3>

  <button class="btn add-class-btn" id="openClassModal">
    <i class="fa fa-plus"></i> Add Class
  </button>

  <a href="attendance.php" class="btn btn-attendance">
    <i class="fa fa-check-circle"></i> Mark Attendance
  </a>

  <a href="fees.php" class="btn btn-fees">
    <i class="fa fa-money-bill-wave"></i> Mark Fees
  </a>

  <a href="attendance_dashboard.php" class="btn btn-report">
    <i class="fa fa-calendar-day"></i> Attendance Report
  </a>

  <a href="fees_dashboard.php" class="btn btn-report">
    <i class="fa fa-calendar-alt"></i> Fees Report
  </a>
</header>

<div class="class-grid">

<?php
while($row=$result->fetch_assoc()){
$class_id=$row['id'];
?>

<div class="class-card">

<div class="card-top">
<i class="fa fa-school"></i>
<h3><?php echo strtoupper($row['class_name']); ?></h3>
</div>

<div class="section-badges" id="sectionList_<?php echo $class_id; ?>">

<?php
$sec="SELECT * FROM sections WHERE class_id='$class_id'";
$res=$conn->query($sec);

if($res->num_rows>0){
while($s=$res->fetch_assoc()){
?>

<a class="badge" style="font-size:20px;"
href="students.php?class_id=<?php echo $class_id; ?>&section_id=<?php echo $s['id']; ?>">
<?php echo strtoupper($s['section_name']); ?>
</a>

<?php }} else {
echo "<span class='no-sec'>No Sections</span>";
} ?>

</div>

<button class="view-btn openModalBtn"
data-id="<?php echo $class_id; ?>"
data-name="<?php echo strtoupper($row['class_name']); ?>">
<i class="fa fa-plus"></i>
Add Section
</button>

</div>

<?php } ?>

</div>

<!-- ADD SECTION MODAL -->
<div class="modal fade" id="sectionModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5>Add Section: <span id="modalClassName"></span></h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<form id="sectionForm">

<input type="hidden" name="class_id" id="class_id">

<input type="text" name="section_name" class="form-control mb-3" placeholder="Enter Section Name" required>

<button class="btn btn-primary w-100">Save Section</button>

</form>
</div>

</div>
</div>
</div>


<!-- ADD CLASS MODAL -->
<div class="modal fade" id="classModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5>Add New Class</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<form id="classForm">

<input type="text" name="class_name" class="form-control mb-3"
placeholder="Enter Class Name" required>

<button class="btn btn-primary w-100">Save Class</button>

</form>
</div>

</div>
</div>
</div>


<!-- TOAST -->
<div class="toast-container position-fixed top-0 end-0 p-3">
<div id="liveToast" class="toast">
<div class="toast-body" id="toastMsg"></div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

// OPEN MODAL
$(".openModalBtn").click(function(){
$("#class_id").val($(this).data("id"));
$("#modalClassName").text($(this).data("name"));

new bootstrap.Modal(document.getElementById('sectionModal')).show();
});

// SUBMIT
$("#sectionForm").submit(function(e){
e.preventDefault();

$(".btn-close").prop("disabled",true);

$.post("insert_section.php",$(this).serialize(),function(res){

let data=JSON.parse(res);

$("#toastMsg").text(data.message);

let toast=$("#liveToast");
toast.removeClass("text-bg-success text-bg-danger");

if(data.status=="success"){
toast.addClass("text-bg-success");
}else{
toast.addClass("text-bg-danger");
}

new bootstrap.Toast(document.getElementById('liveToast')).show();

$(".btn-close").prop("disabled",false);

if(data.status=="success"){
$("#sectionForm")[0].reset();

loadSections($("#class_id").val());

bootstrap.Modal.getInstance(document.getElementById('sectionModal')).hide();
}

});
});

// LOAD
function loadSections(id){
$.get("fetch_sections.php",{class_id:id},function(data){
$("#sectionList_"+id).html(data);
});
}


// OPEN CLASS MODAL
$("#openClassModal").click(function(){
new bootstrap.Modal(document.getElementById('classModal')).show();
});

// ADD CLASS
$("#classForm").submit(function(e){
e.preventDefault();

$(".btn-close").prop("disabled",true);

$.post("insert_class.php", $(this).serialize(), function(res){

let data = JSON.parse(res);

$("#toastMsg").text(data.message);

let toast=$("#liveToast");
toast.removeClass("text-bg-success text-bg-danger");

if(data.status=="success"){
toast.addClass("text-bg-success");
}else{
toast.addClass("text-bg-danger");
}

new bootstrap.Toast(document.getElementById('liveToast')).show();

$(".btn-close").prop("disabled",false);

if(data.status=="success"){
$("#classForm")[0].reset();

// reload page to show new class
setTimeout(()=>{
location.reload();
},800);

}

});
});
</script>

</body>
</html>