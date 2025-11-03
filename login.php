<?php
require_once 'config/database.php';

$pageTitle = "Sign In - TechVerse";
$error = '';

if (isLoggedIn()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password";
    } else {
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['success_message'] = "Welcome back, " . htmlspecialchars($user['username']) . "!";
            redirect('index.php');
        } else {
            $error = "Invalid username or password";
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h2>Welcome Back</h2>
        <p>Sign in to continue your blogging journey</p>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['registered'])): ?>
            <div class="message success">Registration successful! Please sign in to continue.</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['logout'])): ?>
            <div class="message success">You have been signed out successfully.</div>
        <?php endif; ?>
        
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                       placeholder="Enter your username"
                       required 
                       autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       placeholder="Enter your password"
                       required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-full">Sign In</button>
        </form>
        
        <div class="divider">
            <span>Don't have an account?</span>
        </div>
        
        <a href="register.php" class="btn btn-secondary btn-full">Create Account</a>
        
        <div class="info-box" style="margin-top: 24px; text-align: center; font-size: 14px;">
          <p style="text-align:center; margin-top:20px;">
          <strong>Demo Mode:</strong> Contact the administrator for login access.
          </p>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>