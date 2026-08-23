
<?php

class User
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function is_logged_in()
    {
        return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
    }

    // Create password hash
    public function create_hash($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    // Verify password
    private function verify_hash($password, $hash)
    {
        return password_verify($password, $hash);
    }

    // Get password from database
    private function get_user_hash($username)
    {
        $stmt = $this->db->prepare(
            "SELECT password FROM blog_users WHERE username = :username LIMIT 1"
        );

        $stmt->execute([
            ':username' => $username
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return $row['password'];
        }

        return false;
    }

    // Login
    public function login($username, $password)
    {
        $hash = $this->get_user_hash($username);

        if ($hash === false) {
            return false;
        }

        if (password_verify($password, $hash)) {

            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $username;

            return true;
        }

        return false;
    }

    // Logout
    public function logout()
    {
        $_SESSION = [];

        session_destroy();
    }
}

?>

