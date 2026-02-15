<?php

$PASSING_GRADE = 60;
$MAX_GRADE = 100;


$students = array(
    ['name' => 'Alice Uwase', 'grade' => 40],
    ['name' => 'Bob Mugisha', 'grade' => 42],
    ['name' => 'Claire Iradukunda', 'grade' => 78],
    ['name' => 'David Habimana', 'grade' => 91],
    ['name' => 'Emma Nyiramana', 'grade' => 33],
    ['name' => 'Frank Ndayisaba', 'grade' => 67],
    ['name' => 'Grace Mukamana', 'grade' => 56],
    ['name' => 'Henry Rukundo', 'grade' => 29]
)
;

function calculateAverageGrade($students) {
    $total = 0;
    $count = count($students);
    
    foreach ($students as $student) {
        $total += $student['grade'];
    }
    
    return $count > 0 ? round($total / $count, 2) : 0;
}

function getPassingStudents($students, $passingGrade) {
    $passed = [];
    
    foreach ($students as $student) {
        if ($student['grade'] >= $passingGrade) {
            $passed[] = $student;
        }
    }
    
    return $passed;
}

function getFailingStudents($students, $passingGrade) {
    $failed = [];
    
    foreach ($students as $student) {
        if ($student['grade'] < $passingGrade) {
            $failed[] = $student;
        }
    }
    
    return $failed;
}


function getGradeClassification($grade, $passingGrade) {
    if ($grade >= 80) return "Excellent";
    if ($grade >= 70) return "Good";
    if ($grade >= $passingGrade) return "Pass";
    return "Fail";
}
function displayStudentResults($students, $passingGrade) {
    echo "<h3>Student Results</h3>";
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background-color: #f2f2f2;'>
            <th>Student Name</th>
            <th>Grade</th>
            <th>Status</th>
            <th>Classification</th>
          </tr>";
    
    foreach ($students as $student) {
        $status = $student['grade'] >= $passingGrade ? "PASS" : "FAIL";
        $classification = getGradeClassification($student['grade'], $passingGrade);
        $rowColor = $student['grade'] >= $passingGrade ? '#d4edda' : '#f8d7da';
        
        echo "<tr style='background-color: $rowColor;'>
                <td>{$student['name']}</td>
                <td>{$student['grade']}</td>
                <td><strong>$status</strong></td>
                <td>$classification</td>
              </tr>";
    }
    echo "</table>";
}

$averageGrade = calculateAverageGrade($students);
$passingStudents = getPassingStudents($students, $PASSING_GRADE);
$failingStudents = getFailingStudents($students, $PASSING_GRADE);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grades Management - WORLD MISSION HIGH SCHOOL</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; }
        .summary { background: #e8f4fc; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .stats { display: flex; justify-content: space-around; margin: 20px 0; }
        .stat-box { text-align: center; padding: 15px; background: white; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); flex: 1; margin: 0 10px; }
        .pass { color: #27ae60; font-weight: bold; }
        .fail { color: #e74c3c; font-weight: bold; }
        table { margin: 20px 0; }
        th { background-color: #3498db; color: white; }
        input:focus{
            outline: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>WORLD MISSION HIGH SCHOOL</h1>
            <h2>Nyarugenge District, Kigali City</h2>
            <h3>Student Grades Management System</h3>
        </div>

        <div class="summary">
            <h3>Class Summary</h3>
            <div class="stats">
                <div class="stat-box">
                    <h4>Total Students</h4>
                    <p style="font-size: 24px; color: #3498db;"><?php echo count($students); ?></p>
                </div>
                <div class="stat-box">
                    <h4>Average Grade</h4>
                    <p style="font-size: 24px; color: #9b59b6;"><?php echo $averageGrade; ?>%</p>
                </div>
                <div class="stat-box">
                    <h4>Passing Rate</h4>
                    <p style="font-size: 24px; color: #27ae60;"><?php echo round((count($passingStudents) / count($students)) * 100); ?>%</p>
                </div>
            </div>
        </div>
<form action="" method="POST">
    <label for=""><h1>Enter Student's name</h1></label><div class="info">
    <input type="text" name="studentName" id="studentName" style="width: 300px;" maxlength="20">
<br>
<label for=""><h1>Enter Score (grades)</h1></label>
<input type="number" name="studentGrades" id="score" style="width: 300px;"> 
<br>
<br>
<button style="border: none; width: 90px; height: 50px; background-color: skyblue; color: whitesmoke;" name="" type="submit">See Results!</button>
</div>
</form>
        <?php
        
        displayStudentResults($students, $PASSING_GRADE);
        ?>

        <div style="display: flex; gap: 20px; margin-top: 30px;">
            <div style="flex: 1; background-color: #d4edda; padding: 15px; border-radius: 5px;">
                <h3>Students Who Passed (<?php echo count($passingStudents); ?>)</h3>
                <ul>
                    <?php foreach ($passingStudents as $student): ?>
                        <li class="pass"><?php echo $student['name']; ?> - <?php echo $student['grade']; ?>%</li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div style="flex: 1; background-color: #f8d7da; padding: 15px; border-radius: 5px;">
                <h3>Students Who have failed (<?php echo count($failingStudents); ?>)</h3>
                <ul>
                    <?php foreach ($failingStudents as $student): ?>
                        <li class="fail"><?php echo $student['name']; ?> - <?php echo $student['grade']; ?>%</li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div style="margin-top: 20px; padding: 15px; background-color: #fff3cd; border-radius: 5px;">
            <h4>Grading Scale:</h4>
            <p>80-100%: Excellent | 70-79%: Good | 50-69%: Pass | Below 50%: Fail</p>
            <p><strong>Passing Grade:</strong> <?php echo $PASSING_GRADE; ?>%</p>
        </div>
    </div>
    <?php 
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST["studentName"];
    $score = $_POST["studentGrades"];

    
    $students[] = ['name' => $name, 'grade' => $score];

  
    $averageGrade = calculateAverageGrade($students);
    $passingStudents = getPassingStudents($students, $PASSING_GRADE);
    $failingStudents = getFailingStudents($students, $PASSING_GRADE);

    displayStudentResults($students, $PASSING_GRADE);
}
?>
</body>
</html>