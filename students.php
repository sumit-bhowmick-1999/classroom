<?php
include "db.php";

$class_id = $_GET['class_id'];
$section_id = $_GET['section_id'];

/* ✅ JOIN (ONLY ADDITION) */
$sql="SELECT s.*, c.class_name, sec.section_name 
FROM students s
LEFT JOIN classes c ON s.class_id = c.id
LEFT JOIN sections sec ON s.section_id = sec.id
WHERE s.class_id='$class_id' 
AND s.section_id='$section_id'
ORDER BY s.name ASC";

$result=$conn->query($sql);

/* FETCH CLASS + SECTION NAME */
$info = $result->fetch_assoc();

/* ✅ FIX START (ONLY THIS PART ADDED) */
if($info){
    $class_name = $info['class_name'];
    $section_name = $info['section_name'];
} else {
    // fallback if no students
    $c_q = $conn->query("SELECT class_name FROM classes WHERE id='$class_id'");
    $c_data = $c_q->fetch_assoc();
    $class_name = $c_data['class_name'] ?? $class_id;

    $s_q = $conn->query("SELECT section_name FROM sections WHERE id='$section_id'");
    $s_data = $s_q->fetch_assoc();
    $section_name = $s_data['section_name'] ?? $section_id;
}
/* ✅ FIX END */

/* RESET POINTER */
$result->data_seek(0);
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Students</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* ================= GLOBAL ================= */
body{
margin:0;
font-family: 'Segoe UI', sans-serif;
background:#bdb1b1; 
color:#333;
}

/* ================= TOPBAR ================= */
.topbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 25px;
background:#111827;
color:#fff;
flex-wrap:wrap;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.top-left{
display:flex;
align-items:center;
gap:15px;
}

.dashboard-btn{
background:#2563eb;
color:#fff;
padding:10px 14px;
border-radius:8px;
text-decoration:none;
font-size:18px;
transition:0.3s;
}

.dashboard-btn:hover{
background:#1d4ed8;
transform:scale(1.05);
}

.page-info h2{
margin:0;
font-size:20px;
font-weight:600;
}

.page-info p{
margin:0;
font-size:13px;
color:#cbd5e1;
}

/* RIGHT */
.top-right{
display:flex;
align-items:center;
gap:15px;
}

/* SEARCH */
.search-box{
position:relative;
}

.search-box input{
padding:10px 35px;
border-radius:8px;
border:none;
outline:none;
font-size:14px;
}

.search-box i{
position:absolute;
left:10px;
top:50%;
transform:translateY(-50%);
color:#555;
}

/* ADD BUTTON */
.add-btn{
background:linear-gradient(45deg,#22c55e,#16a34a);
border:none;
color:#fff;
padding:10px 18px;
border-radius:8px;
cursor:pointer;
font-weight:600;
transition:0.3s;
}

.add-btn:hover{
transform:translateY(-2px);
box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

/* ================= MAIN ================= */
.classes{
padding:25px;
}

/* STATS */
.stats-bar{
background:#fff;
padding:12px 18px;
border-radius:10px;
margin-bottom:20px;
font-weight:600;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

/* GRID */
.student-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:20px;
}

/* ================= CARD (UPGRADED) ================= */
.student-card{
background:#eaeaea;
border-radius:16px;
overflow:hidden;
box-shadow:0 5px 15px rgba(0,0,0,0.06);
transition:0.3s;
}

.student-card:hover{
transform:translateY(-5px);
box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

/* TOP STRIP */
.card-top{
display:flex;
justify-content:space-between;
align-items:center;
background:linear-gradient(45deg,#2563eb,#1d4ed8);
color:#fff;
padding:10px 15px;
}

.student-name{
font-size:14px;
font-weight:700;
}

.class-badge{
background:#fff;
color:#2563eb;
padding:4px 10px;
border-radius:20px;
font-size:11px;
font-weight:600;
}

/* BODY */
.student-body{
display:flex;
gap:12px;
padding:15px;
}

.student-icon{
background:#eff6ff;
color:#2563eb;
width:45px;
height:45px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
font-size:18px;
}

/* INFO */
.student-content{
flex:1;
}

.info-line{
display:flex;
align-items:center;
gap:8px;
margin-bottom:6px;
font-size:13px;
flex-wrap:wrap;
}

.info-line i{
color:#2563eb;
}

/* MINI BUTTONS */
.mini-btn{
padding:4px 8px;
border-radius:6px;
font-size:12px;
color:#fff;
text-decoration:none;
}

.mini-btn.call{background:#22c55e;}
.mini-btn.wa{background:#25D366;}

.mini-btn:hover{
opacity:0.8;
}

/* ================= MODAL ================= */
.premium-modal{
border-radius:16px;
overflow:hidden;
}

.premium-header{
background:linear-gradient(45deg,#2563eb,#1d4ed8);
color:#fff;
border:none;
}

/* FORM */
.input-box{
position:relative;
margin-bottom:15px;
}

.input-box i{
position:absolute;
left:10px;
top:50%;
transform:translateY(-50%);
color:#888;
}

.input-box input{
width:100%;
padding:10px 35px;
border-radius:8px;
border:1px solid #ddd;
outline:none;
}

.save-btn{
width:100%;
background:linear-gradient(45deg,#2563eb,#1d4ed8);
color:#fff;
border:none;
padding:12px;
border-radius:10px;
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){

.topbar{
flex-direction:column;
align-items:flex-start;
gap:10px;
}

.top-right{
width:100%;
justify-content:space-between;
}

.search-box input{
width:100%;
}

}

</style>

</head>

<body>

<!-- ================= TOPBAR ================= -->
<header class="topbar">

<div class="top-left">
<a href="index.php" class="dashboard-btn">
<i class="fa fa-home"></i>
</a>

<div class="page-info">
<h2>All Students List</h2>
<p>
Class <?php echo strtoupper($class_name); ?> • Section <?php echo strtoupper($section_name); ?>
</p>
</div>
</div>

<div class="top-right">

<div class="search-box">
<i class="fa fa-search"></i>
<input type="text" id="searchStudent" placeholder="Search student by name...">
</div>

<button class="add-btn" id="openStudentModal">
<i class="fa fa-user-plus"></i> Add
</button>

</div>

</header>

<!-- ================= MAIN ================= -->
<section class="classes">

<div class="stats-bar">
Total Students: <?php echo $result->num_rows; ?>
</div>

<div class="student-grid">

<?php
if($result->num_rows>0){
while($row=$result->fetch_assoc()){
?>

<div class="student-card">

<div class="card-top">
<span class="student-name"><?php echo strtoupper($row['name']); ?></span>
</div>

<div class="student-body">

<div class="student-icon">
<i class="fa fa-user-graduate"></i>
</div>

<div class="student-content">

<div class="info-line">
<i class="fa fa-phone"></i>
<span><?php echo $row['phone']; ?></span>

<a href="tel:<?php echo $row['phone']; ?>" class="mini-btn call">
<i class="fa fa-phone"></i>
</a>

<a href="https://wa.me/<?php echo $row['phone']; ?>" target="_blank" class="mini-btn wa">
<i class="fab fa-whatsapp"></i>
</a>
</div>

<div style="display:flex; align-items:center; gap:10px; 
background:#8b8383; padding:10px 14px; border-radius:10px; 
box-shadow:0 2px 6px rgba(0,0,0,0.05); margin-bottom:10px;">

    <i class="fa fa-user" style="color:#2563eb; font-size:16px;"></i>

    <span style="font-size:14px; color:#374151; font-weight:500;">
        Guardian Name: 
        <b style="color:#111827;">
            <?php echo strtoupper($row['guardian_name']); ?>
        </b>
    </span>

</div>


<div style="display:flex; align-items:center; gap:10px; 
background:#8b8383; padding:10px 14px; border-radius:10px; 
box-shadow:0 2px 6px rgba(0,0,0,0.05);">

    <i class="fa fa-phone" style="color:#16a34a; font-size:16px;"></i>

    <span style="font-size:14px; color:#374151; font-weight:500;">
        Guardian Contact:
    </span>

    <a href="tel:<?php echo $row['guardian_phone']; ?>" 
       style="margin-left:auto; text-decoration:none; 
       background:red; color:#fff; padding:6px 12px; 
       border-radius:6px; font-size:13px; font-weight:600;
       transition:0.3s;">
       
       <?php echo $row['guardian_phone']; ?>
    </a>

</div>

</div>
</div>

</div>

<?php }} else { echo "<p>No students found</p>"; } ?>

</div>
</section>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="studentModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content premium-modal">

<div class="modal-header premium-header">
<div>
<h5>Add Student</h5>
<small>Class <?php echo strtoupper($class_name); ?> • Section <?php echo strtoupper($section_name); ?></small>
</div>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<form id="studentForm">

<input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
<input type="hidden" name="section_id" value="<?php echo $section_id; ?>">

<div class="input-box">
<i class="fa fa-user"></i>
<input type="text" name="name" placeholder="Student Name" required>
</div>

<div class="input-box">
<i class="fa fa-phone"></i>
<input type="number" name="phone" placeholder="Phone Number" required>
</div>

<div class="input-box">
<i class="fa fa-user-shield"></i>
<input type="text" name="guardian_name" placeholder="Guardian Name">
</div>

<div class="input-box">
<i class="fa fa-phone"></i>
<input type="number" name="guardian_phone" placeholder="Guardian Phone">
</div>

<button class="save-btn">Save Student</button>

</form>

</div>

</div>
</div>
</div>

<!-- ================= TOAST ================= -->
<div class="toast-container position-fixed top-0 end-0 p-3">
<div id="liveToast" class="toast">
<div class="toast-body" id="toastMsg"></div>
</div>
</div>

<!-- ================= JS ================= -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

// OPEN MODAL
$("#openStudentModal").click(function(){
new bootstrap.Modal(document.getElementById('studentModal')).show();
});

// LIVE SEARCH
$("#searchStudent").on("keyup", function(){
let value=$(this).val().toLowerCase();

$(".student-card").filter(function(){
$(this).toggle($(this).text().toLowerCase().indexOf(value)>-1);
});
});

// SUBMIT
$("#studentForm").submit(function(e){
e.preventDefault();

$.post("insert_student.php", $(this).serialize(), function(res){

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

if(data.status=="success"){
$("#studentForm")[0].reset();
setTimeout(()=>{ location.reload(); },700);
}

});

});

</script>

</body>
</html>