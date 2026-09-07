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
// MAKE SURE USER IS LOGGED IN
// ==========================================

if (!$user->is_logged_in()) {
    header('Location: login.php');
    exit;
}


// ==========================================
// CURRENT USER ID
// ==========================================

$currentUserId = $user->get_user_id();


// ==========================================
// UPLOAD DIRECTORY
// ==========================================

$uploadDirectory = dirname(__DIR__) . '/uploads/profile/';


// ==========================================
// CREATE DIRECTORY IF IT DOES NOT EXIST
// ==========================================

if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}


// ==========================================
// MESSAGE VARIABLES
// ==========================================

$successMessage = '';
$errorMessage   = '';


// ==========================================
// GET CURRENT USER
// ==========================================

$currentUser = $user->get_current_user();

if (!$currentUser) {
    header('Location: index.php');
    exit;
}


// ==========================================
// PROFILE PHOTO
// ==========================================

$currentPhoto = !empty($currentUser['profile_photo'])
    ? '../uploads/profile/' . $currentUser['profile_photo']
    : '../assets/default-profile.png';


// ==========================================
// HANDLE PROFILE PHOTO UPLOAD
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Make sure a file was selected
    if (
        !isset($_FILES['profile_photo']) ||
        $_FILES['profile_photo']['error'] === UPLOAD_ERR_NO_FILE
    ) {

        $errorMessage = 'Please select a profile photo.';

    } elseif ($_FILES['profile_photo']['error'] !== UPLOAD_ERR_OK) {

        $errorMessage = 'There was a problem uploading the photo.';

    } else {

        $file = $_FILES['profile_photo'];


        // ==========================================
        // MAXIMUM FILE SIZE
        // 5 MB
        // ==========================================

        $maxFileSize = 5 * 1024 * 1024;


        if ($file['size'] > $maxFileSize) {

            $errorMessage = 'Profile photo must be smaller than 5 MB.';

        } else {

            // ==========================================
            // CHECK REAL MIME TYPE
            // ==========================================

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mimeType = $finfo->file($file['tmp_name']);


            // ==========================================
            // ALLOWED IMAGE TYPES
            // ==========================================

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];


            if (!isset($allowedTypes[$mimeType])) {

                $errorMessage =
                    'Only JPG, PNG and WebP images are allowed.';

            } else {

                // ==========================================
                // GENERATE SAFE RANDOM FILENAME
                // ==========================================

                $extension = $allowedTypes[$mimeType];

                $newFilename =
                    'profile_' .
                    $currentUserId .
                    '_' .
                    bin2hex(random_bytes(16)) .
                    '.' .
                    $extension;


                $destination =
                    $uploadDirectory . $newFilename;


                // ==========================================
                // MOVE UPLOADED FILE
                // ==========================================

                if (move_uploaded_file(
                    $file['tmp_name'],
                    $destination
                )) {

                    // ==========================================
                    // DELETE OLD PROFILE PHOTO
                    // ==========================================

                    if (!empty($currentUser['profile_photo'])) {

                        $oldPhoto =
                            $uploadDirectory .
                            basename(
                                $currentUser['profile_photo']
                            );

                        if (
                            is_file($oldPhoto)
                        ) {
                            unlink($oldPhoto);
                        }
                    }


                    // ==========================================
                    // SAVE NEW FILENAME TO DATABASE
                    // ==========================================

                    if (
                        $user->update_profile_photo(
                            $currentUserId,
                            $newFilename
                        )
                    ) {

                        $successMessage =
                            'Profile photo updated successfully.';

                        // Refresh user information
                        $currentUser =
                            $user->get_current_user();


                        $currentPhoto =
                            '../uploads/profile/' .
                            $currentUser['profile_photo'];

                    } else {

                        // Database update failed
                        if (is_file($destination)) {
                            unlink($destination);
                        }

                        $errorMessage =
                            'Could not save the profile photo.';

                    }

                } else {

                    $errorMessage =
                        'Could not move the uploaded photo.';
                }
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

    <title>My Profile</title>

    <link
        rel="stylesheet"
        href="http://localhost/blog/admin/asset/style.css"
        type="text/css"
    >

    <link
        rel="stylesheet"
        href="http://localhost/blog/assets/css-min.css"
        type="text/css"
    >

</head>


<body>


<?php

// ==========================================
// ADMIN HEADER
// ==========================================

include('header.php');

?>


<main class="profile-page">

    <div class="profile-card">


        <!-- ==========================================
             PAGE HEADER
        =========================================== -->

        <div class="profile-card-header">

            <div class="profile-photo-section">

                <img
                    src="<?php echo htmlspecialchars(
                        $currentPhoto,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>"
                    alt="Profile Photo"
                    class="profile-large-avatar"
                >

            </div>


            <div>

                <h1>
                    My Profile
                </h1>

                <p>
                    Manage your account information
                </p>

            </div>

        </div>


        <!-- ==========================================
             MESSAGES
        =========================================== -->

        <?php if ($successMessage): ?>

            <div class="profile-success">
                <?php echo htmlspecialchars(
                    $successMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </div>

        <?php endif; ?>


        <?php if ($errorMessage): ?>

            <div class="profile-error">
                <?php echo htmlspecialchars(
                    $errorMessage,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </div>

        <?php endif; ?>


        <!-- ==========================================
             PROFILE PHOTO FORM
        =========================================== -->

        <form
            method="POST"
            enctype="multipart/form-data"
            class="profile-photo-form"
        >

            <div class="profile-form-group">

                <label for="profile_photo">
                    Profile Photo
                </label>

                <input
                    type="file"
                    id="profile_photo"
                    name="profile_photo"
                    accept="image/jpeg,image/png,image/webp"
                    required
                >

                <small>
                    JPG, PNG or WebP. Maximum size: 5 MB.
                </small>

            </div>


            <button
                type="submit"
                class="profile-upload-button"
            >
                Upload Profile Photo
            </button>

        </form>


        <!-- ==========================================
             USER INFORMATION
        =========================================== -->

        <div class="profile-details">

            <div class="profile-field">

                <label>
                    Username
                </label>

                <div>
                    <?php echo htmlspecialchars(
                        $currentUser['username'],
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </div>

            </div>


            <div class="profile-field">

                <label>
                    Email
                </label>

                <div>
                    <?php echo htmlspecialchars(
                        $currentUser['email'],
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </div>

            </div>


            <!-- <div class="profile-field">

                <label>
                    User ID
                </label>

                <div>
                    <?php echo (int) $currentUser['userId']; ?>
                </div>

            </div> -->

        </div>


        <!-- ==========================================
             ACTIONS
        =========================================== -->

        <div class="profile-actions">

            <a
                href="security.php"
                class="profile-action-button"
            >
                🔐 Security
            </a>

            <a
                href="index.php"
                class="profile-action-button"
            >
                ← Dashboard
            </a>

        </div>

    </div>

</main>


</body>

</html>