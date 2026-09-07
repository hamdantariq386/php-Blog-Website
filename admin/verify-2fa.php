<?php

// ==========================================
// START SESSION
// ==========================================

// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }


// ==========================================
// CONFIG
// ==========================================

require_once '../includes/config.php';


// ==========================================
// GOOGLE 2FA
// ==========================================

require_once dirname(__DIR__) . '/vendor/autoload.php';

use PragmaRX\Google2FA\Google2FA;


// ==========================================
// ALREADY FULLY LOGGED IN
// ==========================================

if ($user->is_logged_in()) {

    header('Location: index.php');
    exit;
}


// ==========================================
// CHECK 2FA PENDING
// ==========================================

if (!$user->is_2fa_pending()) {

    header('Location: login.php');
    exit;
}


// ==========================================
// VARIABLES
// ==========================================

$message = '';


// ==========================================
// GET PENDING USER ID
// ==========================================

$userId =
    $user->get_2fa_pending_user_id();


if (!$userId) {

    header('Location: login.php');
    exit;
}


// ==========================================
// VERIFY SUBMITTED CODE
// ==========================================

if (isset($_POST['verify_2fa'])) {


    // Get code

    $code = trim(
        $_POST['code'] ?? ''
    );


    // ======================================
    // VALIDATE CODE
    // ======================================

    if (!preg_match('/^[0-9]{6}$/', $code)) {

        $message =
            'Please enter the 6-digit verification code.';

    } else {


        // ==================================
        // GET USER 2FA SECRET
        // ==================================

        $twoFactor =
            $user->get_two_factor_secret(
                $userId
            );


        if (
            !$twoFactor ||
            empty($twoFactor['two_factor_secret']) ||
            (int) $twoFactor['two_factor_enabled'] !== 1
        ) {

            /*
             * Something is wrong with the
             * user's 2FA configuration.
             */

            unset($_SESSION['2fa_pending']);
            unset($_SESSION['2fa_user_id']);
            unset($_SESSION['2fa_username']);
            unset($_SESSION['2fa_email']);


            $message =
                'Two-factor authentication is not configured correctly. Please login again.';

        } else {


            // ==================================
            // GOOGLE AUTHENTICATOR
            // ==================================

            $google2fa =
                new Google2FA();


            $valid =
                $google2fa->verifyKey(
                    $twoFactor['two_factor_secret'],
                    $code
                );


            // ==================================
            // CODE CORRECT
            // ==================================

            if ($valid) {


                /*
                 * 2FA is the second authentication
                 * factor.
                 *
                 * Only now do we create the
                 * authenticated session.
                 */

                if (
                    $user->complete_login_by_id(
                        $userId
                    )
                ) {

                    header(
                        'Location: index.php'
                    );

                    exit;

                } else {

                    $message =
                        'Unable to complete login. Please try again.';
                }


            } else {

                $message =
                    'Invalid verification code. Please try again.';
            }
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

    <title>Two-Factor Authentication</title>

    <link
        rel="stylesheet"
        href="asset/style.css"
    >

</head>


<body>


<div class="two-factor-page">


    <div class="two-factor-container">


        <!-- ==================================
             ICON
        =================================== -->

        <div class="two-factor-icon">

            🔐

        </div>


        <!-- ==================================
             HEADER
        =================================== -->

        <div class="two-factor-header">

            <h1>
                Two-Factor Authentication
            </h1>

            <p>
                Enter the 6-digit verification code
                from your authenticator app.
            </p>

        </div>


        <!-- ==================================
             ERROR MESSAGE
        =================================== -->

        <?php if ($message != '') { ?>

            <div class="two-factor-error">

                <?php

                echo htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    'UTF-8'
                );

                ?>

            </div>

        <?php } ?>


        <!-- ==================================
             FORM
        =================================== -->

        <form
            action=""
            method="POST"
            class="two-factor-form"
        >


            <div class="form-group">

                <label for="code">

                    Verification Code

                </label>


                <input
                    type="text"
                    id="code"
                    name="code"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    autocomplete="one-time-code"
                    placeholder="000000"
                    required
                    autofocus
                >

            </div>


            <button
                type="submit"
                name="verify_2fa"
                class="two-factor-btn"
            >

                Verify Code

            </button>


        </form>


        <!-- ==================================
             BACK TO LOGIN
        =================================== -->

        <div class="two-factor-footer">

            <a href="logout.php">

                ← Cancel and return to login

            </a>

        </div>


    </div>

</div>


</body>

</html>