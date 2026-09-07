<?php

// ==========================================
// CONFIG
// ==========================================

require_once '../includes/config.php';


// ==========================================
// ALREADY LOGGED IN
// ==========================================

if ($user->is_logged_in()) {

    header('Location: index.php');
    exit;
}


// ==========================================
// VARIABLES
// ==========================================

$username = '';

$email = '';

$error = array();


// ==========================================
// SIGNUP
// ==========================================

if (isset($_POST['signup'])) {


    // ======================================
    // GET VALUES
    // ======================================

    $username = trim(
        $_POST['username'] ?? ''
    );

    $email = trim(
        $_POST['email'] ?? ''
    );

    $password =
        $_POST['password'] ?? '';

    $passwordConfirm =
        $_POST['passwordConfirm'] ?? '';


    // ======================================
    // VALIDATION
    // ======================================

    if ($username == '') {

        $error[] =
            'Please enter a username.';

    } elseif (strlen($username) < 3) {

        $error[] =
            'Username must contain at least 3 characters.';
    }


    if ($email == '') {

        $error[] =
            'Please enter an email address.';

    } elseif (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $error[] =
            'Please enter a valid email address.';
    }


    if ($password == '') {

        $error[] =
            'Please enter a password.';

    } elseif (strlen($password) < 6) {

        $error[] =
            'Password must contain at least 6 characters.';
    }


    if ($password != $passwordConfirm) {

        $error[] =
            'Passwords do not match.';
    }


    // ======================================
    // CHECK EXISTING USER
    // ======================================

    if (empty($error)) {

        try {

            $stmt = $db->prepare(
                'SELECT
                    userId
                 FROM blog_users
                 WHERE
                    username = :username
                    OR email = :email
                 LIMIT 1'
            );


            $stmt->execute(
                array(
                    ':username' => $username,
                    ':email' => $email
                )
            );


            $existingUser =
                $stmt->fetch(
                    PDO::FETCH_ASSOC
                );


            if ($existingUser) {

                $error[] =
                    'Username or email already exists.';
            }


        } catch (PDOException $e) {

            $error[] =
                'Unable to check account.';
        }
    }


    // ======================================
    // CREATE ACCOUNT
    // ======================================

    if (empty($error)) {

        try {


            // ==================================
            // HASH PASSWORD
            // ==================================

            $passwordHash =
                $user->create_hash(
                    $password
                );


            // ==================================
            // INSERT USER
            // ==================================

            $stmt = $db->prepare(
                'INSERT INTO blog_users
                (
                    username,
                    password,
                    email
                )
                VALUES
                (
                    :username,
                    :password,
                    :email
                )'
            );


            $stmt->execute(
                array(
                    ':username' => $username,
                    ':password' => $passwordHash,
                    ':email' => $email
                )
            );


            // ==================================
            // SUCCESS
            // ==================================

            header(
                'Location: login.php?signup=success'
            );

            exit;


        } catch (PDOException $e) {

            $error[] =
                'Unable to create account.';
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

    <title>Create Account</title>

    <link
        rel="stylesheet"
        href="asset/style.css"
    >

</head>


<body>


<div class="login-page">


    <div class="login-card signup-card">


        <!-- ==================================
             HEADER
        =================================== -->

        <div class="login-header">

            <div class="login-icon">
                👤
            </div>

            <h1>
                Create Account
            </h1>

            <p>
                Create your admin account
            </p>

        </div>


        <!-- ==================================
             ERRORS
        =================================== -->

        <?php

        if (!empty($error)) {

            foreach ($error as $errorMessage) {

                echo '<div class="signup-error">'
                    .
                    htmlspecialchars(
                        $errorMessage,
                        ENT_QUOTES,
                        'UTF-8'
                    )
                    .
                    '</div>';
            }
        }

        ?>


        <!-- ==================================
             SIGNUP FORM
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
                        placeholder="Enter username"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>


            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">
                    Email Address
                </label>


                <div class="input-wrapper">

                    <span class="input-icon">
                        ✉️
                    </span>


                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php

                            echo htmlspecialchars(
                                $email,
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        ?>"
                        placeholder="Enter email"
                        autocomplete="email"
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
                        placeholder="Create password"
                        autocomplete="new-password"
                        required
                    >

                </div>

            </div>


            <!-- CONFIRM PASSWORD -->

            <div class="form-group">

                <label for="passwordConfirm">
                    Confirm Password
                </label>


                <div class="input-wrapper">

                    <span class="input-icon">
                        🔒
                    </span>


                    <input
                        type="password"
                        id="passwordConfirm"
                        name="passwordConfirm"
                        placeholder="Confirm password"
                        autocomplete="new-password"
                        required
                    >

                </div>

            </div>


            <!-- BUTTON -->

            <button
                type="submit"
                name="signup"
                class="login-btn"
            >

                <span>
                    Create Account
                </span>

                <span class="arrow">
                    →
                </span>

            </button>


        </form>


        <!-- FOOTER -->

        <div class="login-footer">

            <p>

                Already have an account?

                <a href="login.php">
                    Sign In
                </a>

            </p>

        </div>


    </div>

</div>


</body>

</html>