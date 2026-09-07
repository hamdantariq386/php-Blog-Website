<?php

// ==========================================
// CONFIG
// ==========================================

require_once '../includes/config.php';


// ==========================================
// REQUIRE LOGIN
// ==========================================

if (!$user->is_logged_in()) {

    header('Location: login.php');
    exit;
}


// ==========================================
// VARIABLES
// ==========================================

$error = array();

$success = false;


// ==========================================
// CHANGE PASSWORD
// ==========================================

if (isset($_POST['change_password'])) {

    $currentPassword =
        $_POST['currentPassword']
        ??
        '';

    $newPassword =
        $_POST['newPassword']
        ??
        '';

    $passwordConfirm =
        $_POST['passwordConfirm']
        ??
        '';


    // ======================================
    // VALIDATION
    // ======================================

    if ($currentPassword == '') {

        $error[] =
            'Please enter your current password.';
    }


    if ($newPassword == '') {

        $error[] =
            'Please enter your new password.';

    } elseif (
        strlen($newPassword) < 6
    ) {

        $error[] =
            'New password must contain at least 6 characters.';
    }


    if ($passwordConfirm == '') {

        $error[] =
            'Please confirm your new password.';

    } elseif (
        $newPassword !== $passwordConfirm
    ) {

        $error[] =
            'New passwords do not match.';
    }


    // ======================================
    // CHECK CURRENT PASSWORD
    // ======================================

    if (empty($error)) {

        try {

            $userId =
                $user->get_user_id();


            // ==================================
            // GET CURRENT USER
            // ==================================

            $stmt = $db->prepare(
                'SELECT
                    userId,
                    password
                 FROM blog_users
                 WHERE userId = :userId
                 LIMIT 1'
            );


            $stmt->execute(
                array(
                    ':userId' =>
                        $userId
                )
            );


            $row =
                $stmt->fetch(
                    PDO::FETCH_ASSOC
                );


            // ==================================
            // USER NOT FOUND
            // ==================================

            if (!$row) {

                $error[] =
                    'Unable to find your account.';

            }

            // ==================================
            // VERIFY CURRENT PASSWORD
            // ==================================

            elseif (
                !$user->verify_hash(
                    $currentPassword,
                    $row['password']
                )
            ) {

                $error[] =
                    'Your current password is incorrect.';
            }


            // ==================================
            // UPDATE PASSWORD
            // ==================================

            if (empty($error)) {

                // ==================================
                // PREVENT SAME PASSWORD
                // ==================================

                if (
                    $user->verify_hash(
                        $newPassword,
                        $row['password']
                    )
                ) {

                    $error[] =
                        'Your new password must be different from your current password.';
                }
            }


            if (empty($error)) {

                // ==================================
                // HASH NEW PASSWORD
                // ==================================

                $passwordHash =
                    $user->create_hash(
                        $newPassword
                    );


                // ==================================
                // UPDATE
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
                // REMOVE PASSWORD RESET TOKENS
                // ==================================

                /*
                 * If the user changes their password
                 * while logged in, any old password
                 * reset links should no longer work.
                 */

                $stmt = $db->prepare(
                    'DELETE FROM password_resets
                     WHERE userId = :userId'
                );


                $stmt->execute(
                    array(
                        ':userId' =>
                            $userId
                    )
                );


                // ==================================
                // SUCCESS
                // ==================================

                $success = true;


            }


        } catch (PDOException $e) {

            error_log(
                'CHANGE PASSWORD ERROR: '
                .
                $e->getMessage()
            );


            $error[] =
                'Unable to change your password. Please try again.';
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

<title>Change Password</title>

<link
rel="stylesheet"
href="asset/style.css"
>

</head>


<body>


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
Change Password
</h1>

<p>
Update your account password.
</p>

</div>


<!-- ==================================
     SUCCESS
=================================== -->

<?php if ($success) { ?>


<div class="success">

Your password has been changed successfully.

</div>


<div class="login-footer">

<p>

<a href="index.php">
← Back to Dashboard
</a>

</p>

</div>


<?php } else { ?>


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
     FORM
=================================== -->

<form
action=""
method="POST"
class="login-form"
>


<!-- CURRENT PASSWORD -->

<div class="form-group">

<label for="currentPassword">
Current Password
</label>


<div class="input-wrapper">

<span class="input-icon">
🔒
</span>


<input
type="password"
id="currentPassword"
name="currentPassword"
placeholder="Enter current password"
autocomplete="current-password"
required
>

</div>

</div>


<!-- NEW PASSWORD -->

<div class="form-group">

<label for="newPassword">
New Password
</label>


<div class="input-wrapper">

<span class="input-icon">
🔑
</span>


<input
type="password"
id="newPassword"
name="newPassword"
placeholder="Enter new password"
autocomplete="new-password"
required
>

</div>

</div>


<!-- CONFIRM -->

<div class="form-group">

<label for="passwordConfirm">
Confirm New Password
</label>


<div class="input-wrapper">

<span class="input-icon">
🔑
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
name="change_password"
class="login-btn"
>

<span>
Change Password
</span>

<span class="arrow">
→
</span>

</button>


</form>


<!-- FOOTER -->

<div class="login-footer">

<p>

<a href="index.php">
← Back to Dashboard
</a>

</p>

</div>


<?php } ?>


</div>

</div>


</body>

</html>
```
