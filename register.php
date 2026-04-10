<?php
$page_title = 'Register';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $zip_code = mysqli_real_escape_string($conn, $_POST['zip_code']);
    
    // Validation
    if (empty($full_name) || empty($email) || empty($password) || empty($address) || empty($city) || empty($state) || empty($zip_code)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email exists
        $check_query = "SELECT id FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'Email already registered. Please login or use a different email.';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $insert_query = "INSERT INTO users (full_name, email, phone, password, address, city, state, zip_code, user_type, reward_points) 
                            VALUES ('$full_name', '$email', '$phone', '$hashed_password', '$address', '$city', '$state', '$zip_code', 'resident', 0)";
            
            if (mysqli_query($conn, $insert_query)) {
                $user_id = mysqli_insert_id($conn);
                
                // Auto login after registration
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $full_name;
                $_SESSION['user_type'] = 'resident';
                
                // Log the registration
                $ip = $_SERVER['REMOTE_ADDR'];
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $log_query = "INSERT INTO user_logs (user_id, action, ip_address, user_agent) 
                              VALUES ($user_id, 'register', '$ip', '$user_agent')";
                mysqli_query($conn, $log_query);
                
                // Redirect to dashboard with success message
                header('Location: dashboard.php?registered=success');
                exit();
            } else {
                $error = 'Registration failed. Please try again. Error: ' . mysqli_error($conn);
            }
        }
    }
}
?>

<main>
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <h2>Create an Account</h2>
                    <p class="text-center" style="margin-bottom: 20px; color: var(--text-light);">Join the smart waste management revolution</p>
                    
                    <?php if($error): ?>
                        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <?php if($success): ?>
                        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <input type="text" name="full_name" placeholder="Full Name" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" placeholder="Email Address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <input type="tel" name="phone" placeholder="Phone Number" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <input type="password" name="password" placeholder="Password (min. 6 characters)" required>
                            </div>
                            <div class="form-group">
                                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <textarea name="address" rows="2" placeholder="Full Address" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <input type="text" name="city" placeholder="City" value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <input type="text" name="state" placeholder="State" value="<?php echo isset($_POST['state']) ? htmlspecialchars($_POST['state']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <input type="text" name="zip_code" placeholder="ZIP Code" value="<?php echo isset($_POST['zip_code']) ? htmlspecialchars($_POST['zip_code']) : ''; ?>" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-primary btn-block">Register Now</button>
                    </form>
                    
                    <p class="auth-link">Already have an account? <a href="login.php">Login here</a></p>
                    
                    <div class="benefits-section" style="margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--gray-light);">
                        <h3 style="font-size: 1rem; text-align: center; margin-bottom: 15px;">Why join SmartWaste Eco?</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="color: var(--skyblue-primary);">✓</span>
                                <span style="font-size: 0.85rem;">Track your recycling impact</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="color: var(--skyblue-primary);">✓</span>
                                <span style="font-size: 0.85rem;">Earn reward points</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="color: var(--skyblue-primary);">✓</span>
                                <span style="font-size: 0.85rem;">Schedule waste pickups</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span style="color: var(--skyblue-primary);">✓</span>
                                <span style="font-size: 0.85rem;">Get recycling tips</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>