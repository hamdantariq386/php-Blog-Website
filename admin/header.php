<?php

// ==========================================
// MAKE SURE USER IS LOGGED IN
// ==========================================

if (!$user->is_logged_in()) {
    header('Location: login.php');
    exit;
}


// ==========================================
// CURRENT USER
// ==========================================

$currentUserId = $user->get_user_id();
$currentUsername = $user->get_username();


// ==========================================
// GET COMPLETE USER INFORMATION
// ==========================================

$currentUser = $user->get_current_user();


// If get_current_user() fails, create a safe fallback
if (!is_array($currentUser)) {
    $currentUser = [
        'userId'       => $currentUserId,
        'username'     => $currentUsername,
        'email'        => '',
        'profile_photo'=> ''
    ];
}


// ==========================================
// PROFILE PHOTO
// ==========================================

$profilePhoto = !empty($currentUser['profile_photo'])
    ? '../uploads/profile/' . $currentUser['profile_photo']
    : '../assets/default-profile.png';

?>

<link rel="stylesheet"
      href="http://localhost/blog/admin/asset/style.css"
      type="text/css">

<link rel="stylesheet"
      href="http://localhost/blog/assets/css-min.css"
      type="text/css">


<nav class="admin-navbar">

    <ul class="ulclass">

        <li>
            <a href="index.php">
                Dashboard
            </a>
        </li>

        <li>
            <a href="blog-users.php">
                Users
            </a>
        </li>

        <li>
            <a href="security.php">
                🔐 Security
            </a>
        </li>

        <li>
            <a href="../" target="_blank">
                Visit Blog
            </a>
        </li>

        <li>
            <a href="logout.php" class="logout">
                Logout
            </a>
        </li>

    </ul>


    <!-- ==========================================
         PROFILE
    =========================================== -->

    <div class="profile-menu">

        <!-- Profile Button -->

        <button
            type="button"
            class="profile-button"
            aria-label="Open profile menu"
        >

            <img
                src="<?php echo htmlspecialchars(
                    $profilePhoto,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>"
                alt="Profile"
                class="profile-avatar"
            >

            <span class="profile-name">
                <?php echo htmlspecialchars(
                    $currentUsername,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>
            </span>

            <span class="profile-arrow">
                ▾
            </span>

        </button>


        <!-- ==========================================
             DROPDOWN
        =========================================== -->

        <div class="profile-dropdown">


            <!-- USER INFO -->

            <div class="profile-dropdown-header">

                <img
                    src="<?php echo htmlspecialchars(
                        $profilePhoto,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>"
                    alt="Profile Photo"
                    class="profile-dropdown-photo"
                >


                <div class="profile-dropdown-info">

                    <strong>
                        <?php echo htmlspecialchars(
                            $currentUser['username'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </strong>

                    <span>
                        <?php echo htmlspecialchars(
                            $currentUser['email'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>
                    </span>

                </div>

            </div>


            <div class="profile-divider"></div>


            <!-- PROFILE -->

            <a
                href="profile.php"
                class="profile-dropdown-link"
            >
                <span class="dropdown-icon">
                    👤
                </span>

                <span>
                    My Profile
                </span>
            </a>


            <!-- SECURITY -->

            <a
                href="security.php"
                class="profile-dropdown-link"
            >
                <span class="dropdown-icon">
                    🔐
                </span>

                <span>
                    Security
                </span>
            </a>


            <div class="profile-divider"></div>


            <!-- LOGOUT -->

            <a
                href="logout.php"
                class="profile-dropdown-link logout-link"
            >
                <span class="dropdown-icon">
                    🚪
                </span>

                <span>
                    Logout
                </span>
            </a>

        </div>

    </div>

</nav>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const profileButton =
        document.querySelector('.profile-button');

    const profileMenu =
        document.querySelector('.profile-menu');


    if (!profileButton || !profileMenu) {
        return;
    }


    /*
     * CLICK TO OPEN/CLOSE
     */

    profileButton.addEventListener('click', function (event) {

        event.stopPropagation();

        profileMenu.classList.toggle('active');

    });


    /*
     * CLICK OUTSIDE TO CLOSE
     */

    document.addEventListener('click', function (event) {

        if (!profileMenu.contains(event.target)) {

            profileMenu.classList.remove('active');

        }

    });

});
</script>

