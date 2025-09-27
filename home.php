<?php 
    include 'components/connect.php';

    if (isset($_COOKIE['patient_id'])) {
        $patient_id = $_COOKIE['patient_id'];
    }else{
        $patient_id = '';
    }


?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect - Home Page</title>

        <link rel="stylesheet" type="text/css" href="css/user.css">
        
        <link rel="shortcut icon" href="" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <section class="home">
            <div class="content">
                <h3>Your Health, Our Priority</h3>
                <p>Connecting You to Quality Healthcare Services</p>
                <a href="doctors.php" class="btn">Find a Doctor</a>
            </div>
        </section>

        <script src="js/user.js"></script>
    </body>
</html>