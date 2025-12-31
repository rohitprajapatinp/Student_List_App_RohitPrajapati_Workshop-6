<?php 
require "db.php";
$con = dbConnect();

$stmt = $con->query("SELECT * FROM students");
$data = $stmt->fetchall();
?>

<h2>Students List</h2>

<table border="1">
	<thead>
		<tr>
			<th>ID</th>
			<th>Name</th>
			<th>Email</th>
			<th>Course</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		foreach ($data as $student) {
			echo "<tr>
			<td>".$student['id']."</td>
			<td>".$student['name']."</td>
			<td>".$student['email']."</td>
			<td>".$student['course']."</td>
			<td>
				<a href = 'edit.php?id=".$student['id']."'>Edit</a> |
				<a href = 'delete.php?id=".$student['id']."'>Delete</a>
			</td>
			</tr>";
		}
		?>
	</tbody>
</table>

<h2>Add New Student</h2>
<form method="POST" action="insert.php">
	Name : <input type="text" name="name" required><br><br>
	Email : <input type="email" name="email" required><br><br>
	Course : <input type="text" name="course" required><br><br>
	<input type="submit" name="submit" value="Add Student">
</form>