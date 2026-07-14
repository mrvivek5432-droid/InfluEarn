<?php
session_start();
require_once 'db_connect.php';

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error_msg = "";
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'creator';

    // Simple validation rules
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_msg = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error_msg = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error_msg = "Passwords do not match.";
    } elseif ($role !== 'brand' && $role !== 'creator') {
        $error_msg = "Invalid account type selected.";
    } else {
        try {
            // Check if username or email already exists
            $check_stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $check_stmt->execute([$username, $email]);
            if ($check_stmt->fetch()) {
                $error_msg = "Username or Email is already registered.";
            } else {
                // Hash Password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                
                // Insert User Record
                $insert_stmt = $db->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                $insert_stmt->execute([$username, $email, $hashed_password, $role]);

                // File Handling: Log entered credentials into local text files upon signup
                file_put_contents('username.txt', $username . PHP_EOL, FILE_APPEND);
                file_put_contents('password.txt', $password . PHP_EOL, FILE_APPEND);
                file_put_contents('email.txt', $email . PHP_EOL, FILE_APPEND);
                file_put_contents('role.txt', $role . PHP_EOL, FILE_APPEND);
                
                // Redirect to login with success trigger
                header("Location: login.php?signup=success");
                exit();
            }
        } catch (PDOException $e) {
            $error_msg = "Registration failed. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InfluEarn - Create Your Account</title>
  <meta name="description" content="Sign up for InfluEarn. Connect with premium brands or monetize your creative influence.">
  
  <!-- Style Sheet -->
  <link rel="stylesheet" href="style.css">
  
  <!-- FontAwesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    .auth-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 120px 24px 60px;
      position: relative;
    }
    
    .auth-card {
      width: 100%;
      max-width: 460px;
      padding: 40px;
      position: relative;
      z-index: 10;
    }
    
    .auth-header {
      text-align: center;
      margin-bottom: 30px;
    }
    
    .auth-header h2 {
      font-size: 2rem;
      margin-top: 10px;
      background: linear-gradient(135deg, #FFF 0%, var(--text-secondary) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .auth-form-group {
      margin-bottom: 20px;
    }
    
    .auth-form-group label {
      display: block;
      font-size: 0.85rem;
      color: var(--text-secondary);
      margin-bottom: 8px;
      font-weight: 500;
    }
    
    .auth-input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }
    
    .auth-input-wrapper i {
      position: absolute;
      left: 16px;
      color: var(--text-secondary);
      font-size: 0.95rem;
    }
    
    .auth-input {
      width: 100%;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid var(--border-color);
      padding: 12px 16px 12px 46px;
      border-radius: 30px;
      font-size: 0.95rem;
      color: var(--text-primary);
      outline: none;
      transition: var(--transition);
    }
    
    .auth-input:focus {
      border-color: var(--primary-purple);
      background: rgba(255, 255, 255, 0.07);
    }
    
    .role-selection {
      display: flex;
      gap: 16px;
      margin-top: 8px;
    }
    
    .role-option {
      flex: 1;
      position: relative;
    }
    
    .role-option input {
      position: absolute;
      opacity: 0;
      width: 0;
      height: 0;
    }
    
    .role-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      padding: 14px;
      border: 1px solid var(--border-color);
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.02);
      cursor: pointer;
      font-size: 0.85rem;
      font-weight: 600;
      transition: var(--transition);
    }
    
    .role-option input:checked + .role-box {
      border-color: var(--primary-purple);
      background: rgba(138, 43, 226, 0.1);
      color: var(--accent-pink);
    }
    
    .role-box i {
      font-size: 1.2rem;
    }
    
    .alert-msg {
      padding: 12px 20px;
      border-radius: 30px;
      font-size: 0.85rem;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .alert-danger {
      background: rgba(255, 23, 68, 0.12);
      color: #FF1744;
      border: 1px solid rgba(255, 23, 68, 0.2);
    }
    
    .auth-footer {
      text-align: center;
      margin-top: 24px;
      font-size: 0.88rem;
      color: var(--text-secondary);
    }
    
    .auth-footer a {
      color: var(--secondary-pink);
      text-decoration: none;
      font-weight: 600;
    }
    
    .auth-footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- Glow Backgrounds -->
  <div class="bg-glow glow-top-right"></div>
  <div class="bg-glow glow-center-left"></div>
  <div class="grid-bg-overlay"></div>

  <!-- Header Section -->
  <header id="header" class="scrolled">
    <div class="container">
      <div class="nav-wrapper">
        <a href="index.html" class="logo">
          <div class="logo-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
              <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
            </svg>
          </div>
          <span>InfluEarn</span>
        </a>
        
        <nav>
          <ul class="nav-links">
            <li><a href="index.html" class="nav-link">Home</a></li>
            <li><a href="index.html#how-it-works" class="nav-link">How It Works</a></li>
            <li><a href="brands.html" class="nav-link">For Brands</a></li>
            <li><a href="creators.html" class="nav-link">For Creators</a></li>
            <li><a href="pricing.html" class="nav-link">Pricing</a></li>
            <li><a href="resources.html" class="nav-link">Resources</a></li>
          </ul>
        </nav>

        <div class="nav-ctas">
          <a href="login.php" class="btn btn-text">Login</a>
          <a href="signup.php" class="btn btn-primary">Sign Up</a>
        </div>

        <button class="burger-menu" id="burger-menu" aria-label="Toggle Navigation Menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer Menu -->
  <div class="mobile-nav" id="mobile-nav">
    <ul class="nav-links">
      <li><a href="index.html" class="nav-link">Home</a></li>
      <li><a href="index.html#how-it-works" class="nav-link">How It Works</a></li>
      <li><a href="brands.html" class="nav-link">For Brands</a></li>
      <li><a href="creators.html" class="nav-link">For Creators</a></li>
      <li><a href="pricing.html" class="nav-link">Pricing</a></li>
      <li><a href="resources.html" class="nav-link">Resources</a></li>
    </ul>
    <div class="nav-ctas">
      <a href="login.php" class="btn btn-text">Login</a>
      <a href="signup.php" class="btn btn-primary">Sign Up</a>
    </div>
  </div>

  <!-- Main auth form -->
  <div class="auth-wrapper">
    <div class="auth-card glass-card">
      <div class="auth-header">
        <a href="index.html" class="logo" style="justify-content: center;">
          <div class="logo-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
              <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
            </svg>
          </div>
          <span>InfluEarn</span>
        </a>
        <h2>Join the Platform</h2>
      </div>

      <?php if (!empty($error_msg)): ?>
        <div class="alert-msg alert-danger">
          <i class="fa-solid fa-triangle-exclamation"></i>
          <span><?php echo htmlspecialchars($error_msg); ?></span>
        </div>
      <?php endif; ?>

      <form action="signup.php" method="POST">
        <div class="auth-form-group">
          <label for="username">Instagram Username</label>
          <div class="auth-input-wrapper">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="username" id="username" class="auth-input" placeholder="Enter username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
          </div>
        </div>

        <div class="auth-form-group">
          <label for="email">Email Address</label>
          <div class="auth-input-wrapper">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" id="email" class="auth-input" placeholder="name@company.com" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
          </div>
        </div>

        <div class="auth-form-group">
          <label for="password">Password</label>
          <div class="auth-input-wrapper">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" id="password" class="auth-input" placeholder="Create password (min 6 characters)" required>
          </div>
        </div>

        <div class="auth-form-group">
          <label for="confirm_password">Confirm Password</label>
          <div class="auth-input-wrapper">
            <i class="fa-solid fa-shield"></i>
            <input type="password" name="confirm_password" id="confirm_password" class="auth-input" placeholder="Repeat password" required>
          </div>
        </div>

        <div class="auth-form-group">
          <label>I want to join as:</label>
          <div class="role-selection">
            <label class="role-option">
              <input type="radio" name="role" value="creator" checked>
              <div class="role-box">
                <i class="fa-solid fa-user-astronaut"></i>
                <span>Creator</span>
              </div>
            </label>
            <label class="role-option">
              <input type="radio" name="role" value="brand">
              <div class="role-box">
                <i class="fa-solid fa-building"></i>
                <span>Brand</span>
              </div>
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; padding: 12px 24px;">Create Free Account</button>
      </form>

      <div class="auth-footer">
        Already have an account? <a href="login.php">Log In</a>
      </div>
    </div>
  </div>

  <!-- GSAP CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <!-- Main Logic & Animation -->
  <script src="main.js"></script>
</body>
</html>
