<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Applications</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>All Applications</h2>

<table class="table">
<tr>
    <th>Student</th>
    <th>Internship</th>
    <th>Status</th>
</tr>

<?php
$q = $conn->query("
SELECT applications.*, students.name AS sname, internships.title 
FROM applications
JOIN students ON applications.student_id = students.id
JOIN internships ON applications.internship_id = internships.id
");

while($r = $q->fetch_assoc()){
?>
<tr>
    <td><?= $r['sname'] ?></td>
    <td><?= $r['title'] ?></td>
    <td><?= $r['status'] ?></td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>