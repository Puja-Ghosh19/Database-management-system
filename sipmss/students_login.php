<?php
include "config.php";
session_start();

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = $conn->query("SELECT * FROM students WHERE email='$email' AND password='$pass'");

    if($q->num_rows == 1){
        $data = $q->fetch_assoc();
        $_SESSION['student_id'] = $data['id'];
        $_SESSION['student_name'] = $data['name'];
        header("Location: student_dashboard.php");
        exit;
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Student Login</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

</div>
</body>
</html>