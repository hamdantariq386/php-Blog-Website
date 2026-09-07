```php
<?php

// ==========================================
// CONFIG
// ==========================================

require_once '../includes/config.php';

require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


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

$email = '';

$message = '';

$success = false;


// ==========================================
// FORGOT PASSWORD
// ==========================================

if (isset($_POST['forgot_password'])) {

    // ======================================
    // GET EMAIL
    // ======================================

    $email = trim(
        $_POST['email'] ?? ''
    );


    // ======================================
    // VALIDATION
    // ======================================

    if ($email == '') {

        $message =
            'Please enter your email address.';

    } elseif (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $message =
            'Please enter a valid email address.';

    } else {

        try {

            // ==================================
            // FIND USER
            // ==================================

            $stmt = $db->prepare(
                'SELECT
                    userId,
                    username,
                    email
                 FROM blog_users
                 WHERE email = :email
                 LIMIT 1'
            );


            $stmt->execute(
                array(
                    ':email' => $email
                )
            );


            $userRow =
                $stmt->fetch(
                    PDO::FETCH_ASSOC
                );


            /*
             * IMPORTANT:
             *
             * We show the same success message
             * whether the email exists or not.
             *
             * This prevents attackers from checking
             * which email addresses have accounts.
             */

            if ($userRow) {

                // ==================================
                // GENERATE SECURE TOKEN
                // ==================================

                $token =
                    bin2hex(
                        random_bytes(32)
                    );


                // ==================================
                // HASH TOKEN FOR DATABASE
                // ==================================

                $tokenHash =
                    hash(
                        'sha256',
                        $token
                    );


                // ==================================
                // EXPIRATION
                // 1 HOUR
                // ==================================

                $expiresAt =
                    date(
                        'Y-m-d H:i:s',
                        time() + 3600
                    );


                // ==================================
                // REMOVE OLD UNUSED TOKENS
                // ==================================

                $deleteStmt = $db->prepare(
                    'DELETE FROM password_resets
                     WHERE userId = :userId
                     OR expires_at < NOW()'
                );


                $deleteStmt->execute(
                    array(
                        ':userId' =>
                            $userRow['userId']
                    )
                );


                // ==================================
                // SAVE NEW TOKEN
                // ==================================

                $insertStmt = $db->prepare(
                    'INSERT INTO password_resets
                    (
                        userId,
                        token_hash,
                        expires_at
                    )
                    VALUES
                    (
                        :userId,
                        :token_hash,
                        :expires_at
                    )'
                );


                $insertStmt->execute(
                    array(
                        ':userId' =>
                            $userRow['userId'],

                        ':token_hash' =>
                            $tokenHash,

                        ':expires_at' =>
                            $expiresAt
                    )
                );


                // ==================================
                // RESET URL
                // ==================================

                $resetUrl =
                    rtrim(
                        SITE_URL,
                        '/'
                    )
                    .
                    '/admin/reset-password.php?token='
                    .
                    rawurlencode($token);


                // ==================================
                // EMAIL VALUES
                // ==================================

                $safeUsername =
                    htmlspecialchars(
                        $userRow['username'],
                        ENT_QUOTES,
                        'UTF-8'
                    );


                $safeResetUrl =
                    htmlspecialchars(
                        $resetUrl,
                        ENT_QUOTES,
                        'UTF-8'
                    );


                // ==================================
                // CREATE MAIL
                // ==================================

                try {

                    $mail =
                        new PHPMailer(true);


                    // ==================================
                    // SMTP
                    // ==================================

                    $mail->isSMTP();

                    $mail->Host =
                        MAIL_HOST;

                    $mail->SMTPAuth =
                        true;

                    $mail->Username =
                        MAIL_USERNAME;

                    $mail->Password =
                        MAIL_PASSWORD;

                    $mail->SMTPSecure =
                        PHPMailer::ENCRYPTION_STARTTLS;

                    $mail->Port =
                        MAIL_PORT;

                    $mail->CharSet =
                        'UTF-8';

                    $mail->SMTPKeepAlive =
                        false;

                    $mail->Timeout =
                        30;

                    $mail->SMTPDebug =
                        0;


                    // ==================================
                    // FROM
                    // ==================================

                    $mail->setFrom(
                        MAIL_FROM,
                        MAIL_FROM_NAME
                    );


                    $mail->addReplyTo(
                        MAIL_FROM,
                        MAIL_FROM_NAME
                    );


                    // ==================================
                    // TO
                    // ==================================

                    $mail->addAddress(
                        $userRow['email'],
                        $userRow['username']
                    );


                    // ==================================
                    // EMAIL
                    // ==================================

                    $mail->isHTML(true);


                    $mail->Subject =
                        'Password Reset Request - Smarter Blog';


                    // ==================================
                    // HTML BODY
                    // ==================================

                    $mail->Body = '

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Password Reset</title>

</head>

<body
style="
margin:0;
padding:0;
background:#f5f5f5;
font-family:Arial,Helvetica,sans-serif;
"
>

<div
style="
max-width:650px;
margin:30px auto;
background:#ffffff;
padding:30px;
border-radius:8px;
"
>

<h2
style="
margin-top:0;
color:#222222;
"
>
Password Reset Request
</h2>


<p>
Hello ' .
$safeUsername .
',
</p>


<p
style="
color:#555555;
line-height:1.6;
"
>
We received a request to reset the password
for your Smarter Blog account.
</p>


<p
style="
color:#555555;
line-height:1.6;
"
>
Click the button below to create a new password.
This link will expire in <strong>1 hour</strong>.
</p>


<p style="margin-top:25px;">

<a
href="' .
$safeResetUrl .
'"
style="
display:inline-block;
padding:13px 24px;
background:#222222;
color:#ffffff;
text-decoration:none;
border-radius:5px;
"
>
Reset Password
</a>

</p>


<p
style="
font-size:12px;
color:#888888;
margin-top:25px;
"
>
If the button does not work, copy and paste this
link into your browser:
</p>


<p
style="
font-size:12px;
color:#888888;
word-break:break-all;
"
>
' .
$safeResetUrl .
'
</p>


<hr>


<p
style="
font-size:12px;
color:#999999;
"
>
If you did not request a password reset, you can
safely ignore this email. Your password will remain
unchanged.
</p>


</div>

</body>

</html>

';


                    // ==================================
                    // PLAIN TEXT
                    // ==================================

                    $mail->AltBody =
                        "Hello "
                        .
                        $userRow['username']
                        .
                        ",\n\n"
                        .
                        "We received a request to reset "
                        . "your Smarter Blog password.\n\n"
                        .
                        "Reset your password using this link:\n"
                        .
                        $resetUrl
                        .
                        "\n\n"
                        .
                        "This link expires in 1 hour.\n\n"
                        .
                        "If you did not request this, "
                        . "you can safely ignore this email.";


                    // ==================================
                    // SEND
                    // ==================================

                    $mail->send();

                } catch (Exception $e) {

                    error_log(
                        'PASSWORD RESET EMAIL FAILED: '
                        .
                        $userRow['email']
                        .
                        ' | '
                        .
                        $mail->ErrorInfo
                    );
                }
            }


            /*
             * Always show the same message.
             */

            $success = true;

            $message =
                'If an account exists with that email address, '
                .
                'you will receive a password reset link shortly.';


        } catch (PDOException $e) {

    $message =
        'Database Error: ' .
        $e->getMessage();

    error_log(
        'PASSWORD RESET ERROR: '
        .
        $e->getMessage()
    );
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

<title>Forgot Password</title>

<link
rel="stylesheet"
href="asset/style.css"
>

</head>


<body>


<div class="login-page">


<div class="login-card">


<!-- HEADER -->

<div class="login-header">

<div class="login-icon">
🔑
</div>

<h1>
Forgot Password?
</h1>

<p>
Enter your email to receive a password reset link.
</p>

</div>


<!-- MESSAGE -->

<?php if ($message != '') { ?>

<div
class="<?php
echo $success
    ? 'success'
    : 'invalid';
?>"
>

<?php

echo htmlspecialchars(
    $message,
    ENT_QUOTES,
    'UTF-8'
);

?>

</div>

<?php } ?>


<?php if (!$success) { ?>


<!-- FORM -->

<form
action=""
method="POST"
class="login-form"
>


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
placeholder="Enter your email"
autocomplete="email"
required
>

</div>

</div>


<button
type="submit"
name="forgot_password"
class="login-btn"
>

<span>
Send Reset Link
</span>

<span class="arrow">
→
</span>

</button>


</form>


<?php } ?>


<!-- FOOTER -->

<div class="login-footer">

<p>

<a href="login.php">
← Back to Login
</a>

</p>

</div>


</div>

</div>


</body>

</html>
```
