<?php
// register.php - Complete file with admin registration code
require_once 'config/database.php';
require_once 'includes/functions.php';

// If already logged in, redirect to appropriate dashboard
if (isLoggedIn()) {
    if (hasRole('farmer')) header('Location: farmer/dashboard.php');
    elseif (hasRole('buyer')) header('Location: buyer/dashboard.php');
    elseif (hasRole('admin')) header('Location: admin/dashboard.php');
    exit();
}

// Secret code for admin registration - CHANGE THIS TO SOMETHING SECURE!
$secret_admin_code = 'AGRO123'; // Change this to a strong secret code

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = sanitize($_POST['fullname']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = sanitize($_POST['role']);
    $location = sanitize($_POST['location']);
    $admin_code = $_POST['admin_code'] ?? ''; // New field for admin code
    
    // Validation
    if (empty($fullname) || empty($phone) || empty($password) || empty($location)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif (!in_array($role, ['farmer', 'buyer', 'admin'])) {
        $error = 'Invalid role selected.';
    } 
    // Check if trying to register as admin with correct code
    elseif ($role === 'admin' && $admin_code !== $secret_admin_code) {
        $error = 'Invalid admin registration code. Access denied.';
    } 
    else {
        // Check if phone already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        if ($stmt->fetch()) {
            $error = 'Phone number already registered. Please login.';
        } else {
            // Check if email already exists (if provided)
            if (!empty($email)) {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Email already registered. Please use a different email.';
                }
            }
            
            if (empty($error)) {
                // Hash password and insert user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (fullname, phone, email, password, role, location) VALUES (?, ?, ?, ?, ?, ?)");
                
                if ($stmt->execute([$fullname, $phone, $email, $hashed_password, $role, $location])) {
                    // Set success message based on role
                    if ($role === 'admin') {
                        setMessage('Admin registration successful! Please login.', 'success');
                    } else {
                        setMessage('Registration successful! Please login.', 'success');
                    }
                    header('Location: login.php');
                    exit();
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-user-plus"></i> Register for Agro Connect</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" onsubmit="return validateRegistration()">
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="fullname" name="fullname" required value="<?php echo isset($_POST['fullname']) ? sanitize($_POST['fullname']) : ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required placeholder="024XXXXXXX" value="<?php echo isset($_POST['phone']) ? sanitize($_POST['phone']) : ''; ?>">
                        <small class="text-muted">Format: 0241234567 (Ghana number)</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email (Optional)</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="location" class="form-label">Location *</label>
                        <input type="text" class="form-control" id="location" name="location" required placeholder="e.g., Kumasi, Accra, Tamale" value="<?php echo isset($_POST['location']) ? sanitize($_POST['location']) : ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">I want to register as *</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="farmer" <?php echo (isset($_POST['role']) && $_POST['role'] == 'farmer') ? 'selected' : ''; ?>>Farmer - I want to sell my produce</option>
                            <option value="buyer" <?php echo (isset($_POST['role']) && $_POST['role'] == 'buyer') ? 'selected' : ''; ?>>Buyer - I want to buy produce</option>
                            <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : ''; ?>>Admin - Platform Administrator</option>
                        </select>
                    </div>
                    
                    <!-- Admin Code Field (hidden by default, shown when admin is selected) -->
                    <div class="mb-3" id="adminCodeField" style="display: none;">
                        <label for="admin_code" class="form-label">Admin Registration Code *</label>
                        <input type="password" class="form-control" id="admin_code" name="admin_code" placeholder="Enter admin registration code">
                        <small class="text-muted">This is required for admin registration. Contact system administrator for the code.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password * (min 6 characters)</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password *</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> <strong>Note:</strong> By registering, you agree to our terms and conditions. Farmers get direct access to buyers, and buyers get fresh produce at competitive prices.
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-user-plus"></i> Register
                    </button>
                </form>
                
                <hr>
                <p class="text-center mb-0">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// Show/hide admin code field based on role selection
document.getElementById('role').addEventListener('change', function() {
    const adminCodeField = document.getElementById('adminCodeField');
    if (this.value === 'admin') {
        adminCodeField.style.display = 'block';
        document.getElementById('admin_code').setAttribute('required', 'required');
    } else {
        adminCodeField.style.display = 'none';
        document.getElementById('admin_code').removeAttribute('required');
    }
});

// Form validation function
function validateRegistration() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const phone = document.getElementById('phone').value;
    const role = document.getElementById('role').value;
    const adminCode = document.getElementById('admin_code').value;
    const secretCode = '<?php echo $secret_admin_code; ?>';
    
    // Password validation
    if (password.length < 6) {
        alert('Password must be at least 6 characters long.');
        return false;
    }
    
    if (password !== confirmPassword) {
        alert('Passwords do not match.');
        return false;
    }
    
    // Phone validation (Ghana format)
    const phoneRegex = /^(0[2-9]\d{8})$/;
    if (!phoneRegex.test(phone)) {
        alert('Please enter a valid Ghana phone number (e.g., 0241234567)');
        return false;
    }
    
    // Admin code validation
    if (role === 'admin') {
        if (!adminCode) {
            alert('Please enter the admin registration code.');
            return false;
        }
        if (adminCode !== secretCode) {
            alert('Invalid admin registration code. Access denied.');
            return false;
        }
    }
    
    return true;
}

// Trigger the change event on page load in case admin was pre-selected
if (document.getElementById('role').value === 'admin') {
    document.getElementById('adminCodeField').style.display = 'block';
    document.getElementById('admin_code').setAttribute('required', 'required');
}
</script>

<?php include 'includes/footer.php'; ?>