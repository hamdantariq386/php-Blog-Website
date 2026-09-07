<?php

require_once('../includes/config.php');

if (!$user->is_logged_in()) {
    header('Location: login.php');
    exit;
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

    <title>Security - Admin</title>

    <link
        rel="stylesheet"
        href="asset/style.css"
    >

</head>

<body>

<div class="security-page">

    <div class="security-container">


        <!-- ==========================================
             BACK TO DASHBOARD
        =========================================== -->

        <div class="security-back">

            <a
                href="index.php"
                class="security-back-btn"
            >
                ← Back to Dashboard
            </a>

        </div>


        <!-- ==========================================
             SECURITY HEADER
        =========================================== -->

        <div class="security-header">

            <h1>
                🔐 Security
            </h1>

            <p>
                Manage your account security and password.
            </p>

        </div>


        <!-- ==========================================
             CHANGE PASSWORD
        =========================================== -->

        <div class="security-card">

            <div class="security-card-icon">
                🔑
            </div>

            <div class="security-card-content">

                <h2>
                    Change Password
                </h2>

                <p>
                    Update your password to keep your
                    account secure.
                </p>

                <a
                    href="change-password.php"
                    class="security-btn"
                >
                    Change Password
                </a>

            </div>

        </div>


        <!-- ==========================================
             TWO FACTOR AUTHENTICATION
        =========================================== -->

        <div class="security-card">

            <div class="security-card-icon">
                📱
            </div>

            <div class="security-card-content">

                <h2>
                    Two-Factor Authentication
                </h2>

                <p>
                    Add an extra layer of security by
                    requiring a verification code from
                    your authenticator app when you log in.
                </p>

                <a
                    href="two-factor.php"
                    class="security-btn"
                >
                    Set Up 2FA
                </a>

            </div>

        </div>


        <!-- ==========================================
             LOGIN SECURITY
        =========================================== -->

        <div class="security-card">

            <div class="security-card-icon">
                🛡️
            </div>

            <div class="security-card-content">

                <h2>
                    Login Security
                </h2>

                <p>
                    Review your account's login activity
                    and security notifications.
                </p>

                <a
                    href="login-security.php"
                    class="security-btn"
                >
                    View Login Security
                </a>

            </div>

        </div>


    </div>

</div>

</body>

</html>