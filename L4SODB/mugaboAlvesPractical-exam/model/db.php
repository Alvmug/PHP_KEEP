<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "wonder";
$conn = new mysqli($servername, $username, $password, $dbname);


if($conn){
    echo "Database Connected!";
}
else{
    echo "Error!";
}
?>