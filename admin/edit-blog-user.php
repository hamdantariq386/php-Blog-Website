<?php

require_once('../includes/config.php');


// Check if user is logged in
if (!$user->is_logged_in()) {
    header('Location: login.php');
    exit;
}


// Check if ID exists
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: blog-users.php');
    exit;
}


$id = (int) $_GET['id'];


// Get existing user
try {

    $stmt = $db->prepare(
        'SELECT userId, username, email
         FROM blog_users
         WHERE userId = :userId'
    );

    $stmt->execute([
        ':userId' => $id
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);


    // User does not exist
    if (!$row) {
        header('Location: blog-users.php');
        exit;
    }

} catch (PDOException $e) {

    echo '<p class="message">'
        . htmlspecialchars($e->getMessage())
        . '</p>';

    exit;
}


// Form submitted
if (isset($_POST['submit'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    $password = $_POST['password'];
    $passwordConfirm = $_POST['passwordConfirm'];

    $error = array();


    // Validation

    if ($username == '') {
        $error[] = 'Please enter your username.';
    }

    if ($email == '') {
        $error[] = 'Please enter the email address.';
    }


    // Validate email
    if ($email != '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = 'Please enter a valid email address.';
    }


    // Password is optional when editing
    if ($password != '' || $passwordConfirm != '') {

        if ($password == '') {
            $error[] = 'Please enter the new password.';
        }

        if ($passwordConfirm == '') {
            $error[] = 'Please confirm the new password.';
        }

        if ($password != $passwordConfirm) {
            $error[] = 'Passwords do not match.';
        }
    }


    // If no errors
    if (empty($error)) {

        try {

            // If password was entered, update password too
            if ($password != '') {

                $hashedpassword = $user->create_hash($password);

                $stmt = $db->prepare(
                    'UPDATE blog_users
                     SET username = :username,
                         password = :password,
                         email = :email
                     WHERE userId = :userId'
                );

                $stmt->execute([
                    ':username' => $username,
                    ':password' => $hashedpassword,
                    ':email' => $email,
                    ':userId' => $id
                ]);

            } else {

                // Keep existing password
                $stmt = $db->prepare(
                    'UPDATE blog_users
                     SET username = :username,
                         email = :email
                     WHERE userId = :userId'
                );

                $stmt->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':userId' => $id
                ]);
            }


            header('Location: blog-users.php?action=updated');
            exit;

        } catch (PDOException $e) {

            $error[] = $e->getMessage();
        }
    }


    // Show errors
    if (!empty($error)) {

        foreach ($error as $errorMessage) {

            echo '<p class="message">'
                . htmlspecialchars($errorMessage)
                . '</p>';
        }
    }

} else {

    // First page load
    $username = $row['username'];
    $email = $row['email'];
}

?>


<?php include("head.php"); ?>

<title>Edit User - Smarter Blog</title>


<?php include("header.php"); ?>


<div class="content">

    <h2>Edit User</h2>


    <form action="" method="post">


        <!-- Username -->

        <p>
            <label>Username</label><br>

            <input
                type="text"
                name="username"
                value="<?php
                    echo htmlspecialchars($username);
                ?>"
                required
            >
        </p>




        <!-- New Password -->

        <p>
            <label>New Password</label><br>

            <input
                type="password"
                name="password"
                value=""
                placeholder="Leave blank to keep current password"
            >
        </p>


        <!-- Confirm Password -->

        <p>
            <label>Confirm New Password</label><br>

            <input
                type="password"
                name="passwordConfirm"
                value=""
                placeholder="Leave blank to keep current password"
            >
        </p>


        
        <!-- Email -->

        <p>
            <label>Email</label><br>

            <input
                type="email"
                name="email"
                value="<?php
                    echo htmlspecialchars($email);
                ?>"
                required
            >
        </p>


        <!-- Submit -->

        <p>
            <button
                type="submit"
                name="submit"
                class="subbtn"
            >
                Update User
            </button>
        </p>


    </form>


</div>


<?php include("footer.php"); ?>