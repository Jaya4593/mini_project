<?php
require_once 'includes/session.php';
require_once 'includes/functions.php';

redirectIfLoggedIn();

$message = '';
$message_type = '';

if ($_POST) {
    $userAuth = new UserAuth();
    $result = $userAuth->register(
        $_POST['full_name'],
        $_POST['email'],
        $_POST['password']
    );
    
    if ($result === "success") {
        $_SESSION['verify_email'] = $_POST['email'];
        header("Location: verify_otp.php");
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
    <title>Register - User Auth System</title>
    <link rel="stylesheet" href="assets/css/style.css?v=reg-00188F-EC008C-1">
</head>
<body class="auth-page register-page">
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-left">
                <div class="auth-left-content">
                    <div class="auth-tabs">
                        <a href="login.php" class="auth-tab">Login</a>
                        <span class="auth-tab active">Sign Up</span>
                    </div>
                </div>
            </div>
            <div class="auth-right">
                <div class="auth-header">
                    <h2>Create Account</h2>
                </div>
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type === 'error' ? 'error' : 'success'; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" onsubmit="return validateForm('register')" class="auth-form">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <div class="auth-actions">
                        <button type="submit" class="btn pill">Register</button>
                    </div>
                </form>
                <div class="links auth-links">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>