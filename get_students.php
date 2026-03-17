<?php
include "db.php";

$class_id = $_GET['class_id'];
$section_id = $_GET['section_id'];

$sql = "SELECT * FROM students 
WHERE class_id='$class_id' 
AND section_id='$section_id'
ORDER BY name ASC";

$result = $conn->query($sql);

if($result->num_rows == 0){
echo "<p style='color:red;'>No Students Found</p>";
return;
}

while($row = $result->fetch_assoc()){
?>

<div class="student">

<div class="name">
<i class="fa fa-user"></i>
<?php echo strtoupper($row['name']); ?>
</div>

<a class="phone" href="tel:<?php echo $row['phone']; ?>">
<i class="fa fa-phone"></i>
<?php echo $row['phone']; ?>
</a>

</div>

<?php } ?>