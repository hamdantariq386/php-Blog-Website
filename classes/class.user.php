<?php

class User
{

    private $db;


    // ==========================================
    // CONSTRUCTOR
    // ==========================================

    public function __construct($db)
    {
        $this->db = $db;
    }


    // ==========================================
    // CREATE PASSWORD HASH
    // ==========================================

    public function create_hash($password)
    {
        return password_hash(
            $password,
            PASSWORD_DEFAULT
        );
    }


    // ==========================================
    // VERIFY PASSWORD
    // ==========================================

    public function verify_hash($password, $hash)
    {
        return password_verify(
            $password,
            $hash
        );
    }


    // ==========================================
    // LOGIN
    //
    // Returns:
    // false          = invalid credentials
    // '2fa_required' = password correct, 2FA required
    // true           = password correct, no 2FA
    // ==========================================

    public function login($username, $password)
    {

        try {

            $stmt = $this->db->prepare(
                'SELECT
                    userId,
                    username,
                    email,
                    password,
                    two_factor_enabled
                 FROM blog_users
                 WHERE username = :username
                 LIMIT 1'
            );


            $stmt->execute(
                array(
                    ':username' => $username
                )
            );


            $row = $stmt->fetch(
                PDO::FETCH_ASSOC
            );


            // ======================================
            // USER NOT FOUND
            // ======================================

            if (!$row) {

                return false;
            }


            // ======================================
            // VERIFY PASSWORD
            // ======================================

            if (
                !$this->verify_hash(
                    $password,
                    $row['password']
                )
            ) {

                return false;
            }


            // ======================================
            // SECURITY
            //
            // Regenerate session ID after
            // successful password verification.
            // ======================================

            session_regenerate_id(true);


            // ======================================
            // CHECK 2FA
            // ======================================

            if (
                isset($row['two_factor_enabled']) &&
                (int) $row['two_factor_enabled'] === 1
            ) {

                /*
                 * IMPORTANT:
                 *
                 * Do NOT create the normal
                 * authenticated session here.
                 *
                 * Store only temporary information
                 * required for the 2FA verification.
                 */

                $_SESSION['2fa_pending'] = true;

                $_SESSION['2fa_user_id'] =
                    (int) $row['userId'];

                $_SESSION['2fa_username'] =
                    $row['username'];

                $_SESSION['2fa_email'] =
                    $row['email'];


                /*
                 * Make sure a previous authenticated
                 * session cannot remain active.
                 */

                unset($_SESSION['userId']);
                unset($_SESSION['username']);
                unset($_SESSION['email']);
                unset($_SESSION['logged_in']);


                return '2fa_required';
            }


            // ======================================
            // NO 2FA
            //
            // Complete normal login.
            // ======================================

            return $this->complete_login($row);


        } catch (PDOException $e) {

            return false;
        }
    }


    // ==========================================
    // COMPLETE LOGIN
    // ==========================================

    public function complete_login($row)
    {

        $_SESSION['userId'] =
            (int) $row['userId'];

        $_SESSION['username'] =
            $row['username'];

        $_SESSION['email'] =
            $row['email'];

        $_SESSION['logged_in'] =
            true;


        // Remove temporary 2FA session

        unset($_SESSION['2fa_pending']);
        unset($_SESSION['2fa_user_id']);
        unset($_SESSION['2fa_username']);
        unset($_SESSION['2fa_email']);


        return true;
    }


    // ==========================================
    // COMPLETE LOGIN USING USER ID
    //
    // Used after successful 2FA verification.
    // ==========================================

    public function complete_login_by_id($userId)
    {

        try {

            $stmt = $this->db->prepare(
                'SELECT
                    userId,
                    username,
                    email
                 FROM blog_users
                 WHERE userId = :userId
                 LIMIT 1'
            );


            $stmt->execute(
                array(
                    ':userId' => $userId
                )
            );


            $row = $stmt->fetch(
                PDO::FETCH_ASSOC
            );


            if (!$row) {

                return false;
            }


            /*
             * Regenerate session ID again after
             * the second authentication factor.
             */

            session_regenerate_id(true);


            return $this->complete_login($row);


        } catch (PDOException $e) {

            return false;
        }
    }


    // ==========================================
    // CHECK LOGIN
    // ==========================================

    public function is_logged_in()
    {

        return (
            isset($_SESSION['userId']) &&
            isset($_SESSION['logged_in']) &&
            $_SESSION['logged_in'] === true
        );
    }


    // ==========================================
    // CHECK 2FA PENDING
    // ==========================================

    public function is_2fa_pending()
    {

        return (
            isset($_SESSION['2fa_pending']) &&
            $_SESSION['2fa_pending'] === true &&
            isset($_SESSION['2fa_user_id'])
        );
    }


    // ==========================================
    // GET 2FA PENDING USER ID
    // ==========================================

    public function get_2fa_pending_user_id()
    {

        if (
            isset($_SESSION['2fa_user_id'])
        ) {

            return (int) $_SESSION['2fa_user_id'];
        }

        return false;
    }


    // ==========================================
    // GET CURRENT USER ID
    // ==========================================

    public function get_user_id()
    {

        if (
            isset($_SESSION['userId'])
        ) {

            return (int) $_SESSION['userId'];
        }

        return false;
    }


    // ==========================================
    // GET USERNAME
    // ==========================================

    public function get_username()
    {

        if (
            isset($_SESSION['username'])
        ) {

            return $_SESSION['username'];
        }

        return '';
    }


    // ==========================================
    // GET CURRENT USER
    // ==========================================

    public function get_current_user()
    {

        if (!$this->is_logged_in()) {

            return false;
        }


        $userId =
            $this->get_user_id();


        $stmt = $this->db->prepare("
            SELECT
                userId,
                username,
                email,
                profile_photo,
                two_factor_enabled,
                two_factor_secret
            FROM blog_users
            WHERE userId = :userId
            LIMIT 1
        ");


        $stmt->execute([
            ':userId' => $userId
        ]);


        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    // ==========================================
    // GET 2FA SECRET BY USER ID
    // ==========================================

    public function get_two_factor_secret($userId)
    {

        $stmt = $this->db->prepare("
            SELECT
                two_factor_secret,
                two_factor_enabled
            FROM blog_users
            WHERE userId = :userId
            LIMIT 1
        ");


        $stmt->execute([
            ':userId' => $userId
        ]);


        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }


    // ==========================================
    // UPDATE PROFILE PHOTO
    // ==========================================

    public function update_profile_photo(
        $userId,
        $filename
    ) {

        $stmt = $this->db->prepare("
            UPDATE blog_users
            SET profile_photo = :profile_photo
            WHERE userId = :userId
            LIMIT 1
        ");


        return $stmt->execute([
            ':profile_photo' => $filename,
            ':userId'        => $userId
        ]);
    }


    // ==========================================
    // UPDATE 2FA SECRET
    // ==========================================

    public function update_two_factor_secret(
        $userId,
        $secret
    ) {

        $stmt = $this->db->prepare("
            UPDATE blog_users
            SET two_factor_secret = :secret
            WHERE userId = :userId
            LIMIT 1
        ");


        return $stmt->execute([
            ':secret' => $secret,
            ':userId' => $userId
        ]);
    }


    // ==========================================
    // ENABLE 2FA
    // ==========================================

    public function enable_two_factor($userId)
    {

        $stmt = $this->db->prepare("
            UPDATE blog_users
            SET two_factor_enabled = 1
            WHERE userId = :userId
            LIMIT 1
        ");


        return $stmt->execute([
            ':userId' => $userId
        ]);
    }


    // ==========================================
    // DISABLE 2FA
    // ==========================================

    public function disable_two_factor($userId)
    {

        $stmt = $this->db->prepare("
            UPDATE blog_users
            SET
                two_factor_enabled = 0,
                two_factor_secret = NULL
            WHERE userId = :userId
            LIMIT 1
        ");


        return $stmt->execute([
            ':userId' => $userId
        ]);
    }


    // ==========================================
    // LOGOUT
    // ==========================================

    public function logout()
    {

        // Clear all session variables

        $_SESSION = array();


        // Remove session cookie

        if (
            ini_get('session.use_cookies')
        ) {

            $params =
                session_get_cookie_params();


            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }


        // Destroy session

        session_destroy();
    }

}

?>