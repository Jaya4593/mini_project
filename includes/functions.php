<?php
require_once 'config/database.php';

class UserAuth {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Generate random OTP
    public function generateOTP() {
        return sprintf("%06d", mt_rand(1, 999999));
    }

    // Send OTP via email
    public function sendOTP($email, $otp) {
        try {
            require_once 'config/mail_config.php';
            $mail = MailConfig::getMailer();
            
            if (!$mail) {
                error_log("Failed to initialize mailer");
                return false;
            }
            
            $mail->addAddress($email);
            $mail->Subject = 'Your OTP Code - User Auth System';
            $mail->Body = "
                <h2>Email Verification</h2>
                <p>Thank you for registering!</p>
                <p>Your OTP code is: <strong style='font-size: 24px; color: #007bff;'>{$otp}</strong></p>
                <p>This code will expire in 10 minutes.</p>
                <hr>
                <p><small>If you didn't request this, please ignore this email.</small></p>
            ";
            
            if ($mail->send()) {
                error_log("OTP sent successfully to: " . $email);
                return true;
            } else {
                error_log("PHPMailer send failed for: " . $email);
                return false;
            }
            
        } catch (Exception $e) {
            error_log("OTP Send Exception: " . $e->getMessage());
            return false;
        }
    }

    // Register new user
    public function register($full_name, $email, $password) {
        // Check if email already exists
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return "Email already exists!";
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $otp = $this->generateOTP();
        $otp_expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        // Insert user
        $query = "INSERT INTO " . $this->table_name . " 
                  SET full_name=:full_name, email=:email, password=:password, 
                  otp_code=:otp, otp_expiry=:otp_expiry";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":full_name", $full_name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->bindParam(":otp", $otp);
        $stmt->bindParam(":otp_expiry", $otp_expiry);

        if ($stmt->execute()) {
            // Send OTP email
            if ($this->sendOTP($email, $otp)) {
                return "success";
            } else {
                return "Failed to send OTP. Please try again.";
            }
        }
        return "Registration failed!";
    }

    // Verify OTP
    public function verifyOTP($email, $otp) {
        $query = "SELECT id, otp_expiry FROM " . $this->table_name . " 
                  WHERE email = :email AND otp_code = :otp";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":otp", $otp);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Check if OTP is expired
            if (strtotime($row['otp_expiry']) < time()) {
                return "OTP has expired!";
            }

            // Update user as verified
            $update_query = "UPDATE " . $this->table_name . " 
                            SET is_verified = TRUE, otp_code = NULL, otp_expiry = NULL 
                            WHERE email = :email";
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bindParam(":email", $email);
            
            if ($update_stmt->execute()) {
                return "success";
            }
        }
        return "Invalid OTP!";
    }

    // Login user
    public function login($email, $password) {
        $query = "SELECT id, full_name, password, is_verified FROM " . $this->table_name . " 
                  WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user['is_verified']) {
                return "Please verify your email first!";
            }

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $email;
                return "success";
            }
        }
        return "Invalid email or password!";
    }

    // Forgot password
    public function forgotPassword($email) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email AND is_verified = TRUE";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $token = bin2hex(random_bytes(50));
            $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

            // Store token in password_resets table
            $query = "INSERT INTO password_resets (email, token, expiry) VALUES (:email, :token, :expiry)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":token", $token);
            $stmt->bindParam(":expiry", $expiry);

            if ($stmt->execute()) {
                // Send reset link
                $reset_link = "http://localhost/user_auth_system/reset_password.php?token=" . $token;
                
                try {
                    require_once 'config/mail_config.php';
                    $mail = MailConfig::getMailer();
                    
                    if (!$mail) {
                        return "Failed to initialize mailer.";
                    }
                    
                    $mail->addAddress($email);
                    $mail->Subject = 'Password Reset Request';
                    $mail->Body = "
                        <h2>Password Reset</h2>
                        <p>Click the link below to reset your password:</p>
                        <a href='{$reset_link}' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Reset Password</a>
                        <p>Or copy this link: {$reset_link}</p>
                        <p>This link will expire in 1 hour.</p>
                        <hr>
                        <p><small>If you didn't request a password reset, please ignore this email.</small></p>
                    ";
                    
                    if ($mail->send()) {
                        return "success";
                    }
                } catch (Exception $e) {
                    error_log("Password Reset Email Error: " . $e->getMessage());
                    return "Failed to send reset email: " . $e->getMessage();
                }
            }
        }
        return "Email not found or not verified!";
    }

    // Reset password
    public function resetPassword($token, $new_password) {
        $query = "SELECT email FROM password_resets WHERE token = :token AND expiry > NOW()";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":token", $token);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $email = $row['email'];

            // Hash new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password
            $update_query = "UPDATE " . $this->table_name . " SET password = :password WHERE email = :email";
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bindParam(":password", $hashed_password);
            $update_stmt->bindParam(":email", $email);

            if ($update_stmt->execute()) {
                // Delete used token
                $delete_query = "DELETE FROM password_resets WHERE token = :token";
                $delete_stmt = $this->conn->prepare($delete_query);
                $delete_stmt->bindParam(":token", $token);
                $delete_stmt->execute();

                return "success";
            }
        }
        return "Invalid or expired reset token!";
    }

    // Get user details
    public function getUserDetails($user_id) {
        $query = "SELECT id, full_name, email, created_at, updated_at 
                  FROM " . $this->table_name . " 
                  WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    // Update user profile
    public function updateProfile($user_id, $full_name, $email) {
        // Check if email already exists for other users
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email AND id != :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return "Email already exists!";
        }

        // Update user profile
        $query = "UPDATE " . $this->table_name . " 
                  SET full_name = :full_name, email = :email, updated_at = NOW() 
                  WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":full_name", $full_name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":user_id", $user_id);

        if ($stmt->execute()) {
            // Update session data
            $_SESSION['full_name'] = $full_name;
            $_SESSION['email'] = $email;
            return "success";
        }
        return "Profile update failed!";
    }

    // Change password
    public function changePassword($user_id, $current_password, $new_password) {
        // Get current password
        $query = "SELECT password FROM " . $this->table_name . " WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify current password
            if (password_verify($current_password, $user['password'])) {
                // Hash new password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                // Update password
                $update_query = "UPDATE " . $this->table_name . " 
                                SET password = :password, updated_at = NOW() 
                                WHERE id = :user_id";
                $update_stmt = $this->conn->prepare($update_query);
                $update_stmt->bindParam(":password", $hashed_password);
                $update_stmt->bindParam(":user_id", $user_id);
                
                if ($update_stmt->execute()) {
                    return "success";
                }
            } else {
                return "Current password is incorrect!";
            }
        }
        return "Password change failed!";
    }

    // Delete account
    public function deleteAccount($user_id, $password) {
        // Verify password first
        $query = "SELECT password FROM " . $this->table_name . " WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($password, $user['password'])) {
                // Delete user (this will cascade to password_resets due to foreign key)
                $delete_query = "DELETE FROM " . $this->table_name . " WHERE id = :user_id";
                $delete_stmt = $this->conn->prepare($delete_query);
                $delete_stmt->bindParam(":user_id", $user_id);
                
                if ($delete_stmt->execute()) {
                    return "success";
                }
            } else {
                return "Password is incorrect!";
            }
        }
        return "Account deletion failed!";
    }

    // Get user by ID
    public function getUserById($id) {
        $query = "SELECT id, full_name, email, created_at FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
}
?>