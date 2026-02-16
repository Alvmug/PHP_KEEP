<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="animation: fadeIn 0.8s ease-in;">
<div class="portal-wrapper">
    <!-- Sidebar -->
    <div class="portal-sidebar">
        <h3>Portal Menu</h3>
        <ul class="sidebar-nav">
            <li><a href="portal.php" class="active">Dashboard</a></li>
            <li><a href="add-user.php">Add new user</a></li>
            <li><a href="register-student.php">Register new student</a></li>
            <li><a href="../controller/login.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="portal-content">
        <!-- Header with Navbar -->
        <div class="portal-header">
            <nav>
                <div class="navbar">
                   <span class="logo">RegistrAdd</span>
                    <a href="welcomepage.php">Home</a>
                    <a href="about.php">About me</a>
                    <a href="login.php" class="login">Login</a>
                    <a href="register.php" class="apply">Apply Now</a>
                </div>
            </nav>
        </div>

        <!-- Main Content Area -->
      
<?php
require_once "../model/db.php";

$error = '';
$table = 'l4_sod_b';

$columns = [];
$colRes = $conn->query("SHOW COLUMNS FROM `$table`");
if ($colRes) {
    while ($c = $colRes->fetch_assoc()) {
        $columns[] = $c['Field'];
    }
} else {
    $error = "Table `$table` not found or inaccessible: " . $conn->error;
}

function find_col($candidates, $columns) {
    foreach ($candidates as $cand) {
        foreach ($columns as $col) {
            if (strcasecmp($col, $cand) === 0) return $col;
        }
    }
    
    foreach ($columns as $col) {
        foreach ($candidates as $cand) {
            if (stripos($col, $cand) !== false) return $col;
        }
    }
    return null;
}

$nameCandidates = ['username','student_name','name','full_name','first_name','studentname','fullname'];
$emailCandidates = ['email','e_mail','mail'];
$idCandidates = ['studentId','student_id','id','sid','studentnumber','student_no'];

$nameCol = find_col($nameCandidates, $columns);
$emailCol = find_col($emailCandidates, $columns);
$idCol = find_col($idCandidates, $columns);


if (isset($_POST['submit'])) {
    $username = trim($_POST['student_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $studentId = intval($_POST['id'] ?? 0);

    $insertCols = [];
    $placeholders = [];
    $types = '';
    $values = [];

    if ($nameCol) { $insertCols[] = "`$nameCol`"; $placeholders[] = '?'; $types .= 's'; $values[] = $username; }
    if ($emailCol) { $insertCols[] = "`$emailCol`"; $placeholders[] = '?'; $types .= 's'; $values[] = $email; }
    if ($idCol) { $insertCols[] = "`$idCol`"; $placeholders[] = '?'; $types .= 'i'; $values[] = $studentId; }

    if (empty($insertCols)) {
        $error = 'No matching table columns found to insert student data.';
    } else {
        $sql = "INSERT INTO `$table` (" . implode(', ', $insertCols) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            
            $tmp = [];
            $tmp[] = &$types;
            foreach ($values as $k => $v) {
                $tmp[] = &$values[$k];
            }
            call_user_func_array([$stmt, 'bind_param'], $tmp);

            if ($stmt->execute()) {
                header('Location: portal.php?success=1');
                exit();
            } else {
                $error = 'Insert failed: ' . $stmt->error;
            }
        } else {
            $error = 'Failed to prepare insert: ' . $conn->error;
        }
    }
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '<div class="alert success">Student registered successfully</div>';
}
if (!empty($error)) {
    echo '<div class="alert error">' . htmlspecialchars($error) . '</div>';
}


if (empty($error)) {
    $result = $conn->query("SELECT * FROM `$table`");
    if ($result) {
        if ($result->num_rows > 0) {
            echo '<h2>Registered students</h2>';
            echo '<table class="students-table">';
            echo '<thead><tr><th>Name</th><th>Email</th><th>Student ID</th></tr></thead><tbody>';
            while ($row = $result->fetch_assoc()) {
              
                $displayName = '';
                if ($nameCol && isset($row[$nameCol])) {
                    $displayName = $row[$nameCol];
                } else {
                    foreach ($row as $k => $v) {
                        if (stripos($k, 'name') !== false) { $displayName = $v; break; }
                    }
                    if ($displayName === '') {
                        foreach ($row as $k => $v) {
                            if (!in_array(strtolower($k), array_map('strtolower', [$emailCol, $idCol]))) { $displayName = $v; break; }
                        }
                    }
                }

                $displayEmail = ($emailCol && isset($row[$emailCol])) ? $row[$emailCol] : (isset($row['email']) ? $row['email'] : '');
                $displayId = ($idCol && isset($row[$idCol])) ? $row[$idCol] : (isset($row['id']) ? $row['id'] : '');

                echo '<tr><td>' . htmlspecialchars($displayName) . '</td><td>' . htmlspecialchars($displayEmail) . '</td><td>' . htmlspecialchars($displayId) . '</td></tr>';
            }
            echo '</tbody></table>';
        } else {
            echo '<p>No students registered yet.</p>';
        }
    } else {
        echo '<div class="alert error">Could not fetch students: ' . htmlspecialchars($conn->error) . '</div>';
    }
}

$conn->close();
?>
</body>
</html>
