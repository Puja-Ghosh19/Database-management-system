<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Student Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Student Registration</h2>

<form method="POST">
    <input name="name" placeholder="Full Name" required>
    <input name="email" placeholder="Email" required>
    <input name="password" placeholder="Password" required>
    <button name="register">Register</button>
</form>

<?php
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $conn->query("INSERT INTO students(name,email,password)
                  VALUES('$name','$email','$pass')");

    echo "<p style='color:green;'>Registration Successful!</p>";
}
?>
</div>

</body>
</html>