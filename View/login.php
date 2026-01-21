<?php
session_start();
if (!empty($_SESSION['admin_logged_in'])) {
    header("Location: dashboard.php");
    exit;
}
require_once __DIR__ . '/../Models/csrf.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - AIUB Photography Club</title>
    <link rel="stylesheet" href="../Assets/css/style.css">
</head>
<body>
    <nav>
        <a href="../index.php">HOME</a>
        <a href="blog_list.php">BLOG</a>
        <a href="notice_list.php">NOTICE BOARD</a>
        <a href="gallery.php">GALLERY</a>
        <a href="results.php">RESULTS</a>
        <?php if (!empty($_SESSION['admin_logged_in'])): ?>
        <a href="dashboard.php">DASHBOARD</a>
        <a href="../Controller/Logout.php">LOGOUT</a>
        <span style="margin-left:auto; color:white; font-weight:bold;">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</span>
        <?php else: ?>
        <a href="login.php">ADMIN LOGIN</a>
        <?php endif; ?>
    </nav>

    <div class="container">
        <div class="card panel-center">
            <h2>Admin Login</h2>

            <?php 
            $error = $_GET['error'] ?? '';
            if ($error === 'invalid') {
                echo '<div class="alert-error">Invalid Username or Password</div>';
            } elseif ($error === 'empty') {
                echo '<div class="alert-error">Please enter both username and password</div>';
            } elseif ($error === 'csrf') {
                echo '<div class="alert-error">Security token expired. Please try again.</div>';
            }
            ?>

            <form action="../Controller/AdminController.php" method="POST" onsubmit="return validateLoginForm()">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="form-row">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="form-row">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <div class="form-row">
                    <button class="btn" type="submit" name="login">Login</button>
                </div>
            </form>

            <p class="small">Don't have an account? <a href="signup.php">Sign Up here</a></p>
        </div>
    </div>

    <footer>
        <p>All rights reserved by AIUBPC 2026. Contact: 01854056655</p>
    </footer>

    <script>
        function validateLoginForm() {
            const username = document.querySelector('input[name="username"]').value.trim();
            const password = document.querySelector('input[name="password"]').value.trim();
            
            if (username === '' || password === '') {
                alert('Please fill in both username and password');
                return false;
            }
            if (username.length < 3) {
                alert('Username must be at least 3 characters');
                return false;
            }
            if (password.length < 6) {
                alert('Password must be at least 6 characters');
                return false;
            }
            return true;
        }
    </script>

</body>
</html>
