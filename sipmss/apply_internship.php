<?php
include "config.php";
session_start();

if(!isset($_SESSION['student_id'])){
    header("Location: students_login.php");
    exit;
}

// check id is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Invalid internship id");
}

$sid = $_SESSION['student_id'];
$iid = intval($_GET['id']); // safety

// check if internship exists
$check = $conn->query("SELECT id FROM internships WHERE id = $iid");
if($check->num_rows == 0){
    die("Internship not found");
}

// insert application
$sql = "INSERT INTO applications(student_id, internship_id, status)
        VALUES($sid, $iid, 'Pending')";

if($conn->query($sql)){
    header("Location: student_dashboard.php?success=1");
    exit;
} else {
    die("Database Error: " . $conn->error);
}
?>