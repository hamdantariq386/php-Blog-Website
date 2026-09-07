<?php

ob_start();
session_start();

/* ==========================================
   DATABASE CONFIGURATION
   ========================================== */

define('DBHOST', 'localhost');
define('DBUSER', 'root');
define('DBPASS', '');
define('DBNAME', 'cms');

/* ==========================================
   WEBSITE CONFIGURATION
   ========================================== */

define('SITE_URL', 'http://localhost/blog');

/* ==========================================
   SMTP EMAIL CONFIGURATION
   ========================================== */

define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);

define('MAIL_USERNAME', 'ch.hamdantariq786@gmail.com');
define('MAIL_PASSWORD', 'wcwqzffpymtbmzky');

define('MAIL_FROM', 'ch.hamdantariq786@gmail.com');
define('MAIL_FROM_NAME', 'Smarter Blog');


/* ==========================================
   DATABASE CONNECTION
   ========================================== */

$db = new PDO(
    "mysql:host=" . DBHOST . ";dbname=" . DBNAME . ";charset=utf8mb4",
    DBUSER,
    DBPASS
);

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


/* ==========================================
   TIMEZONE
   ========================================== */

date_default_timezone_set('Asia/Karachi');


/* ==========================================
   AUTOLOAD CLASSES
   ========================================== */

spl_autoload_register(function ($class) {

    $class = strtolower($class);

    $classpath = __DIR__ . '/../classes/class.' . $class . '.php';

    if (file_exists($classpath)) {
        require_once $classpath;
    }

});


/* ==========================================
   USER CLASS
   ========================================== */

$user = new User($db);


/* ==========================================
   FUNCTIONS
   ========================================== */

include("functions.php");


/* ==========================================
   MAILER
   ========================================== */

require_once __DIR__ . '/mailer.php';

?>