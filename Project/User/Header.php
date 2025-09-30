<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
    ?>
    <script>
        
        window.location = "../Guest/Login.php";
    </script>
    <?php
    exit();
}
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="GrooveGate - Book DJs, singers, and live performers for your events.">
    <meta name="keywords" content="GrooveGate, book artists, DJs, singers, bands, events, weddings, parties">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>GrooveGate | Book Artists for Events</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="../Assets/Templates/Main/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="../Assets/Templates/Main/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="../Assets/Templates/Main/css/barfiller.css" type="text/css">
    <link rel="stylesheet" href="../Assets/Templates/Main/css/nowfont.css" type="text/css">
    <link rel="stylesheet" href="../Assets/Templates/Main/css/rockville.css" type="text/css">
    <link rel="stylesheet" href="../Assets/Templates/Main/css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="../Assets/Templates/Main/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="../Assets/Templates/Main/css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="../Assets/Templates/Main/css/style.css" type="text/css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>

</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <header class="header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-2">
                    <div class="header__logo">
                        <a href="Homepage.php"><img src="../Assets/Templates/Main/img/logo.png" alt="GrooveGate"></a>
                    </div>
                </div>
                <div class="col-lg-10 col-md-10">
                    <div class="header__nav">
                        <nav class="header__menu mobile-menu">
                            <ul>
                                <li class="active"><a href="Homepage.php">Home</a></li>
                                <li><a href="ViewArtist.php">Browse Artists</a></li>
                                <li><a href="MyBookings.php">My Bookings</a></li>
                                <li><a href="#">Account</a>
                                    <ul class="dropdown">
                                        <li><a href="Myprofile.php">My Profile</a></li>
                                       
                                        <li><a href="Complaint.php">Complaints</a></li>
                                        <li><a href="Feedback.php">Feedback</a></li>
                                      
                                    </ul>
                                </li>
                                <li><a href="../Guest/Logout.php">Logout</a></li>
                            </ul>
                        </nav>
                      
                    </div>
                </div>
            </div>
            <div id="mobile-menu-wrap"></div>
        </div>
    </header>
    <!-- Header Section End -->