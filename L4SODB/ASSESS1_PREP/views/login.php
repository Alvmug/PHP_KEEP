<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form - TESTING
    </title>
</head>
<body>
    <form action="" method="POST">
         <label for="name">
            Enter the name
         </label><br>
         <input type="text" name="student_name"><br>
          <label for="marks">
            Enter the marks
         </label><br>
         <input type="number" name="marks"><br>
         <button type="submit" name="submit" style="color: black;">REGISTER!</button>
    </form>
    <?php
    if(isset($_POST["submit"])){
        $name = $_POST['student_name'];
        $marks = $_POST['marks'];
        function calculateAverage($marks){
            $total = $marks;
            $average = $marks/100 * 100;
            return $average;
        }
        function checkElligibility($average){
            if($average >= 50){
                return "Passed!";
            }
            else{
                return "Failed!";
            }
        }
        $status = checkElligibility();
        echo calculateAverage($marks);
        echo $status;
        echo "<h1>Student: $name</h1><br>
        <h1>Average: $average</h1><br>
        <h1>Status: $status</h1><br>
        ";

    }
    ?>
</body>
</html>