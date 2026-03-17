<?php
include "db.php";

if(isset($_POST['class_name'])){

$class_name = trim($_POST['class_name']);

// CHECK EMPTY
if($class_name==""){
echo json_encode([
"status"=>"error",
"message"=>"Class name required"
]);
exit;
}

// CHECK DUPLICATE
$check = $conn->query("SELECT * FROM classes WHERE class_name='$class_name'");

if($check->num_rows > 0){
echo json_encode([
"status"=>"error",
"message"=>"Class already exists!"
]);
exit;
}

// INSERT
$sql = "INSERT INTO classes (class_name) VALUES ('$class_name')";

if($conn->query($sql)){
echo json_encode([
"status"=>"success",
"message"=>"Class added successfully!"
]);
}else{
echo json_encode([
"status"=>"error",
"message"=>"Failed to add class"
]);
}

}
?>