<?php
require_once "../model/db.php";
if(isset($_POST['submit'])){
$username = $_POST['username'];
$password = $_POST['password'];
$insert = "INSERT INTO shopkeeper(username, password) VALUES (?,?)";
$stmt = $conn -> prepare($insert);

if($stmt){
    $stmt -> bind_param('ss', $username, $password);
    if($stmt -> execute()){
        header("Location:../view/login");
        exit();
    }else{
        echo "Connection Error".$stmt -> error;
    }
}else{
    echo "failed to prepare statement".$conn -> error;
}
$conn -> close();
}
?>