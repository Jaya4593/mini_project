<?php
require_once 'includes/session.php';
require_once 'includes/functions.php';
redirectIfNotLoggedIn();

$userAuth = new UserAuth();
$user_details = $userAuth->getUserDetails($_SESSION['user_id']);

$message = '';
$message_type = '';

// Handle form submissions
if ($_POST) {
    if (isset($_POST['update_profile'])) {
        // Update profile
        $result = $userAuth->updateProfile(
            $_SESSION['user_id'],
            $_POST['full_name'],
            $_POST['email']
        );
        
        if ($result === "success") {
            $message = "Profile updated successfully!";
            $message_type = "success";
            $user_details = $userAuth->getUserDetails($_SESSION['user_id']); // Refresh data
        } else {
            $message = $result;
            $message_type = "error";
        }
    }
    
    if (isset($_POST['change_password'])) {
        // Change password
        $result = $userAuth->changePassword(
            $_SESSION['user_id'],
            $_POST['current_password'],
            $_POST['new_password']
        );
        
        if ($result === "success") {
            $message = "Password changed successfully!";
            $message_type = "success";
        } else {
            $message = $result;
            $message_type = "error";
        }
    }
    
    if (isset($_POST['delete_account'])) {
        // Delete account
        $result = $userAuth->deleteAccount(
            $_SESSION['user_id'],
            $_POST['delete_password']
        );
        
        if ($result === "success") {
            session_destroy();
            header("Location: login.php?message=Account+deleted+successfully");
            exit();
        } else {
            $message = $result;
            $message_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Auth System</title>
    <link rel="stylesheet" href="assets/css/style.css?v=dashboard-1">
</head>
<body class="dashboard-page">
    <?php
        // Build user initials for the logo type
        $initials = '';
        $parts = preg_split('/\s+/', trim($user_details['full_name']));
        if ($parts && count($parts) > 0) {
            $initials .= strtoupper(mb_substr($parts[0], 0, 1));
            if (count($parts) > 1) { $initials .= strtoupper(mb_substr(end($parts), 0, 1)); }
        }
    ?>

    <div class="dash-wrapper">
        <aside class="dash-sidebar">
            <div class="dash-logo">UA</div>
            <nav class="dash-nav">
                <a href="#" class="active" title="Dashboard">🏠</a>
                <a href="#" title="Messages">✉️</a>
                <a href="#" title="Analytics">📊</a>
                <a href="#" title="Settings">⚙️</a>
            </nav>
            <a href="logout.php" class="dash-logout" title="Logout">⇦</a>
        </aside>

        <main class="dash-main">
            <header class="dash-header">
                <h1>Dashboard</h1>
                <p class="dash-subtitle">Manage your account settings and security</p>
            </header>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type === 'error' ? 'error' : 'success'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <section class="dash-content">
                <div class="profile-card">
                    <div class="user-logo" aria-label="User logo with initials"><?php echo $initials ?: 'U'; ?></div>
                    <div class="user-meta">
                        <div class="user-name"><?php echo htmlspecialchars($user_details['full_name']); ?></div>
                        <div class="user-email"><?php echo htmlspecialchars($user_details['email']); ?></div>
                        <div class="user-stats">
                            <div class="stat"><span>Member since</span><strong><?php echo date('M Y', strtotime($user_details['created_at'])); ?></strong></div>
                            <?php if ($user_details['updated_at'] != $user_details['created_at']): ?>
                            <div class="stat"><span>Last update</span><strong><?php echo date('M Y', strtotime($user_details['updated_at'])); ?></strong></div>
                            <?php endif; ?>
                        </div>
                        <a class="btn btn-secondary profile-btn" href="#account">View Public Profile</a>
                    </div>
                </div>

                <div class="content-card">
                    <div class="ds-tabs">
                        <button class="ds-tab-btn active" onclick="openTab(event, 'account')">Account Settings</button>
                        <button class="ds-tab-btn" onclick="openTab(event, 'security')">Security</button>
                        <button class="ds-tab-btn" onclick="openTab(event, 'notifications')">Notifications</button>
                    </div>

                    <div id="account" class="ds-tab-content active">
                        <form method="POST" class="grid-2">
                            <input type="hidden" name="update_profile" value="1">
                            <div class="form-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user_details['full_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_details['email']); ?>" required>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn">Update</button>
                            </div>
                        </form>
                    </div>

                    <div id="security" class="ds-tab-content">
                        <form method="POST" onsubmit="return validatePasswordChange()" class="grid-2">
                            <input type="hidden" name="change_password" value="1">
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" id="current_password" name="current_password" required>
                            </div>
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input type="password" id="new_password" name="new_password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_new_password">Confirm New Password</label>
                                <input type="password" id="confirm_new_password" name="confirm_new_password" required>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn">Change Password</button>
                            </div>
                        </form>
                        <div class="danger-zone">
                            <h3>Danger Zone</h3>
                            <p>Once you delete your account, there is no going back. Please be certain.</p>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone!')">
                                <input type="hidden" name="delete_account" value="1">
                                <div class="form-group">
                                    <label for="delete_password">Enter your password to confirm account deletion</label>
                                    <input type="password" id="delete_password" name="delete_password" required>
                                </div>
                                <button type="submit" class="btn btn-danger">Delete My Account</button>
                            </form>
                        </div>
                    </div>

                    <div id="notifications" class="ds-tab-content">
                        <p>Notifications preferences coming soon.</p>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        function openTab(e, tabName) {
            const contents = document.getElementsByClassName('ds-tab-content');
            for (let i = 0; i < contents.length; i++) contents[i].classList.remove('active');
            const buttons = document.getElementsByClassName('ds-tab-btn');
            for (let i = 0; i < buttons.length; i++) buttons[i].classList.remove('active');
            document.getElementById(tabName).classList.add('active');
            e.currentTarget.classList.add('active');
        }

        function validatePasswordChange() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_new_password').value;

            if (newPassword !== confirmPassword) {
                alert('New passwords do not match!');
                return false;
            }
            
            if (newPassword.length < 6) {
                alert('New password must be at least 6 characters long!');
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>