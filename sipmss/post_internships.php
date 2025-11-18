<?php 
include "config.php"; 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post Internship</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Create Internship Post</h2>

    <form method="POST">
        <input name="title" placeholder="Internship Title" required>
        <input name="company" placeholder="Company Name" required>
        <input name="location" placeholder="Location" required>
        <textarea name="desc" placeholder="Description"></textarea>
        <button type="submit" name="post">Post</button>
    </form>

<?php
if(isset($_POST["post"])){

    $title = $_POST['title'];
    $company = $_POST['company'];
    $location = $_POST['location'];
    $desc = $_POST['desc'];

    // Prepare statement
    $stmt = $conn->prepare("INSERT INTO internships (title, company, description, location) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $company, $desc, $location);

    if($stmt->execute()){
        echo "<p style='color:green;'>Internship posted successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: ".$stmt->error."</p>";
    }

    $stmt->close();
}
$conn->close();
?>
</div>
</body>
</html>