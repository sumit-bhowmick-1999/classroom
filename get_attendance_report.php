<?php
include "db.php";

$class_id = $_GET['class_id'];
$section_id = $_GET['section_id'];
$month = $_GET['month'];

$monthName = date("F Y", strtotime($month));

// LEFT/RIGHT MONTH NAVIGATION
$prevMonth = date("Y-m", strtotime("$month -1 month"));
$nextMonth = date("Y-m", strtotime("$month +1 month"));

$sql = "
SELECT 
s.id, s.name, s.guardian_name, s.guardian_phone,
COUNT(a.id) as total_days,
SUM(a.status='P') as present_days,
SUM(a.status='A') as absent_days
FROM students s
LEFT JOIN attendance a 
ON a.student_id = s.id 
AND DATE_FORMAT(a.date, '%Y-%m') = '$month'
WHERE s.class_id='$class_id' 
AND s.section_id='$section_id'
GROUP BY s.id
ORDER BY s.name ASC
";

$result = $conn->query($sql);

if($result->num_rows == 0){
    echo "<div class='empty'>No students found</div>";
    exit;
}

/* BULK MESSAGE INIT */
$bulkMessage = "Attendance Report - $monthName\n\n";
?>

<!-- FONT AWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== GENERAL ===== */
.student{
    background:#f9f9f9;
    border:1px solid #e2e2e2;
    border-radius:10px;
    padding:14px;
    margin-bottom:12px;
    color:#1e293b;
}

.name{font-weight:600; font-size:15px;}

.guardian{
    font-size:12px;
    color:#475569;
    margin-top:4px;
}

/* ACTION BUTTONS */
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
    transition:0.3s;
}

.call{background:#3b82f6;}
.call:hover{opacity:0.85;}

.whatsapp{background:#25D366;}
.whatsapp:hover{opacity:0.85;}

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

.total{background:#3b82f6;color:#fff;border-color:#3b82f6;}
.present{background:#22c55e;color:#fff;border-color:#16a34a;}
.absent{background:#ef4444;color:#fff;border-color:#dc2626;}

/* BAR */
.bar{
    height:8px;
    background:#e5e7eb;
    border-radius:10px;
    margin-top:10px;
    overflow:hidden;
}

.fill{
    height:100%;
    transition:0.6s;
}

/* PERCENTAGE */
.percent{
    font-size:14px;
    color:#1e293b;
    margin-top:4px;
}

/* DATES */
.dates{
    font-size:12px;
    color:#475569;
    margin-top:6px;
    line-height:1.4;
}

/* MONTH NAVIGATION */
.month-nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.month-nav button{
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:6px;
    padding:6px 12px;
    cursor:pointer;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:5px;
}

.month-nav span{
    font-weight:600;
    font-size:15px;
}

/* BULK WHATSAPP */
.bulk-box{
    margin-top:20px;
}

.bulk-btn{
    background:#25D366;
    color:#fff;
    padding:10px;
    border-radius:8px;
    text-align:center;
    display:block;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}
.bulk-btn:hover{opacity:0.85;}
</style>



<?php
$allStudentsText = "";

while($row = $result->fetch_assoc()){

    $total = $row['total_days'] ?: 0;
    $present = $row['present_days'] ?: 0;
    $absent = $row['absent_days'] ?: 0;
    $percent = $total ? round(($present/$total)*100) : 0;

    // FETCH PRESENT DATES
    $datesQ = $conn->query("
        SELECT date, status FROM attendance 
        WHERE student_id='{$row['id']}' 
        AND DATE_FORMAT(date,'%Y-%m')='$month'
        ORDER BY date ASC
    ");

    $presentDatesArr = [];
    $absentDatesArr = [];

    while($d = $datesQ->fetch_assoc()){
        $dayName = date("D", strtotime($d['date']));
        $dateStr = date("d M Y", strtotime($d['date']));
        if($d['status']=='P'){
            $presentDatesArr[] = "$dayName, $dateStr";
        } else {
            $absentDatesArr[] = "$dayName, $dateStr";
        }
    }

    $presentDatesStr = implode(", ", $presentDatesArr);
    $absentDatesStr = implode(", ", $absentDatesArr);

    // MESSAGE "\nClass: ".$class_id." | Section: ".$section_id.
  $msg = "Student: ".$row['name'].

"\nMonth: ".$monthName.
"\nPresent: ".$present.
"\nAbsent: ".$absent.
"\nTotal Classes: ".$total.
"\nAttendance: ".$percent."%".
($presentDatesStr ? "\nPresent on: ".$presentDatesStr : "").
($absentDatesStr ? "\nAbsent on: ".$absentDatesStr : "");

    $msgEncoded = urlencode($msg);

    $allStudentsText .= $msg."\n\n";

    // PHONE FORMAT
    $phone = preg_replace('/[^0-9]/', '', $row['guardian_phone']);
    if(strlen($phone)==10){
        $phone = "91".$phone;
    }
?>

<div class="student">

    <div class="name"><?php echo strtoupper($row['name']); ?></div>

    <div class="guardian">
        Guardian: <?php echo $row['guardian_name']; ?> |
        <?php echo $row['guardian_phone']; ?>
    </div>

    <div class="actions">
        <a href="tel:<?php echo $row['guardian_phone']; ?>" class="btn call">
            <i class="fa fa-phone"></i> Call
        </a>

        <a href="https://wa.me/<?php echo $phone; ?>?text=<?php echo $msgEncoded; ?>" 
        target="_blank" class="btn whatsapp">
            <i class="fab fa-whatsapp"></i> WhatsApp
        </a>
    </div>

    <div class="stats">
        <span class="badge total">Total: <?php echo $total; ?></span>
        <span class="badge present">P: <?php echo $present; ?></span>
        <span class="badge absent">A: <?php echo $absent; ?></span>
    </div>

    <div class="bar">
    <?php
    if($percent < 40){
        $color = 'linear-gradient(90deg,#ef4444,#f87171)'; // red
    }
    elseif($percent < 75){
        $color = 'linear-gradient(90deg,#f59e0b,#fbbf24)'; // orange
    }
    else{
        $color = 'linear-gradient(90deg,#22c55e,#4ade80)'; // green
    }

    $barWidth = $percent < 5 ? 5 : $percent;
    ?>
    <div class="fill" style="width:<?php echo $barWidth; ?>%; background:<?php echo $color; ?>;"></div>
    </div>

    <div class="percent">Attendance: <?php echo $percent; ?>%</div>

    <?php if($presentDatesStr){ ?>
        <div class="dates">📅 Present: <?php echo $presentDatesStr; ?></div>
    <?php } ?>
    <?php if($absentDatesStr){ ?>
        <div class="dates">❌ Absent: <?php echo $absentDatesStr; ?></div>
    <?php } ?>

</div>

<?php } ?>

<!-- BULK WHATSAPP -->
<?php 
$bulkEncoded = urlencode($allStudentsText);
?>

<div class="bulk-box">
    <a href="https://wa.me/?text=<?php echo $bulkEncoded; ?>" target="_blank" class="bulk-btn">
        <i class="fab fa-whatsapp"></i> Send All Reports (Bulk WhatsApp)
    </a>
</div>

<script>
function navigateMonth(month){
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('month', month);
    window.location.search = urlParams.toString();
}
</script>