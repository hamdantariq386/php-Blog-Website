```php
<?php

// ==========================================
// CONFIG
// ==========================================

require_once '../includes/config.php';


// ==========================================
// VARIABLES
// ==========================================

$token = '';

$password = '';

$passwordConfirm = '';

$error = array();

$success = false;

$userId = false;


// ==========================================
// GET TOKEN
// ==========================================

$token =
    trim(
        $_GET['token']
        ??
        $_POST['token']
        ??
        ''
    );


// ==========================================
// VALIDATE TOKEN FORMAT
// ==========================================

if (
    $token == ''
    ||
    !preg_match(
        '/^[a-f0-9]{64}$/i',
        $token
    )
) {

    $error[] =
        'This password reset link is invalid or has expired.';

} else {

    try {

        // ==================================
        // HASH TOKEN
        // ==================================

        $tokenHash =
            hash(
                'sha256',
                $token
            );


        // ==================================
        // FIND TOKEN
        // ==================================

        $stmt = $db->prepare(
            'SELECT
                id,
                userId,
                expires_at,
                used_at
             FROM password_resets
             WHERE token_hash = :token_hash
             LIMIT 1'
        );


        $stmt->execute(
            array(
                ':token_hash' =>
                    $tokenHash
            )
        );


        $reset =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );


        // ==================================
        // TOKEN NOT FOUND
        // ==================================

        if (!$reset) {

            $error[] =
                'This password reset link is invalid or has expired.';

        }

        // ==================================
        // TOKEN ALREADY USED
        // ==================================

        elseif (
            $reset['used_at'] !== null
        ) {

            $error[] =
                'This password reset link has already been used.';

        }

        // ==================================
        // TOKEN EXPIRED
        // ==================================

        elseif (
            strtotime(
                $reset['expires_at']
            ) < time()
        ) {

            $error[] =
                'This password reset link has expired. Please request a new one.';

        } else {

            // ==================================
            // VALID USER
            // ==================================

            $userId =
                (int) $reset['userId'];
        }


    } catch (PDOException $e) {

        error_log(
            'RESET TOKEN ERROR: '
            .
            $e->getMessage()
        );


        $error[] =
            'Unable to verify the reset link.';
    }
}


// ==========================================
// RESET PASSWORD
// ==========================================

if (
    isset($_POST['reset_password'])
    &&
    empty($error)
    &&
    $userId
) {

    $password =
        $_POST['password']
        ??
        '';

    $passwordConfirm =
        $_POST['passwordConfirm']
        ??
        '';


    // ======================================
    // VALIDATION
    // ======================================

    if ($password == '') {

        $error[] =
            'Please enter a new password.';

    } elseif (
        strlen($password) < 6
    ) {

        $error[] =
            'Password must contain at least 6 characters.';
    }


    if (
        $passwordConfirm == ''
    ) {

        $error[] =
            'Please confirm your new password.';

    } elseif (
        $password !== $passwordConfirm
    ) {

        $error[] =
            'Passwords do not match.';
    }


    // ======================================
    // UPDATE PASSWORD
    // ======================================

    if (empty($error)) {

        try {

            // ==================================
            // CREATE HASH
            // ==================================

            $passwordHash =
                $user->create_hash(
                    $password
                );


            // ==================================
            // UPDATE USER PASSWORD
            // ==================================

            $stmt = $db->prepare(
                'UPDATE blog_users
                 SET password = :password
                 WHERE userId = :userId
                 LIMIT 1'
            );


            $stmt->execute(
                array(
                    ':password' =>
                        $passwordHash,

                    ':userId' =>
                        $userId
                )
            );


            // ==================================
            // MARK TOKEN AS USED
            // ==================================

            $stmt = $db->prepare(
                'UPDATE password_resets
                 SET used_at = NOW()
                 WHERE id = :id
                 LIMIT 1'
            );


            $stmt->execute(
                array(
                    ':id' =>
                        $reset['id']
                )
            );


            // ==================================
            // REMOVE OTHER RESET TOKENS
            // ==================================

            $stmt = $db->prepare(
                'DELETE FROM password_resets
                 WHERE userId = :userId
                 AND id <> :id'
            );


            $stmt->execute(
                array(
                    ':userId' =>
                        $userId,

                    ':id' =>
                        $reset['id']
                )
            );


            // ==================================
            // SUCCESS
            // ==================================

            $success = true;


        } catch (PDOException $e) {

            error_log(
                'PASSWORD RESET UPDATE ERROR: '
                .
                $e->getMessage()
            );


            $error[] =
                'Unable to reset your password. Please try again.';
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

<title>Reset Password</title>

<link
rel="stylesheet"
href="asset/style.css"
>

</head>


<body>


<div class="login-page">


<div class="login-card">


<?php if ($success) { ?>


<!-- ==================================
     SUCCESS
=================================== -->

<div class="login-header">

<div class="login-icon">
✅
</div>

<h1>
Password Reset
</h1>

<p>
Your password has been changed successfully.
</p>

</div>


<div class="success">

Your password has been updated.
You can now sign in using your new password.

</div>


<div class="login-footer">

<p>

<a href="login.php">
Go to Login
</a>

</p>

</div>


<?php } else { ?>


<!-- ==================================
     HEADER
=================================== -->

<div class="login-header">

<div class="login-icon">
🔐
</div>

<h1>
Reset Password
</h1>

<p>
Create a new password for your account.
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


<?php if (empty($error)) { ?>


<!-- ==================================
     RESET FORM
=================================== -->

<form
action=""
method="POST"
class="login-form"
>


<input
type="hidden"
name="token"
value="<?php

echo htmlspecialchars(
    $token,
    ENT_QUOTES,
    'UTF-8'
);

?>"
>


<!-- PASSWORD -->

<div class="form-group">

<label for="password">
New Password
</label>


<div class="input-wrapper">

<span class="input-icon">
🔒
</span>


<input
type="password"
id="password"
name="password"
placeholder="Enter new password"
autocomplete="new-password"
required
>

</div>

</div>


<!-- CONFIRM PASSWORD -->

<div class="form-group">

<label for="passwordConfirm">
Confirm New Password
</label>


<div class="input-wrapper">

<span class="input-icon">
🔒
</span>


<input
type="password"
id="passwordConfirm"
name="passwordConfirm"
placeholder="Confirm new password"
autocomplete="new-password"
required
>

</div>

</div>


<!-- BUTTON -->

<button
type="submit"
name="reset_password"
class="login-btn"
>

<span>
Reset Password
</span>

<span class="arrow">
→
</span>

</button>


</form>


<?php } else { ?>


<div class="login-footer">

<p>

<a href="forgot-password.php">
Request a New Reset Link
</a>

</p>

</div>


<?php } ?>


<?php } ?>


</div>

</div>


</body>

</html>
```
