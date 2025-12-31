<?php 
require 'db.php';
$con = dbConnect();

$id = $_GET['id'];

$stmt = $con->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if(isset($_POST['update'])){
	$name = $_POST['name'];
	$email = $_POST['email'];
	$course = $_POST['course'];

	$stmt = $con->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
	$stmt->execute([$name,$email,$course,$id]);

	header("Location: index.php");
}
?>

<h2>Edit Student Information</h2>
<form method="POST">
	Name : <input type="text" name="name" value="<?= $student['name']?>"><br><br>
	Email : <input type="email" name="email" value="<?= $student['email']?>"><br><br>
	Course : <input type="text" name="course" value="<?= $student['course']?>"><br><br>
	<input type="submit" name="update" value="Update Student">
</form>