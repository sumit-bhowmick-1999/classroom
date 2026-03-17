<?php
include "db.php";

$class_id = $_GET['class_id'];

$result = $conn->query("SELECT * FROM sections WHERE class_id='$class_id'");

echo "<option value=''>-- Select Section --</option>";

while($row = $result->fetch_assoc()){
echo "<option value='".$row['id']."'>".strtoupper($row['section_name'])."</option>";
}
?>