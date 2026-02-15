<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "StudentRegistration";
$conn = new mysqli($servername, $username, $password);

if($conn->connect_error){
    echo "Error: " . $conn->connect_error;
}
else{
    echo "Database Connected!";
    $createDB = "CREATE DATABASE IF NOT EXISTS $dbname";
    if ($conn->query($createDB) === TRUE) {
        echo "Database '$dbname' is ready. ";
    } else {
        echo "Error creating database: " . $conn->error;
    }
    $conn->select_db($dbname);
    $dropTable = "DROP TABLE IF EXISTS students";
    if ($conn->query($dropTable) === TRUE) {
        echo "Old table dropped. ";
    } else {
        echo "Error dropping table: " . $conn->error;
    }

    $createTable = "CREATE TABLE students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_name VARCHAR(255) NOT NULL,
        student_age INT NOT NULL,
        email VARCHAR(255) NOT NULL,
        student_marks INT NOT NULL
    )";
    if ($conn->query($createTable) === TRUE) {
        echo "Table 'students' created successfully.";
    } else {
        echo "Error creating table: " . $conn->error;
    }
}

?>
