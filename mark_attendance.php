<?php
include "db.php";

$student_id = $_GET['student_id'];
$status     = $_GET['status'];
$date       = $_GET['date'] ?? date("Y-m-d"); // use selected date

// DELETE
if($status == 'D'){
    $conn->query("DELETE FROM attendance 
                  WHERE student_id='$student_id' AND date='$date'");
    exit;
}

// CHECK EXIST
$check = $conn->query("SELECT * FROM attendance 
                       WHERE student_id='$student_id' AND date='$date'");

if($check->num_rows > 0){
    $conn->query("UPDATE attendance 
                  SET status='$status' 
                  WHERE student_id='$student_id' AND date='$date'");
}else{
    $conn->query("INSERT INTO attendance (student_id,date,status)
                  VALUES ('$student_id','$date','$status')");
}
?>