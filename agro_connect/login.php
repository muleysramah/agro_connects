<?php
// login.php
require_once 'config/database.php';
require_once 'includes/functions.php';

// If already logged in, ask if they want to logout first
if (isLoggedIn()) {
    // Show message that they need to logout first
    setMessage('You are already logged in as ' . $_SESSION['user_name'] . '. Please logout first to switch accounts.', 'warning');
    header('Location: logout.php');
    exit();
}

$error = '';
$success = '';

// Check if user just logged out
if (isset($_GET['logout']) && $_GET['logout'] == 'success') {
    $success = 'You have been successfully logged out. You can now login with a different account.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    
    if (empty($phone) || empty($password)) {
        $error = 'Please enter both phone number and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Clear any existing session first
            session_destroy();
            session_start();
            
            // Set new session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_phone'] = $user['phone'];
            
            setMessage('Welcome back, ' . $user['fullname'] . '!', 'success');
            
            // Redirect based on role
            if ($user['role'] == 'farmer') {
                header('Location: farmer/dashboard.php');
            } elseif ($user['role'] == 'buyer') {
                header('Location: buyer/dashboard.php');
            } elseif ($user['role'] == 'admin') {
                header('Location: admin/dashboard.php');
            } else {
                header('Location: index.php');
            }
            exit();
        } else {
            $error = 'Invalid phone number or password. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-5 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-sign-in-alt"></i> Login to Agro Connect</h4>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required placeholder="024XXXXXXX">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <hr>
                <p class="text-center mb-0">
                    Don't have an account? <a href="register.php">Register here</a>
                </p>
                
                <!-- Demo Credentials -->
                <div class="mt-3">
                    <div class="alert alert-info small">
                        <strong>Demo Accounts:</strong><br>
                        <strong>Admin:</strong> 0240000000 / password123<br>
                        <strong>Farmer:</strong> 0241000001 / password123<br>
                        <strong>Buyer:</strong> 0242000001 / password123
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>