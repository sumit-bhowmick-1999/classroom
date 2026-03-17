<?php
include "db.php";

$name=$_POST['name'];
$phone=$_POST['phone'];
$guardian_name=$_POST['guardian_name'];
$guardian_phone=$_POST['guardian_phone'];
$class_id=$_POST['class_id'];
$section_id=$_POST['section_id'];

/* DUPLICATE CHECK */
$check=$conn->query("SELECT id FROM students WHERE phone='$phone'");

if($check->num_rows>0){
echo json_encode([
"status"=>"error",
"message"=>"Student already exists with this phone"
]);
exit;
}

/* INSERT */
$sql="INSERT INTO students(name,phone,guardian_name,guardian_phone,class_id,section_id)
VALUES('$name','$phone','$guardian_name','$guardian_phone','$class_id','$section_id')";

if($conn->query($sql)){
echo json_encode([
"status"=>"success",
"message"=>"Student added successfully"
]);
}else{
echo json_encode([
"status"=>"error",
"message"=>"Database error"
]);
}