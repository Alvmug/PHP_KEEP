<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../views/style.css">
</head>
<body style="animation: fadeIn 0.8s ease-in;">
 <header>
    <nav>
        <div class="navbar">
           <span class="logo">RegistrAdd</span>
            <a href="../views/welcomepage.php">Home</a>
            <a href="../views/about.php">About me</a>
            <a href="login.php" class="login">Login</a>
            <a href="login.php" class="apply">Apply Now</a>
        </div>
    </nav>
 </header>

<div class="login-container">
    <div class="login-box">
        <h1>Welcome Back</h1>
        <p>Sign in to access your registration portal</p>
        
        <form method="POST" action="../views/portal.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <div class="form-buttons">
                <button type="submit" class="btn-primary">Start My Registration</button>
                <a href="welcomepage.php" class="btn-secondary">View Programs</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>