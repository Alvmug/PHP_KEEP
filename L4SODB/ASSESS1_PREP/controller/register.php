<?php
 require_once "..model/db.php";
if(isset($_POST["submit"])){
$username = $_POST["user_name"];
$password = $_POST["password"];
$insert = "INSERT INTO testing(username, password), VALUES(?,?)";
$stmt = $conn -> prepare($insert);
if($stmt){
    $stmt -> bind_param('ss', $username, $password);
    if($stmt -> execute()){
        header('Location: ../controller/login.php');
        exit();
}
else{
    echo 'Connection error'. $stmt -> error;
}
}
else{
echo 'Failed to prepare statement'. $conn -> error;
}
$conn -> close();
}
?>