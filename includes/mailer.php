<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


/* =========================================================
   SEND NEW ARTICLE NOTIFICATION TO USERS
========================================================= */

function sendNewArticleNotifications(
    PDO $db,
    $articleId,
    $articleTitle,
    $articleDescrip,
    $articleSlug
) {

    $result = array(
        'sent'   => 0,
        'failed' => 0
    );


    /* =====================================================
       GET USERS
    ===================================================== */

    $stmt = $db->prepare("
        SELECT userId, username, email
        FROM blog_users
        WHERE email IS NOT NULL
        AND TRIM(email) <> ''
        AND userId <> 1
        ORDER BY userId ASC
    ");

    $stmt->execute();

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);


    if (empty($users)) {

        error_log(
            'ARTICLE EMAIL: No users found.'
        );

        return $result;
    }


    /* =====================================================
       ARTICLE URL
    ===================================================== */

    $articleUrl =
        rtrim(SITE_URL, '/') .
        '/' .
        rawurlencode($articleSlug);


    /* =====================================================
       CLEAN ARTICLE VALUES
    ===================================================== */

    $safeTitle = htmlspecialchars(
        $articleTitle,
        ENT_QUOTES,
        'UTF-8'
    );

    $safeDescription = nl2br(
        htmlspecialchars(
            $articleDescrip,
            ENT_QUOTES,
            'UTF-8'
        )
    );

    $safeUrl = htmlspecialchars(
        $articleUrl,
        ENT_QUOTES,
        'UTF-8'
    );


    /* =====================================================
       SEND TO EACH USER
    ===================================================== */

    foreach ($users as $recipient) {

        $email = trim($recipient['email']);
        $username = $recipient['username'];


        /* =================================================
           VALIDATE EMAIL
        ================================================= */

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $result['failed']++;

            error_log(
                'ARTICLE EMAIL INVALID: ' . $email
            );

            continue;
        }


        try {

            /* =============================================
               CREATE PHPMailer
            ============================================= */

            $mail = new PHPMailer(true);


            /* =============================================
               SMTP
            ============================================= */

            $mail->isSMTP();

            $mail->Host = MAIL_HOST;

            $mail->SMTPAuth = true;

            $mail->Username = MAIL_USERNAME;

            $mail->Password = MAIL_PASSWORD;

            $mail->SMTPSecure =
                PHPMailer::ENCRYPTION_STARTTLS;

            $mail->Port = MAIL_PORT;

            $mail->CharSet = 'UTF-8';


            /* =============================================
               IMPORTANT SMTP SETTINGS
            ============================================= */

            $mail->SMTPKeepAlive = false;

            $mail->Timeout = 30;


            /* =============================================
               DEBUG TO PHP ERROR LOG
               
               DO NOT use SMTPDebug = 2 in production.
            ============================================= */

            $mail->SMTPDebug = 0;


            /* =============================================
               FROM
            ============================================= */

            $mail->setFrom(
                MAIL_FROM,
                MAIL_FROM_NAME
            );


            /* =============================================
               REPLY TO
            ============================================= */

            $mail->addReplyTo(
                MAIL_FROM,
                MAIL_FROM_NAME
            );


            /* =============================================
               TO
            ============================================= */

            $mail->addAddress(
                $email,
                $username
            );


            /* =============================================
               EMAIL TYPE
            ============================================= */

            $mail->isHTML(true);


            /* =============================================
               SUBJECT
            ============================================= */

            $mail->Subject =
                'New Article Published - ' .
                $articleTitle;


            /* =============================================
               HTML EMAIL
            ============================================= */

            $mail->Body = '

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>New Article Published</title>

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
New Article Published
</h2>


<p>
Hello ' .
htmlspecialchars(
    $username,
    ENT_QUOTES,
    'UTF-8'
) . ',
</p>


<p>
A new article has been published on
<strong>Smarter Blog</strong>.
</p>


<h3
style="
color:#222222;
"
>
' . $safeTitle . '
</h3>


<p
style="
color:#555555;
line-height:1.6;
"
>
' . $safeDescription . '
</p>


<p style="margin-top:25px;">

<a
href="' . $safeUrl . '"
style="
display:inline-block;
padding:12px 22px;
background:#222222;
color:#ffffff;
text-decoration:none;
border-radius:5px;
"
>
Read Article
</a>

</p>


<p
style="
font-size:12px;
color:#888888;
margin-top:25px;
"
>
If the button does not work, open this link:
</p>


<p
style="
font-size:12px;
color:#888888;
word-break:break-all;
"
>
' . $safeUrl . '
</p>


<hr>

<p
style="
font-size:12px;
color:#999999;
"
>
You received this email because you are a registered
user of Smarter Blog.
</p>


</div>

</body>

</html>

';


            /* =============================================
               PLAIN TEXT
            ============================================= */

            $mail->AltBody =
                "Hello " .
                $username .
                ",\n\n" .

                "A new article has been published " .
                "on Smarter Blog.\n\n" .

                $articleTitle .
                "\n\n" .

                $articleDescrip .
                "\n\n" .

                "Read the article here:\n" .
                $articleUrl;


            /* =============================================
               SEND
            ============================================= */

            $mail->send();


            /* =============================================
               SUCCESS
            ============================================= */

            $result['sent']++;


            error_log(
                'ARTICLE EMAIL SENT SUCCESSFULLY TO: ' .
                $email
            );


        } catch (Exception $e) {

            $result['failed']++;


            error_log(
                'ARTICLE EMAIL FAILED FOR: ' .
                $email .
                ' | ERROR: ' .
                $mail->ErrorInfo
            );
        }
    }


    return $result;
}

?>