<?php

ob_start();
session_start();

define('DBHOST', 'localhost');
define('DBUSER', 'root');
define('DBPASS', '');
define('DBNAME', 'cms');

// Database connection
$db = new PDO(
    "mysql:host=" . DBHOST . ";dbname=" . DBNAME,
    DBUSER,
    DBPASS
);

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

date_default_timezone_set('Asia/Karachi');

// Autoload classes
spl_autoload_register(function ($class) {

    $class = strtolower($class);

    $classpath = __DIR__ . '/../classes/class.' . $class . '.php';

    if (file_exists($classpath)) {
        require_once $classpath;
    }

});

// Create User object
$user = new User($db);
include("functions.php")
?>

