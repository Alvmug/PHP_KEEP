<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="portal-wrapper">
    <!-- Sidebar -->
    <div class="portal-sidebar">
        <h3>Portal Menu</h3>
        <ul class="sidebar-nav">
            <li><a href="portal.php" class="active">Dashboard</a></li>
            <li><a href="add-user.php">Add new user</a></li>
            <li><a href="register-student.php">Register new student</a></li>
            <li><a href="logout.php">Logout</a></li>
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
            <center><h1>Welcome to Your Registration Portal</h1></center>
            <center><p>Manage your student registrations and administrative tasks</p></center>

            <div class="dashboard-grid">
                <fieldset><legend>
                    User form
                </legend>
            <form method="POST" action="portal.php">
                <div class="studentname">
                    <label for="student_name">Student name:</label>
                    <input type="text" id="student_name" name="student_name" required>
                </div>
                <div class="email">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="Id">
                    <label for="id">Id:</label>
                    <input type="number" id="id" name="id" max="9" required>
                </div>
                <button type="submit" name="submit" class="btn-primary">Add</button>
            </form></fieldset>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
