<?php
require_once 'config.php';

// If already logged in, redirect to appropriate dashboard
if (is_logged_in()) {
    switch ($_SESSION['user_role']) {
        case 'admin':
            redirect('admin/dashboard.php');
            break;
        case 'staff':
            redirect('staff/dashboard.php');
            break;
        case 'donor':
            redirect('donor/dashboard.php');
            break;
        case 'family_member':
            redirect('family/dashboard.php');
            break;
    }
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("SELECT user_id, username, password_hash, user_role, is_active FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (!$user['is_active']) {
                $error = "Your account has been deactivated. Please contact administrator.";
            } elseif (password_verify($password, $user['password_hash'])) {
                // Login successful
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_role'] = $user['user_role'];
                
                // Update last login
                $update_stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
                $update_stmt->bind_param("i", $user['user_id']);
                $update_stmt->execute();
                
                // Log the login
                $log_stmt = $db->prepare("INSERT INTO system_logs (user_id, action_type, action_description, ip_address) VALUES (?, 'login', 'User logged in', ?)");
                $ip = $_SERVER['REMOTE_ADDR'];
                $log_stmt->bind_param("is", $user['user_id'], $ip);
                $log_stmt->execute();
                
                // Redirect based on role
                switch ($user['user_role']) {
                    case 'admin':
                        redirect('admin/dashboard.php');
                        break;
                    case 'staff':
                        redirect('staff/dashboard.php');
                        break;
                    case 'donor':
                        redirect('donor/dashboard.php');
                        break;
                    case 'family_member':
                        redirect('family/dashboard.php');
                        break;
                }
            } else {
                $error = "Invalid email or password";
            }
        } else {
            $error = "Invalid email or password";
        }
        
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Old Home Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>Old Home Management System</h1>
                <p>Welcome back! Please login to your account</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="login-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>
                
                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot_password.php">Forgot Password?</a>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="login-footer">
                <p>New family member? <a href="family_register.php">Register Here</a></p>
                <p>Want to donate? <a href="donor_register.php">Become a Donor</a></p>
            </div>
        </div>
    </div>
</body>
</html>
