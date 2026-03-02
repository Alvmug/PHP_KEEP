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
            <li><a href="add-user.php">Register new student</a></li>
            <li><a href="/welcomepage.php">Logout</a></li>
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
        <div class="portal-main">
<?php
require_once "../model/db.php";

$error = '';
$success = '';
$table = 'l4_sod_b';

$columns = [];
$pkCol = null;
$colRes = $conn->query("SHOW COLUMNS FROM `$table`");
if ($colRes) {
    while ($c = $colRes->fetch_assoc()) {
        $columns[] = $c['Field'];
        if (isset($c['Key']) && $c['Key'] === 'PRI') {
            $pkCol = $c['Field'];
        }
    }
    if (!$pkCol && count($columns) > 0) {
        $pkCol = $columns[0];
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
if (!$pkCol) $pkCol = $idCol ?: $nameCol ?: $columns[0];

// Handle delete
if (isset($_POST['action']) && $_POST['action'] === 'delete' && $pkCol && isset($_POST['id'])) {
    $id = $conn->real_escape_string($_POST['id']);
    $sql = "DELETE FROM `$table` WHERE `$pkCol` = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('s', $id);
        if ($stmt->execute()) {
            header('Location: portal.php?deleted=1');
            exit;
        }
        $error = 'Delete failed: ' . $stmt->error;
    }
}

// Handle update
if (isset($_POST['action']) && $_POST['action'] === 'update' && $pkCol && isset($_POST['id'])) {
    $id = trim($_POST['id']);
    $username = trim($_POST['student_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $studentId = trim($_POST['student_id'] ?? '');
    $sets = [];
    $types = '';
    $values = [];
    if ($nameCol) { $sets[] = "`$nameCol` = ?"; $types .= 's'; $values[] = $username; }
    if ($emailCol) { $sets[] = "`$emailCol` = ?"; $types .= 's'; $values[] = $email; }
    if ($idCol && $studentId !== '') { $sets[] = "`$idCol` = ?"; $types .= 's'; $values[] = $studentId; }
    if (!empty($sets)) {
        $types .= 's';
        $values[] = $id;
        $sql = "UPDATE `$table` SET " . implode(', ', $sets) . " WHERE `$pkCol` = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $tmp = [&$types];
            foreach ($values as $k => $v) { $tmp[] = &$values[$k]; }
            call_user_func_array([$stmt, 'bind_param'], $tmp);
            if ($stmt->execute()) {
                header('Location: portal.php?updated=1');
                exit;
            }
            $error = 'Update failed: ' . $stmt->error;
        }
    }
}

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
    $success = 'Student registered successfully.';
}
if (isset($_GET['updated']) && $_GET['updated'] == 1) {
    $success = 'Student updated successfully.';
}
if (isset($_GET['deleted']) && $_GET['deleted'] == 1) {
    $success = 'Student deleted successfully.';
}

$editId = isset($_GET['edit']) ? trim($_GET['edit']) : null;
$editRow = null;
if ($editId && $pkCol && empty($error)) {
    $stmt = $conn->prepare("SELECT * FROM `$table` WHERE `$pkCol` = ?");
    if ($stmt) {
        $stmt->bind_param('s', $editId);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $editRow = $res->fetch_assoc();
        }
    }
}

// Fetch total count and data
$totalCount = 0;
$result = null;
if (empty($error)) {
    $result = $conn->query("SELECT * FROM `$table`");
    if ($result) $totalCount = $result->num_rows;
}
?>

<?php if ($success): ?>
    <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (empty($error)): ?>
    <!-- Dashboard stats -->
    <div class="dashboard-stats">
        <div class="stat-card">
            <span class="stat-icon">👥</span>
            <div class="stat-info">
                <span class="stat-value"><?php echo (int) $totalCount; ?></span>
                <span class="stat-label">Total Students</span>
            </div>
        </div>
        <div class="stat-card">
            <span class="stat-icon">📋</span>
            <div class="stat-info">
                <span class="stat-value"><?php echo $idCol ? 'Active' : '—'; ?></span>
                <span class="stat-label">Registry</span>
            </div>
        </div>
    </div>

    <!-- Add student form (on-portal) -->
    <div class="add-student-card">
        <h3 class="add-student-title">Add new student</h3>
        <form method="post" action="portal.php" class="add-student-form">
            <div class="add-student-fields">
                <div class="form-group">
                    <label for="student_name">Name</label>
                    <input type="text" id="student_name" name="student_name" placeholder="Student name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email address" required>
                </div>
                <div class="form-group">
                    <label for="id">Student ID</label>
                    <input type="number" id="id" name="id" placeholder="ID" min="1" required>
                </div>
                <div class="form-group form-group-submit">
                    <button type="submit" name="submit" class="btn-add-submit">Add student</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Search bar -->
    <div class="dashboard-toolbar">
        <div class="search-box">
            <label for="search-students" class="sr-only">Search students</label>
            <input type="text" id="search-students" placeholder="Search by name, email, or ID..." aria-label="Search students">
        </div>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="table-wrap">
            <h2 class="section-title">Registered Students</h2>
            <table class="students-table" id="students-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Student ID</th>
                        <th class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result->data_seek(0);
                while ($row = $result->fetch_assoc()):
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
                    $pkVal = $pkCol && isset($row[$pkCol]) ? $row[$pkCol] : $displayId;
                ?>
                    <tr data-name="<?php echo htmlspecialchars($displayName); ?>" data-email="<?php echo htmlspecialchars($displayEmail); ?>" data-id="<?php echo htmlspecialchars($displayId); ?>">
                        <td><?php echo htmlspecialchars($displayName); ?></td>
                        <td><?php echo htmlspecialchars($displayEmail); ?></td>
                        <td><?php echo htmlspecialchars($displayId); ?></td>
                        <td class="td-actions">
                            <a href="portal.php?edit=<?php echo urlencode($pkVal); ?>" class="btn-action btn-edit" aria-label="Edit">Edit</a>
                            <form method="post" class="form-delete" onsubmit="return confirm('Delete this student?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($pkVal); ?>">
                                <button type="submit" class="btn-action btn-delete" aria-label="Delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p class="empty-icon">📭</p>
            <p class="empty-text">No students registered yet. Use the form above to add one.</p>
        </div>
    <?php endif; ?>

    <?php if ($editRow): ?>
    <!-- Edit modal -->
    <div class="modal-overlay" id="edit-modal" role="dialog" aria-labelledby="edit-modal-title" aria-modal="true">
        <div class="modal-box">
            <h2 id="edit-modal-title" class="modal-title">Edit Student</h2>
            <form method="post" action="portal.php">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($editRow[$pkCol] ?? ''); ?>">
                <div class="form-group">
                    <label for="edit_name">Name</label>
                    <input type="text" id="edit_name" name="student_name" value="<?php echo htmlspecialchars($editRow[$nameCol] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="edit_email">Email</label>
                    <input type="email" id="edit_email" name="email" value="<?php echo htmlspecialchars($editRow[$emailCol] ?? ''); ?>" required>
                </div>
                <?php if ($idCol): ?>
                <div class="form-group">
                    <label for="edit_student_id">Student ID</label>
                    <input type="text" id="edit_student_id" name="student_id" value="<?php echo htmlspecialchars($editRow[$idCol] ?? ''); ?>">
                </div>
                <?php endif; ?>
                <div class="modal-actions">
                    <a href="portal.php" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('edit-modal').style.display = 'flex';
        document.getElementById('edit-modal').addEventListener('click', function(e) {
            if (e.target === this) window.location = 'portal.php';
        });
    </script>
    <?php endif; ?>

    <script>
        (function() {
            var search = document.getElementById('search-students');
            var table = document.getElementById('students-table');
            if (!search || !table) return;
            var tbody = table.getElementsByTagName('tbody')[0];
            if (!tbody) return;
            search.addEventListener('input', function() {
                var q = this.value.toLowerCase().trim();
                var rows = tbody.getElementsByTagName('tr');
                for (var i = 0; i < rows.length; i++) {
                    var r = rows[i];
                    var name = (r.getAttribute('data-name') || '').toLowerCase();
                    var email = (r.getAttribute('data-email') || '').toLowerCase();
                    var id = (r.getAttribute('data-id') || '').toLowerCase();
                    r.style.display = (q === '' || name.indexOf(q) !== -1 || email.indexOf(q) !== -1 || id.indexOf(q) !== -1) ? '' : 'none';
                }
            });
        })();
    </script>
<?php endif; ?>

        </div>
    </div>
</div>
<?php $conn->close(); ?>
</body>
</html>
