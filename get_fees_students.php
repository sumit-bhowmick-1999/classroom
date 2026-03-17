<?php
include "db.php";

$class_id = $_GET['class_id'];
$section_id = $_GET['section_id'];
$month = $_GET['month']; // Format: YYYY-MM

// Get students of class + section
$sql = "SELECT * FROM students WHERE class_id='$class_id' AND section_id='$section_id' ORDER BY name ASC";
$result = $conn->query($sql);

// Loop through students
while($row = $result->fetch_assoc()) {

    $student_id = $row['id'];

    // Check fees status for this month
    $fees_sql = "SELECT status FROM fees WHERE student_id='$student_id' AND month='$month' LIMIT 1";
    $fees_result = $conn->query($fees_sql);
    $fees_row = $fees_result->fetch_assoc();

    $status = $fees_row['status'] ?? 'D'; // D = Not marked

    // Set active class
    $paid_active = ($status === '1') ? 'active' : '';
    $pending_active = ($status === '0') ? 'active' : '';
    $notmarked_active = ($status === 'D') ? 'active' : '';

    // Format guardian phone
    $phone = preg_replace('/[^0-9]/', '', $row['guardian_phone']);
    if(strlen($phone)==10){
        $phone = "91".$phone;
    }

    echo '<div class="student" data-id="'.$student_id.'">';
    echo '  <div class="student-row">';
    echo '    <div class="name">'.strtoupper($row['name']).'</div>';
    echo '    <div class="guardian">';
    echo '      Guardian: '.strtoupper($row['guardian_name']).' | ';
    echo '      <a href="tel:'.$row['guardian_phone'].'" style="text-decoration:none;color:#1e293b;"><i class="fa fa-phone"></i> '.$row['guardian_phone'].'</a>';
    echo '    </div>';

    echo '    <div class="actions">';
    echo '      <button class="btn paid '.$paid_active.'" onclick="mark('.$student_id.',1,this)">Paid</button>';
    echo '      <button class="btn pending '.$pending_active.'" onclick="mark('.$student_id.',0,this)">Pending</button>';
    echo '      <button class="btn notmarked '.$notmarked_active.'" onclick="mark('.$student_id.',\'D\',this)">Not Marked</button>';
    echo '    </div>'; // actions

    echo '  </div>'; // student-row
    echo '</div>'; // student
}
?>