<?php
require_once "../model/db.php";
if(isset($_POST['submit'])){
$student_name = $_POST['studentname'];
$student_age = $_POST['studentage'];
$email = $_POST['email'];
$student_marks = $_POST['studentmarks'];
$insert = "INSERT INTO students(student_name, student_age, email, student_marks) VALUES (?,?,?,?)";
$stmt = $conn -> prepare($insert);

if($stmt){
    $stmt -> bind_param('sisi', $student_name, $student_age, $email, $student_marks);
    if($stmt -> execute()){
        $stmt->close();
        $conn->close();
 
        echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Registration Successful</title>
    <style>
        body{
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: white;
        }
        .cont{
            box-shadow: 1px 3px 20px black;
            width: 80%;
            border-radius: 12px;
            margin: 5% auto;
            padding: 20px;
            font-size: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h1{
            text-align: center;
        }
        a{
            color: green;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class='cont'>
    <h1>Registration Successful</h1>
    <table>
        <tr><th>Name</th><th>Age</th><th>Email</th><th>Marks</th></tr>
        <tr><td>$student_name</td><td>$student_age</td><td>$email</td><td>$student_marks</td></tr>
    </table>
    <p style='text-align: center; margin-top: 20px;'><a href='../views/register.php'>Register Another Student</a></p>
</div>
</body>
</html>";
        exit();
    }else{
        echo "Execution Error: " . $stmt -> error;
        $stmt->close();
    }
}else{
    echo "Failed to prepare statement: " . $conn -> error;
}
$conn -> close();
}
?>