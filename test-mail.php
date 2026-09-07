<?php

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';

if (isset($_POST['send_test'])) {

    $testEmail = trim($_POST['test_email'] ?? '');

    if ($testEmail == '') {

        $message = '<p style="color:red;">Please enter an email address.</p>';

    } elseif (!filter_var($testEmail, FILTER_VALIDATE_EMAIL)) {

        $message = '<p style="color:red;">Please enter a valid email address.</p>';

    } else {

        try {

            $mail = new PHPMailer(true);

            /* ==========================================
               SMTP DEBUG
               ========================================== */

            $mail->SMTPDebug = 2;
            $mail->Debugoutput = 'html';


            /* ==========================================
               SMTP CONFIGURATION
               ========================================== */

            $mail->isSMTP();

            $mail->Host = MAIL_HOST;

            $mail->SMTPAuth = true;

            $mail->Username = MAIL_USERNAME;

            $mail->Password = MAIL_PASSWORD;

            $mail->SMTPSecure =
                PHPMailer::ENCRYPTION_STARTTLS;

            $mail->Port = MAIL_PORT;

            $mail->CharSet = 'UTF-8';


            /* ==========================================
               SENDER
               ========================================== */

            $mail->setFrom(
                MAIL_FROM,
                MAIL_FROM_NAME
            );


            /* ==========================================
               TEST RECIPIENT
               ========================================== */

            $mail->addAddress($testEmail);


            /* ==========================================
               EMAIL
               ========================================== */

            $mail->isHTML(true);

            $mail->Subject = 'Smarter Blog - Test Email';

            $mail->Body = '
                <div style="font-family:Arial,sans-serif;">
                    <h2>Test Email Successful</h2>

                    <p>
                        This is a test email from
                        <strong>Smarter Blog</strong>.
                    </p>

                    <p>
                        Your PHPMailer SMTP configuration
                        is working correctly.
                    </p>
                </div>
            ';

            $mail->AltBody =
                "This is a test email from Smarter Blog.\n\n" .
                "Your PHPMailer SMTP configuration is working correctly.";


            /* ==========================================
               SEND
               ========================================== */

            $mail->send();

            $message .= '
                <p style="color:green;font-weight:bold;">
                    Test email sent successfully to:
                    ' . htmlspecialchars(
                        $testEmail,
                        ENT_QUOTES,
                        'UTF-8'
                    ) . '
                </p>
            ';

        } catch (Exception $e) {

            $message .= '
                <p style="color:red;font-weight:bold;">
                    Email could not be sent.
                </p>

                <p style="color:red;">
                    PHPMailer Error:
                    ' . htmlspecialchars(
                        $e->getMessage(),
                        ENT_QUOTES,
                        'UTF-8'
                    ) . '
                </p>
            ';
        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Test Email - Smarter Blog</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 50px;
        }

        .test-box {
            max-width: 500px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 12px 20px;
            border: 0;
            border-radius: 4px;
            background: #222;
            color: #fff;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.85;
        }

    </style>

</head>

<body>

<div class="test-box">

    <h1>Test Email</h1>

    <?php echo $message; ?>

    <form method="post">

        <label for="test_email">
            Email Address
        </label>

        <input
            type="email"
            name="test_email"
            id="test_email"
            placeholder="Enter email address"
            required
        >

        <button
            type="submit"
            name="send_test"
        >
            Send Test Email
        </button>

    </form>

</div>

</body>

</html>