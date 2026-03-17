<?php
include "db.php";

$class_id = $_POST['class_id'];
$section_name = trim($_POST['section_name']);

// DUPLICATE CHECK
$check = "SELECT * FROM sections 
WHERE class_id='$class_id' 
AND section_name='$section_name'";

$res = $conn->query($check);

if($res->num_rows > 0){
    echo json_encode([
        "status"=>"error",
        "message"=>"Section already exists!"
    ]);
    exit;
}

// INSERT
$sql = "INSERT INTO sections(class_id,section_name) 
VALUES('$class_id','$section_name')";

if($conn->query($sql)){
    echo json_encode([
        "status"=>"success",
        "message"=>"Section added successfully!"
    ]);
}else{
    echo json_encode([
        "status"=>"error",
        "message"=>"Failed to add section!"
    ]);
}