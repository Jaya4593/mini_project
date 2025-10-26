<?php
require_once 'includes/session.php';
require_once 'includes/functions.php';

redirectIfLoggedIn();

$message = '';
$message_type = '';

if ($_POST) {
    $userAuth = new UserAuth();
    $result = $userAuth->login($_POST['email'], $_POST['password']);
    
    if ($result === "success") {
        header("Location: dashboard.php");
        exit();
    } else {
        $message = $result;
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - User Auth System</title>
    <link rel="stylesheet" href="assets/css/style.css?v=authcard-1">
</head>
<body class="auth-page login-page">
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-left">
                <div class="auth-left-content">
                    <div class="auth-tabs">
                        <span class="auth-tab active">Login</span>
                        <a href="register.php" class="auth-tab">Sign Up</a>
                    </div>
                </div>
            </div>
            <div class="auth-right">
                <div class="auth-header">
                    <h2>Login</h2>
                </div>
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type === 'error' ? 'error' : 'success'; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" onsubmit="return validateForm('login')" class="auth-form">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="auth-actions">
                        <button type="submit" class="btn pill">Login</button>
                    </div>
                </form>
                <div class="links auth-links">
                    <p><a href="forgot_password.php">Forgot Password?</a></p>
                    <p>Don't have an account? <a href="register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>