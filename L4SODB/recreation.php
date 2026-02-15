<?php
$passingGrade = 60;
$students = [
    ["name" => "Alice Rubayingina", "grade" => 57];
    ["name" => "Claire Mutatsimana", "grade" => 80];
    ["name" => "Mugabo Alves", "grade" => 93];
    ["name" => "Remy Mugabe", "grade" => 30];
    ["name" => "Yves Kagame", "grade" => 76];
];

function calculateAverageGrade($students){
    $total = 0;
    foreach($students as $student){
        $total += $student["grade"];
    }
    return $total / count($students);
}

function getGradeStatus($grade, $passingGrade){
    return $grade >= $passingGrade ? "Pass" : "Fail";
}

$average = calculateAverageGrade($students);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grading System</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; max-width: 600px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .pass { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Student Grading System</h2>
    
    <table>
        <tr>
            <th>Student Name</th>
            <th>Grade</th>
            <th>Status</th>
        </tr>
        <?php foreach($students as $student): ?>
        <tr>
            <td><?php echo $student["name"]; ?></td>
            <td><?php echo $student["grade"]; ?></td>
            <td class="<?php echo getGradeStatus($student["grade"], $passingGrade) === "Pass" ? "pass" : "fail"; ?>">
                <?php echo getGradeStatus($student["grade"], $passingGrade); ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <p><strong>Class Average:</strong> <?php echo round($average, 2); ?></p>
</body>
</html>