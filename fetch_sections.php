<?php
include "db.php";

$class_id=$_GET['class_id'];

$sql="SELECT * FROM sections WHERE class_id='$class_id'";
$res=$conn->query($sql);

if($res->num_rows>0){
while($row=$res->fetch_assoc()){
?>

<a class="badge" style="font-size:20px;"
href="students.php?class_id=<?php echo $class_id; ?>&section_id=<?php echo $row['id']; ?>">
<?php echo $row['section_name']; ?>
</a>

<?php
}
}else{
echo "<span class='no-sec'>No Sections</span>";
}
?>