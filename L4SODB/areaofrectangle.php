<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area of Rectangle</title>
    <style>
        body{
            background-color: black;
            color: white;
            font-family: "Poppins", sans-serif;
            padding: 0;
            margin: 0;

        }
    </style>
</head>
<body>
    <h1>Names: Mugabo Alves Racine, Irakoze Gift Darcy</h1><br>
    <h1>Calculating the area of a rectangle</h1>
    <form action="" method="POST">
        <label for="">First number</label><input type="number" name="first">
        <label for="">Second number</label><input type="number"name="second">
        <button type="submit">Calculate</button>
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $width = $_POST["first"];
        $length = $_POST["second"];
        function calculateArea($num1, $num2){
            return $num1 * $num2;
        };
    }
    echo calculateArea($width, $length);
    ?>
</body>
</html>