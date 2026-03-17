<?php
include "db.php";

$class_id   = $_GET['class_id'] ?? '';
$section_id = $_GET['section_id'] ?? '';
$month      = $_GET['month'] ?? date('Y-m');

$monthName = date("F Y", strtotime($month));

// Month navigation
$prevMonth = date("Y-m", strtotime("$month -1 month"));
$nextMonth = date("Y-m", strtotime("$month +1 month"));

// Fetch classes
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC");

// Fetch fees for selected class, section, and month
$feesData = [];
if($class_id && $section_id){
    $sql = "
    SELECT s.id as student_id, s.name, s.guardian_name, s.guardian_phone,
           f.status
    FROM students s
    LEFT JOIN fees f 
        ON f.student_id = s.id 
        AND f.month = '$month'
    WHERE s.class_id='$class_id' AND s.section_id='$section_id'
    ORDER BY s.name ASC
    ";
    $feesResult = $conn->query($sql);
    while($row = $feesResult->fetch_assoc()){
       if ($row['status'] === null) {
    $row['statusText'] = 'Unmarked'; // no fee record
    $row['statusClass'] = 'unmarked';
} else if ($row['status'] == 1) {
    $row['statusText'] = 'Paid';
    $row['statusClass'] = 'paid';
} else {
    $row['statusText'] = 'Unpaid';
    $row['statusClass'] = 'unpaid';
}
        $row['phone'] = preg_replace('/[^0-9]/','',$row['guardian_phone']);
        if(strlen($row['phone'])==10) $row['phone'] = "91".$row['phone'];
        $msg = "Student: ".$row['name'].
               "\nMonth: ".$monthName.
               "\nFees Status: ".($row['status'] ? "Paid" : "Unpaid");
        $row['msgEncoded'] = urlencode($msg);
        $feesData[] = $row;
    }
}

// Prepare bulk WhatsApp text
$allStudentsText = "";
foreach($feesData as $row){
    $allStudentsText .= urldecode($row['msgEncoded'])."\n\n";
}
$bulkEncoded = urlencode($allStudentsText);

?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monthly Fees Tracking</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#bfc1c4;}
.header{display:flex;justify-content:space-between;align-items:center;padding:15px 25px;background:#9dbdfd;border-bottom:1px solid #9dbdfd;}
.title{font-weight:600;font-size:16px;}
.home-btn{padding:8px 14px;background:#2563eb;color:#fff;border-radius:6px;text-decoration:none;font-size:13px;}
.container{max-width:1000px;margin:20px auto;padding:15px;}
.card{background:#b0e7ff;padding:15px;border-radius:10px;margin-bottom:15px;border:1px solid #b0e7ff;}
.select{width:95%;padding:10px;border-radius:6px;border:1px solid #d1d5db;margin-top:8px;font-size:14px;}
.empty{text-align:center;padding:25px;color:#6b7280;}
.student{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:14px;margin-bottom:10px;color:#1e293b;}
.name{font-weight:600;font-size:15px;}
.guardian{font-size:12px;color:#475569;margin-top:4px;}
.actions{margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;}
.btn{padding:5px 10px;border-radius:6px;font-size:12px;text-decoration:none;color:#fff;display:inline-flex;align-items:center;gap:5px;transition:0.3s;}
.call{background:#3b82f6;} .call:hover{opacity:0.85;}
.whatsapp{background:#25D366;} .whatsapp:hover{opacity:0.85;}
.status{margin-top:8px;font-weight:600;padding:5px 10px;border-radius:6px;display:inline-block;}
.paid{background:#22c55e;color:#fff;}
.unpaid{background:#ef4444;color:#fff;}
.month-nav{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;}
.month-nav button{background:#2563eb;color:#fff;border:none;border-radius:6px;padding:6px 12px;cursor:pointer;font-weight:600;display:flex;align-items:center;gap:5px;}
.month-nav span{font-weight:600;font-size:15px;}
.bulk-box{margin-top:20px;}
.bulk-btn{background:#25D366;color:#fff;padding:10px;border-radius:8px;text-align:center;display:block;text-decoration:none;font-size:14px;font-weight:600;}
.bulk-btn:hover{opacity:0.85;}
.unmarked { background:#facc15; color:#1f2937; } /* yellow with dark text */
</style>
</head>

<body>

<div class="header">
<div class="title"><i class="fa fa-money-bill-wave"></i> Fees Reports</div>
<a href="index.php" class="home-btn"><i class="fa fa-home"></i></a>
</div>

<div class="container">

<!-- CLASS SELECT -->
<div class="card">
<label>Class</label>
<select id="class_id" class="select">
<option value="">Select Class</option>
<?php
$classes->data_seek(0); // reset pointer
while($row=$classes->fetch_assoc()){ ?>
<option value="<?php echo $row['id']; ?>" <?php if($class_id==$row['id']) echo 'selected'; ?>>
<?php echo strtoupper($row['class_name']); ?>
</option>
<?php } ?>
</select>
</div>

<!-- SECTION SELECT -->
<div class="card">
<label>Section</label>
<select id="section_id" class="select">
<option value="">Select Section</option>
</select>
</div>

<!-- MONTH NAV -->
<div class="month-nav">
    <button onclick="navigateMonth('<?php echo $prevMonth; ?>')"><i class="fa fa-arrow-left"></i> Previous</button>
    <span><?php echo $monthName; ?></span>
    <button onclick="navigateMonth('<?php echo $nextMonth; ?>')">Next <i class="fa fa-arrow-right"></i></button>
</div>

<!-- FEES REPORT -->
<?php if(!$feesData){ ?>
<div class="card empty">Select class, section, and month to view fees report</div>
<?php } else { ?>
<?php foreach($feesData as $row){ ?>
<div class="student">
    <div class="name"><?php echo strtoupper($row['name']); ?></div>
    <div class="guardian">Guardian: <?php echo $row['guardian_name']; ?> | <?php echo $row['guardian_phone']; ?></div>
    <div class="actions">
        <a href="tel:<?php echo $row['guardian_phone']; ?>" class="btn call"><i class="fa fa-phone"></i> Call</a>
        <a href="https://wa.me/<?php echo $row['phone']; ?>?text=<?php echo $row['msgEncoded']; ?>" target="_blank" class="btn whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</a>
    </div>
    <div class="status <?php echo $row['statusClass']; ?>">
    <?php echo $row['statusText']; ?>
</div>
</div>
<?php } } ?>

<!-- BULK WHATSAPP -->
<?php if($feesData){ ?>
<div class="bulk-box">
<a href="https://wa.me/?text=<?php echo $bulkEncoded; ?>" target="_blank" class="bulk-btn"><i class="fab fa-whatsapp"></i> Send All Fees Reports</a>
</div>
<?php } ?>

</div>

<script>
// Section fetch based on class
function loadSections(classId, selectedSection='') {
    if(!classId) {
        document.getElementById('section_id').innerHTML = '<option value="">Select Section</option>';
        return;
    }
    fetch("get_sections.php?class_id="+classId)
    .then(res => res.text())
    .then(data => {
        document.getElementById('section_id').innerHTML = data;
        // If a section was previously selected, set it
        if(selectedSection) document.getElementById('section_id').value = selectedSection;
    });
}

// On class change
document.getElementById('class_id').onchange = function(){
    loadSections(this.value);
}

// On section change
document.getElementById('section_id').onchange = function(){
    navigateMonth('<?php echo $month; ?>');
}

// Month navigation
function navigateMonth(month){
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('month', month);
    urlParams.set('class_id', document.getElementById('class_id').value);
    urlParams.set('section_id', document.getElementById('section_id').value);
    window.location.search = urlParams.toString();
}

// ✅ Prefill sections on page load
window.onload = function(){
    const savedClass = '<?php echo $class_id; ?>';
    const savedSection = '<?php echo $section_id; ?>';
    if(savedClass) loadSections(savedClass, savedSection);
}
</script>

</body>
</html>