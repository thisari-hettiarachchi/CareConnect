<?php
    include 'connect.php';

    setcookie('admins_id', '', time() -1, '/');
    header('location: ../adminPanel/login.php');

?>