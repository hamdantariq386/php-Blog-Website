<?php

require_once '../includes/config.php';

if ($user->is_logged_in()) {
    header('Location: index.php');
    exit;
}

$message = '';

if (isset($_POST['submit'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($user->login($username, $password)) {

        header('Location: index.php');
        exit;

    } else {

        $message = '<p class="invalid" >Invalid username or password</p>';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="asset/style.css">
</head>

<body>

<?php echo $message; ?>

<div class="login-page">

    <div class="login-card">

        <div class="login-header">
            <div class="login-icon">🔐</div>
            <h1>Welcome Back</h1>
            <p>Sign in to access your admin dashboard</p>
        </div>

        <form action="" method="POST" class="login-form">

            <div class="form-group">
                <label for="username">Username</label>

                <div class="input-wrapper">
                    <span class="input-icon">👤</span>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper">
                    <span class="input-icon">🔒</span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                </div>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>

                <a href="#" class="forgot-password">
                    Forgot password?
                </a>
            </div>

            <button type="submit" name="submit" class="login-btn">
                <span>Sign In</span>
                <span class="arrow">→</span>
            </button>

        </form>

        <div class="login-footer">
            <p>© 2026 Your Website. All rights reserved.</p>
        </div>

    </div>

</div>

</body>
</html>

