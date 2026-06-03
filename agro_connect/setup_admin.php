<?php
// setup_admin.php - ONE TIME SETUP SCRIPT
// DELETE THIS FILE AFTER USE!

require_once 'config/database.php';

// Check if this script has been used already
$setup_flag_file = __DIR__ . '/.setup_complete';

if (file_exists($setup_flag_file)) {
    die("Setup has already been completed. This script can only be used once.<br>
         <a href='login.php'>Go to Login Page</a>");
}

$error = '';
$success = '';

// Check if admin already exists
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
$admin_exists = $stmt->fetch()['count'] > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $location = trim($_POST['location']);
    
    // Validation
    if (empty($fullname) || empty($phone) || empty($password) || empty($location)) {
        $error = 'Please fill in all required fields.';
    } elseif (!preg_match('/^0[2-9]\d{8}$/', $phone)) {
        $error = 'Please enter a valid Ghana phone number (e.g., 0241234567)';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if phone already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        if ($stmt->fetch()) {
            $error = 'Phone number already registered. Please use a different number.';
        } else {
            // Create admin user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($admin_exists) {
                // Update existing admin
                $stmt = $pdo->prepare("UPDATE users SET fullname = ?, phone = ?, email = ?, password = ?, location = ? WHERE role = 'admin'");
                $result = $stmt->execute([$fullname, $phone, $email, $hashed_password, $location]);
            } else {
                // Create new admin
                $stmt = $pdo->prepare("INSERT INTO users (fullname, phone, email, password, role, location) VALUES (?, ?, ?, ?, 'admin', ?)");
                $result = $stmt->execute([$fullname, $phone, $email, $hashed_password, $location]);
            }
            
            if ($result) {
                // Create flag file to prevent re-running
                file_put_contents($setup_flag_file, date('Y-m-d H:i:s'));
                
                // Start session and log the user in
                session_start();
                $_SESSION['user_id'] = $pdo->lastInsertId() ?: $stmt->fetch();
                $_SESSION['user_name'] = $fullname;
                $_SESSION['user_role'] = 'admin';
                $_SESSION['user_phone'] = $phone;
                
                $success = true;
            } else {
                $error = 'Failed to create admin account. Please try again.';
            }
        }
    }
}

// If setup is complete and we're not POSTing, redirect to dashboard
if (isset($success) && $success === true) {
    header('Location: admin/dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agro Connect - One Time Admin Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .setup-card {
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .setup-header {
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .setup-body {
            padding: 30px;
            background: white;
        }
        .warning-banner {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card setup-card">
                    <div class="setup-header">
                        <i class="fas fa-cog" style="font-size: 48px; margin-bottom: 15px;"></i>
                        <h2>Welcome to Agro Connect</h2>
                        <p class="mb-0">One-Time Administrator Setup</p>
                    </div>
                    <div class="setup-body">
                        <div class="warning-banner">
                            <strong><i class="fas fa-exclamation-triangle"></i> Important:</strong>
                            This is a one-time setup page. After completing, this page will be disabled.
                            Please fill in your details carefully.
                        </div>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" onsubmit="return validateForm()">
                            <div class="mb-3">
                                <label for="fullname" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="fullname" name="fullname" 
                                       placeholder="Enter your full name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       placeholder="024XXXXXXX" required>
                                <small class="text-muted">Format: 0241234567 (Ghana number)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email (Optional)</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       placeholder="youremail@example.com">
                            </div>
                            
                            <div class="mb-3">
                                <label for="location" class="form-label">Location *</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       placeholder="e.g., Accra, Kumasi, Tamale" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password * (min 6 characters)</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password *</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-user-shield"></i> Create Admin Account
                            </button>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center text-muted">
                            <small>This setup will create the main administrator account for Agro Connect.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function validateForm() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            const phone = document.getElementById('phone').value;
            const fullname = document.getElementById('fullname').value;
            const location = document.getElementById('location').value;
            
            if (fullname.trim() === '') {
                alert('Please enter your full name');
                return false;
            }
            
            if (phone.trim() === '') {
                alert('Please enter your phone number');
                return false;
            }
            
            const phoneRegex = /^0[2-9]\d{8}$/;
            if (!phoneRegex.test(phone)) {
                alert('Please enter a valid Ghana phone number (e.g., 0241234567)');
                return false;
            }
            
            if (location.trim() === '') {
                alert('Please enter your location');
                return false;
            }
            
            if (password.length < 6) {
                alert('Password must be at least 6 characters long');
                return false;
            }
            
            if (password !== confirm) {
                alert('Passwords do not match');
                return false;
            }
            
            return true;
        }
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>