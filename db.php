<?php 
	function dbConnect(){
		$server = "mysql:host=localhost;dbname=school_db";
		$user = "root";
		$password = "";
		try{
			$con = new PDO($server, $user, $password);
			$con->exec("CREATE TABLE IF NOT EXISTS students(id INT AUTO_INCREMENT PRIMARY KEY,
				name VARCHAR(100),
				email VARCHAR(100),
				course VARCHAR(100))");
			
        	$count = $con->query("SELECT COUNT(*) FROM students")->fetchColumn();

	        if($count == 0){
            $con->exec("INSERT INTO students (name, email, course) VALUES
                ('Alice', 'alice@example.com', 'Math'),
                ('Bob', 'bob@example.com', 'Science'),
                ('Charlie', 'charlie@example.com', 'English'),
                ('David', 'david@example.com', 'History'),
                ('Eva', 'eva@example.com', 'Biology')");
        	}
			echo "Database connected successfully.";
		}catch(PDOException $e){
			die("Database failed to connect." . $e->getMessage());
		}
		return $con;
	}
	dbConnect()
?>