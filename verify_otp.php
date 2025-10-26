<?php
require_once 'includes/session.php';

if (!isset($_SESSION['verify_email'])) {
    header("Location: register.php");
    exit();
}

$message = '';
$message_type = '';

if ($_POST) {
    require_once 'includes/functions.php';
    $userAuth = new UserAuth();
    $result = $userAuth->verifyOTP($_SESSION['verify_email'], $_POST['otp']);
    
    if ($result === "success") {
        unset($_SESSION['verify_email']);
        $message = "Account verified successfully! You can now login.";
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
    <title>Verify OTP - User Auth System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Verify Your Email</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type === 'error' ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($message_type !== 'success'): ?>
            <form method="POST">
                <div class="form-group">
                    <label for="otp">Enter 6-digit OTP</label>
                    <input type="text" id="otp" name="otp" maxlength="6" required 
                           pattern="[0-9]{6}" title="Please enter exactly 6 digits">
                </div>
                
                <button type="submit" class="btn">Verify OTP</button>
            </form>
            
            <div class="links">
                <p><a href="login.php">Back to Login</a></p>
            </div>
        <?php else: ?>
            <div class="links">
                <p><a href="login.php">Go to Login</a></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>