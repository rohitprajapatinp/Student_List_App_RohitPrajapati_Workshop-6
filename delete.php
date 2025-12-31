<?php 
require "db.php";
$con = dbConnect();

$id = $_GET['id'];

$stmt = $con->prepare("DELETE FROM students WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
?>