<?php
require_once 'includes/session.php';
require_once 'includes/functions.php';

redirectIfLoggedIn();

$message = '';
$message_type = '';

if ($_POST) {
    $userAuth = new UserAuth();
    $result = $userAuth->forgotPassword($_POST['email']);
    
    if ($result === "success") {
        $message = "Password reset link has been sent to your email!";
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
    <title>Forgot Password - User Auth System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type === 'error' ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">Enter your email address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
        
        <div class="links">
            <p><a href="login.php">Back to Login</a></p>
        </div>
    </div>
</body>
</html>