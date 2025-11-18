<?php
$conn = new mysqli("localhost","root","","sipmss");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>