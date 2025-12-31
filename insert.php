<?php 
require "db.php";
$con = dbConnect();
$name = $_POST['name'];
$email = $_POST['email'];
$course = $_POST['course'];

$sql = "INSERT INTO students (name, email, course) VALUES (?,?,?)";
$stmt = $con->prepare($sql);
$stmt->execute([$name,$email,$course]);
header("Location: index.php");
?>