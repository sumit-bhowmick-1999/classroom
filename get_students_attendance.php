<?php
include "db.php";

// Get class, section, and date from GET
$class_id   = $_GET['class_id'];
$section_id = $_GET['section_id'];
$date       = $_GET['date'] ?? date("Y-m-d"); // default today

// Fetch students with attendance for that date
$sql = "SELECT s.*, a.status 
        FROM students s
        LEFT JOIN attendance a 
          ON s.id = a.student_id AND a.date='$date'
        WHERE s.class_id='$class_id' 
          AND s.section_id='$section_id'
        ORDER BY s.name ASC";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
?>
<div class="student" data-id="<?php echo $row['id']; ?>">

    <div class="name">
        <i class="fa fa-user"></i>
        <?php echo strtoupper($row['name']); ?>
        <br>
        <a href="tel:<?php echo $row['phone']; ?>" style="
            font-size:13px;
            color:#2563eb;
            text-decoration:none;
            font-weight:500;">
            <i class="fa fa-phone"></i>
            <?php echo $row['phone']; ?>
        </a>
    </div>

    <div class="actions">
        <button class="btn present <?php if($row['status']=='P') echo 'active'; ?>"
                onclick="mark(<?php echo $row['id']; ?>,'P',this)">
            P
        </button>

        <button class="btn absent <?php if($row['status']=='A') echo 'active'; ?>"
                onclick="mark(<?php echo $row['id']; ?>,'A',this)">
            A
        </button>

        <button class="btn delete"
                onclick="mark(<?php echo $row['id']; ?>,'D',this)">
            <i class="fa fa-trash"></i>
        </button>
    </div>

</div>
<?php } ?>