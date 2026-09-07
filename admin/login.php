<?php

// ==========================================
// CONFIG
// ==========================================

require_once '../includes/config.php';


// ==========================================
// IF ALREADY LOGGED IN
// ==========================================

if ($user->is_logged_in()) {

    header('Location: index.php');
    exit;
}


// ==========================================
// VARIABLES
// ==========================================

$message = '';

$username = '';


// ==========================================
// LOGIN
// ==========================================

if (isset($_POST['submit'])) {


    // ======================================
    // GET VALUES
    // ======================================

    $username = trim(
        $_POST['username'] ?? ''
    );

    $password =
        $_POST['password'] ?? '';


    // ======================================
    // VALIDATION
    // ======================================

    if ($username == '') {

        $message =
            'Please enter your username.';

    } elseif ($password == '') {

        $message =
            'Please enter your password.';

    } else {


        // ==================================
        // LOGIN
        // ==================================

        $loginResult =
            $user->login(
                $username,
                $password
            );


        // ==================================
        // 2FA REQUIRED
        // ==================================

        if ($loginResult === '2fa_required') {

            header(
                'Location: verify-2fa.php'
            );

            exit;
        }


        // ==================================
        // NORMAL LOGIN
        // ==================================

        elseif ($loginResult === true) {

            header(
                'Location: index.php'
            );

            exit;
        }


        // ==================================
        // INVALID LOGIN
        // ==================================

        else {

            $message =
                'Invalid username or password.';
        }
    }
}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Login</title>

    <link
        rel="stylesheet"
        href="asset/style.css"
    >

</head>


<body>


<?php if ($message != '') { ?>

    <p class="invalid">

        <?php

        echo htmlspecialchars(
            $message,
            ENT_QUOTES,
            'UTF-8'
        );

        ?>

    </p>

<?php } ?>


<?php if (
    isset($_GET['signup']) &&
    $_GET['signup'] == 'success'
) { ?>

    <p class="success">

        Account created successfully.
        You can now login.

    </p>

<?php } ?>


<div class="login-page">


    <div class="login-card">


        <!-- ==================================
             HEADER
        =================================== -->

        <div class="login-header">

            <div class="login-icon">
                🔐
            </div>

            <h1>
                Welcome Back
            </h1>

            <p>
                Sign in to access your admin dashboard
            </p>

        </div>


        <!-- ==================================
             LOGIN FORM
        =================================== -->

        <form
            action=""
            method="POST"
            class="login-form"
        >


            <!-- USERNAME -->

            <div class="form-group">

                <label for="username">
                    Username
                </label>


                <div class="input-wrapper">

                    <span class="input-icon">
                        👤
                    </span>


                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?php

                            echo htmlspecialchars(
                                $username,
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        ?>"
                        placeholder="Enter your username"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>


            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">
                    Password
                </label>


                <div class="input-wrapper">

                    <span class="input-icon">
                        🔒
                    </span>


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


            <!-- OPTIONS -->

            <div class="form-options">

                <label class="remember-me">

                    <input
                        type="checkbox"
                        name="remember"
                    >

                    <span>
                        Remember me
                    </span>

                </label>


                <a
                    href="forgot-password.php"
                    class="forgot-password"
                >
                    Forgot Password?
                </a>

            </div>


            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                name="submit"
                class="login-btn"
            >

                <span>
                    Sign In
                </span>

                <span class="arrow">
                    →
                </span>

            </button>


        </form>


        <!-- FOOTER -->

        <div class="login-footer">

            <p>
                © 2026 Your Website. All rights reserved.
            </p>

            <a
                href="signup.php"
                class="forgot-password"
            >
                Create Account
            </a>

        </div>


    </div>

</div>


</body>

</html>