<?php
include "config.php";
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: students_login.php");
    exit;
}

$result = $conn->query("SELECT * FROM internships");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Available Internships</h2>

<?php if(isset($_GET['success'])){ ?>
<p style="color:green;">Application submitted successfully!</p>
<?php } ?>

<table class="table">
<tr>
    <th>Title</th>
    <th>Company</th>
    <th>Location</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['title'] ?></td>
    <td><?= $row['company'] ?></td>
    <td><?= $row['location'] ?></td>
    <td><a href="apply_internship.php?id=<?= $row['id'] ?>">Apply</a></td>
</tr>
<?php } ?>

</table>

</div>
</body>
</html>