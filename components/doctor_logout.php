<?php
    include 'connect.php';

    setcookie('doctor_id', '', time() -1, '/');
    header('location: ../doctorPanel/login.php');

?>