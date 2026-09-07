
<?php

// ==========================================
// START SESSION
// ==========================================

// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }


// ==========================================
// LOAD CONFIG
// ==========================================

require_once('../includes/config.php');


// ==========================================
// LOAD GOOGLE2FA
// ==========================================

require_once('../vendor/autoload.php');

use PragmaRX\Google2FA\Google2FA;


// ==========================================
// CHECK LOGIN
// ==========================================

if (!$user->is_logged_in()) {
    header('Location: login.php');
    exit;
}


// ==========================================
// CURRENT USER
// ==========================================

$userId = $user->get_user_id();

$currentUser = $user->get_current_user();

if (!$currentUser) {
    header('Location: index.php');
    exit;
}


// ==========================================
// GOOGLE 2FA INSTANCE
// ==========================================

$google2fa = new Google2FA();


// ==========================================
// MESSAGES
// ==========================================

$successMessage = '';
$errorMessage   = '';


// ==========================================
// HANDLE DISABLE 2FA
// ==========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['disable_2fa'])
) {

    $code = trim($_POST['verification_code'] ?? '');

    if (!preg_match('/^[0-9]{6}$/', $code)) {

        $errorMessage =
            'Please enter a valid 6-digit verification code.';

    } else {

        $secret = $currentUser['two_factor_secret'] ?? '';

        if (
            empty($secret) ||
            !$google2fa->verifyKey($secret, $code)
        ) {

            $errorMessage =
                'Invalid verification code.';

        } else {

            if ($user->disable_two_factor($userId)) {

                $successMessage =
                    'Two-factor authentication has been disabled.';

                $currentUser =
                    $user->get_current_user();

            } else {

                $errorMessage =
                    'Unable to disable two-factor authentication.';
            }
        }
    }
}


// ==========================================
// SETUP NEW 2FA
// ==========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['enable_2fa'])
) {

    $code = trim($_POST['verification_code'] ?? '');

    // Get temporary setup secret
    $secret = $_SESSION['2fa_setup_secret'] ?? '';

    if (empty($secret)) {

        $errorMessage =
            'Your 2FA setup session has expired. Please try again.';

    } elseif (!preg_match('/^[0-9]{6}$/', $code)) {

        $errorMessage =
            'Please enter the 6-digit code from your authenticator app.';

    } elseif (!$google2fa->verifyKey($secret, $code)) {

        $errorMessage =
            'Invalid verification code. Please try again.';

    } else {

        // Save secret to database
        if (
            $user->update_two_factor_secret(
                $userId,
                $secret
            )
        ) {

            // Enable 2FA
            if ($user->enable_two_factor($userId)) {

                unset($_SESSION['2fa_setup_secret']);

                $successMessage =
                    'Two-factor authentication has been enabled successfully.';

                $currentUser =
                    $user->get_current_user();

            } else {

                $errorMessage =
                    'Could not enable two-factor authentication.';
            }

        } else {

            $errorMessage =
                'Could not save your 2FA settings.';
        }
    }
}


// ==========================================
// DETERMINE CURRENT 2FA STATUS
// ==========================================

$twoFactorEnabled =
    !empty($currentUser['two_factor_enabled']);


// ==========================================
// GENERATE SETUP SECRET
// ==========================================

$setupSecret = '';

if (!$twoFactorEnabled) {

    if (
        !isset($_SESSION['2fa_setup_secret'])
    ) {

        $_SESSION['2fa_setup_secret'] =
            $google2fa->generateSecretKey();
    }

    $setupSecret =
        $_SESSION['2fa_setup_secret'];
}


// ==========================================
// GENERATE QR CODE URL
// ==========================================

$qrCodeUrl = '';

if (
    !$twoFactorEnabled &&
    !empty($setupSecret)
) {

    $appName = 'My Blog';

    $username = $currentUser['username'];

    $qrCodeUrl =
        $google2fa->getQRCodeUrl(
            $appName,
            $username,
            $setupSecret
        );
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


        <!-- ==========================================
             HEADER
        =========================================== -->

        <div class="two-factor-header">

            <div class="two-factor-icon">
                📱
            </div>

            <h1>
                Two-Factor Authentication
            </h1>

            <p>
                Add an extra layer of security to your account.
            </p>

        </div>


        <!-- ==========================================
             SUCCESS MESSAGE
        =========================================== -->

        <?php if (!empty($successMessage)): ?>

            <div class="two-factor-success">

                <?php echo htmlspecialchars(
                    $successMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </div>

        <?php endif; ?>


        <!-- ==========================================
             ERROR MESSAGE
        =========================================== -->

        <?php if (!empty($errorMessage)): ?>

            <div class="two-factor-error">

                <?php echo htmlspecialchars(
                    $errorMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </div>

        <?php endif; ?>


        <?php if ($twoFactorEnabled): ?>


            <!-- ==========================================
                 2FA ENABLED
            =========================================== -->

            <div class="two-factor-card">

                <div class="two-factor-status enabled">

                    <span class="status-icon">
                        ✓
                    </span>

                    <div>

                        <strong>
                            Two-Factor Authentication is enabled
                        </strong>

                        <p>
                            Your account is protected with
                            an authenticator app.
                        </p>

                    </div>

                </div>


                <div class="two-factor-divider"></div>


                <h2>
                    Disable Two-Factor Authentication
                </h2>

                <p class="two-factor-description">

                    Disabling 2FA will remove the additional
                    verification step from your login.

                </p>


                <form
                    method="POST"
                    class="two-factor-form"
                >

                    <input
                        type="hidden"
                        name="disable_2fa"
                        value="1"
                    >


                    <label for="disable_code">
                        Enter your current authenticator code
                    </label>

                    <input
                        type="text"
                        id="disable_code"
                        name="verification_code"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        placeholder="000000"
                        required
                    >


                    <button
                        type="submit"
                        class="two-factor-danger-button"
                    >
                        Disable 2FA
                    </button>

                </form>

            </div>


        <?php else: ?>


            <!-- ==========================================
                 SETUP 2FA
            =========================================== -->

            <div class="two-factor-card">

                <h2>
                    Set Up Authenticator App
                </h2>

                <p class="two-factor-description">

                    Use an authenticator application such as
                    Google Authenticator, Microsoft Authenticator,
                    or another compatible TOTP app.

                </p>


                <!-- STEP 1 -->

                <div class="two-factor-step">

                    <div class="step-number">
                        1
                    </div>

                    <div>

                        <h3>
                            Install an authenticator app
                        </h3>

                        <p>
                            Install a TOTP authenticator app
                            on your phone.
                        </p>

                    </div>

                </div>


                <!-- STEP 2 -->

                <div class="two-factor-step">

                    <div class="step-number">
                        2
                    </div>

                    <div>

                        <h3>
                            Scan this QR code
                        </h3>

                        <p>
                            Open your authenticator app and
                            scan the QR code below.
                        </p>

                    </div>

                </div>


                <!-- QR CODE -->

                <div class="two-factor-qr">

                    <img
                        src="https://quickchart.io/qr?text=<?php echo urlencode($qrCodeUrl); ?>&size=220"
                        alt="2FA QR Code"
                    >

                </div>


                <!-- MANUAL SECRET -->

                <div class="two-factor-manual">

                    <strong>
                        Can't scan the QR code?
                    </strong>

                    <p>
                        Enter this setup key manually:
                    </p>

                    <code>
                        <?php echo htmlspecialchars(
                            $setupSecret,
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </code>

                </div>


                <!-- STEP 3 -->

                <div class="two-factor-step">

                    <div class="step-number">
                        3
                    </div>

                    <div>

                        <h3>
                            Enter the verification code
                        </h3>

                        <p>
                            Enter the 6-digit code displayed
                            by your authenticator app.
                        </p>

                    </div>

                </div>


                <!-- VERIFICATION FORM -->

                <form
                    method="POST"
                    class="two-factor-form"
                >

                    <input
                        type="hidden"
                        name="enable_2fa"
                        value="1"
                    >


                    <label for="verification_code">
                        Authentication Code
                    </label>


                    <input
                        type="text"
                        id="verification_code"
                        name="verification_code"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        placeholder="000000"
                        required
                    >


                    <button
                        type="submit"
                        class="two-factor-button"
                    >
                        Verify & Enable 2FA
                    </button>

                </form>

            </div>


        <?php endif; ?>


        <!-- ==========================================
             BACK
        =========================================== -->

        <div class="two-factor-back">

            <a href="security.php">
                ← Back to Security
            </a>

        </div>


    </div>

</div>

</body>

</html>

