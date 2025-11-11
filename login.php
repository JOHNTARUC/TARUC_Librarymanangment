<?php
session_start();
require_once 'config/database.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $users = [
        'admin' => [
            'password' => 'admin123',
            'name' => 'System Administrator',
            'role' => 'admin'
        ],
        'librarian' => [
            'password' => 'lib123',
            'name' => 'Library Manager',
            'role' => 'librarian'
        ],
        'user' => [
            'password' => 'user123',
            'name' => 'Library User',
            'role' => 'user'
        ]
    ];

    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['user_id'] = uniqid();
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $users[$username]['role'];
        $_SESSION['name'] = $users[$username]['name'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LibraFlow</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-background">
            <div class="login-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>
        </div>
        
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fas fa-stream"></i>
                    <h2>LibraFlow</h2>
                </div>
                <p>Sign in to your account</p>
            </div>

            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Enter your username" value="<?php echo htmlspecialchars($username ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <div class="password-input">
                        <input type="password" id="password" name="password" required 
                               placeholder="Enter your password">
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="remember">
                        <span class="checkmark"></span>
                        Remember me
                    </label>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="demo-section">
                <h4>Demo Accounts</h4>
                <div class="demo-accounts">
                    <div class="demo-account" onclick="fillCredentials('admin', 'admin123')">
                        <div class="demo-role">
                            <i class="fas fa-crown"></i>
                            <span>Administrator</span>
                        </div>
                        <div class="demo-credentials">
                            admin / admin123
                        </div>
                    </div>
                    <div class="demo-account" onclick="fillCredentials('librarian', 'lib123')">
                        <div class="demo-role">
                            <i class="fas fa-book"></i>
                            <span>Librarian</span>
                        </div>
                        <div class="demo-credentials">
                            librarian / lib123
                        </div>
                    </div>
                    <div class="demo-account" onclick="fillCredentials('user', 'user123')">
                        <div class="demo-role">
                            <i class="fas fa-user"></i>
                            <span>User</span>
                        </div>
                        <div class="demo-credentials">
                            user / user123
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.querySelector('.password-toggle i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.className = 'fas fa-eye-slash';
        } else {
            passwordInput.type = 'password';
            toggleIcon.className = 'fas fa-eye';
        }
    }

    function fillCredentials(username, password) {
        document.getElementById('username').value = username;
        document.getElementById('password').value = password;
        
        // Add visual feedback
        const demoAccount = event.currentTarget;
        demoAccount.style.transform = 'scale(0.95)';
        setTimeout(() => {
            demoAccount.style.transform = 'scale(1)';
        }, 150);
    }

    // Add focus effects
    document.querySelectorAll('input').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
    </script>
</body>
</html>