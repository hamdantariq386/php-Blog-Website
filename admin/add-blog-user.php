<?php

require_once('../includes/config.php');


// Check if user is logged in
if (!$user->is_logged_in()) {
    header('Location: login.php');
    exit;
}

?>

<?php include("head.php"); ?>

<title>Smarter Blog</title>

<?php include("header.php"); ?>


<div class="content">

    <h2>Add User</h2>


    <?php

    $error = array();

    // Form submitted
    if (isset($_POST['submit'])) {

        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $passwordConfirm = $_POST['passwordConfirm'];
        $email = trim($_POST['email']);


        // Validation

        if ($username == '') {
            $error[] = 'Please enter your username.';
        }

        if ($password == '') {
            $error[] = 'Please enter your password.';
        }

        if ($passwordConfirm == '') {
            $error[] = 'Please confirm your password.';
        }

        if ($password != $passwordConfirm) {
            $error[] = 'Passwords do not match.';
        }

        if ($email == '') {
            $error[] = 'Please enter the email address.';
        }


        // Check email format
        if ($email != '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error[] = 'Please enter a valid email address.';
        }


        // If there are no errors, insert user
        if (empty($error)) {

            $hashedpassword = $user->create_hash($password);

            try {

                $stmt = $db->prepare(
                    'INSERT INTO blog_users
                    (username, password, email)
                    VALUES
                    (:username, :password, :email)'
                );

                $stmt->execute(array(
                    ':username' => $username,
                    ':password' => $hashedpassword,
                    ':email' => $email
                ));


                header('Location: blog-users.php?action=added');
                exit;

            } catch (PDOException $e) {

                echo '<p class="message">'
                    . htmlspecialchars($e->getMessage())
                    . '</p>';
            }
        }
    }


    // Display errors

    if (!empty($error)) {

        foreach ($error as $errorMessage) {

            echo '<p class="message">'
                . htmlspecialchars($errorMessage)
                . '</p>';
        }
    }

    ?>


    <!-- Add User Form -->

    <form action="" method="post">

        <p>
            <label>Username</label><br>

            <input
                type="text"
                name="username"
                value="<?php
                    echo isset($_POST['username'])
                        ? htmlspecialchars($_POST['username'])
                        : '';
                ?>"
            >
        </p>


        <p>
            <label>Password</label><br>

            <input
                type="password"
                name="password"
                value=""
            >
        </p>


        <p>
            <label>Confirm Password</label><br>

            <input
                type="password"
                name="passwordConfirm"
                value=""
            >
        </p>


        <p>
            <label>Email</label><br>

            <input
                type="text"
                name="email"
                value="<?php
                    echo isset($_POST['email'])
                        ? htmlspecialchars($_POST['email'])
                        : '';
                ?>"
            >
        </p>


        <button
            type="submit"
            name="submit"
            class="subbtn"
        >
            Add User
        </button>

    </form>


</div>



<?php include("footer.php"); ?>