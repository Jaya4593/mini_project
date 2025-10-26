<?php
require_once 'includes/session.php';
require_once 'includes/functions.php';

redirectIfLoggedIn();

$message = '';
$message_type = '';
$token = $_GET['token'] ?? '';

if (!$token) {
    header("Location: login.php");
    exit();
}

if ($_POST) {
    $userAuth = new UserAuth();
    $result = $userAuth->resetPassword($token, $_POST['password']);
    
    if ($result === "success") {
        $message = "Password reset successfully! You can now login with your new password.";
        $message_type = 'success';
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
    <title>Reset Password - User Auth System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Reset Password</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type === 'error' ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($message_type !== 'success'): ?>
            <form method="POST" onsubmit="return validatePassword()">
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn">Reset Password</button>
            </form>
        <?php else: ?>
            <div class="links">
                <p><a href="login.php">Go to Login</a></p>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>