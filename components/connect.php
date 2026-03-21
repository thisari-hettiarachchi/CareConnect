<?php
if ($_SERVER['HTTP_HOST'] == 'localhost') {
    // Local database
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "careconnect";
} else {
    // Live database
    $servername = "sql112.infinityfree.com";
    $username   = "if0_41100688";
    $password   = "kU67BhwFVgIbYnB";
    $dbname     = "if0_41100688_careconnect";
}

// MySQLi connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Unique ID function
if (!function_exists('unique_id')) {
    function unique_id() {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
        for ($i = 0; $i < 20; $i++) {
            $randomString .= $chars[rand(0, strlen($chars) - 1)];
        }
        return $randomString;
    }
}
?>
