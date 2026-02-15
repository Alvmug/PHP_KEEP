<?php
$servername = "localhost";
$dbname = "TEST";
$username = "root";
$password = "";

$conn = new mysqli($servername, $dbname, $username, $password);
if($conn){
    echo "DB connected successfully";
}
?>