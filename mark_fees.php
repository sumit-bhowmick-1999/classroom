<?php
include "db.php";

$student_id = $_GET['student_id'] ?? '';
$status = $_GET['status'] ?? '';
$month = $_GET['month'] ?? date('Y-m');

if(!$student_id) exit;

// Check if a record already exists for this student & month
$check = $conn->query("SELECT * FROM fees WHERE student_id='$student_id' AND month='$month'")->fetch_assoc();

if($status=='D'){
    // Delete the record to mark Not Marked
    $conn->query("DELETE FROM fees WHERE student_id='$student_id' AND month='$month'");
}else{
    if($check){
        // Update existing
        $conn->query("UPDATE fees SET status='$status' WHERE student_id='$student_id' AND month='$month'");
    }else{
        // Insert new
        $conn->query("INSERT INTO fees (student_id, month, status) VALUES ('$student_id', '$month', '$status')");
    }
}