<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['arid']) || empty($_SESSION['arid'])) {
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
                                <li><a href="ViewBookings.php">View Bookings</a></li>
                                <li><a href="AddPackage.php">Add Package</a></li>
                                <li><a href="Gallery.php">Gallery</a></li>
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

    <!-- Hero Section Begin -->
    <section class="hero spad set-bg" data-setbg="../Assets/Templates/Main/img/hero-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="hero__text">
                        <span>Book top performers</span>
                        <h1>GrooveGate</h1>
                        <p>Find and book DJs, singers, bands, and entertainers for weddings, parties,
                            corporate events, and more.</p>
                        <a href="User/ViewArtist.php" class="primary-btn">Browse Artists</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="linear__icon">
            <i class="fa fa-angle-double-down"></i>
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Categories Section Begin -->
    <section class="event spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Popular Categories</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="event__slider owl-carousel">
                    <div class="col-lg-4">
                        <div class="event__item">
                            <div class="event__item__pic set-bg"
                                data-setbg="../Assets/Templates/Main/img/events/event-1.jpg">
                                <div class="tag-date">
                                    <span>Dec 15, 2019</span>
                                </div>
                            </div>
                            <div class="event__item__text">
                                <h4>Wedding & Receptions</h4>
                                <p><i class="fa fa-music"></i> DJs, Live Bands, MCs</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="event__item">
                            <div class="event__item__pic set-bg"
                                data-setbg="../Assets/Templates/Main/img/events/event-2.jpg">
                                <div class="tag-date">
                                    <span>Dec 15, 2019</span>
                                </div>
                            </div>
                            <div class="event__item__text">
                                <h4>Corporate Events</h4>
                                <p><i class="fa fa-briefcase"></i> Conferences, Launches</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="event__item">
                            <div class="event__item__pic set-bg"
                                data-setbg="../Assets/Templates/Main/img/events/event-3.jpg">
                                <div class="tag-date">
                                    <span>Dec 15, 2019</span>
                                </div>
                            </div>
                            <div class="event__item__text">
                                <h4>Parties & Clubs</h4>
                                <p><i class="fa fa-glass"></i> Birthdays, Nightlife</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="event__item">
                            <div class="event__item__pic set-bg"
                                data-setbg="../Assets/Templates/Main/img/events/event-2.jpg">
                                <div class="tag-date">
                                    <span>Dec 15, 2019</span>
                                </div>
                            </div>
                            <div class="event__item__text">
                                <h4>Cultural & Community</h4>
                                <p><i class="fa fa-users"></i> Festivals, Socials</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Categories Section End -->

    <!-- About Section Begin -->
    <section class="about spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about__pic">
                        <img src="../Assets/Templates/Main/img/about/about.png" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about__text">
                        <div class="section-title">
                            <h2>About GrooveGate</h2>
                            <h1>Hire artists with confidence</h1>
                        </div>
                        <p>GrooveGate connects event organizers with verified DJs, singers, and performers. Browse
                            profiles, compare packages and reviews, and book securely in minutes.</p>
                        <a href="Guest/Login.php" class="primary-btn">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Section End -->

    <!-- Services Section Begin -->
    <section class="services">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 p-0">
                    <div class="services__left set-bg"
                        data-setbg="../Assets/Templates/Main/img/services/service-left.jpg">
                        <a href="https://www.youtube.com/watch?v=JGwWNGJdvx8" class="play-btn video-popup"><i
                                class="fa fa-play"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 p-0">
                    <div class="row services__list">
                        <div class="col-lg-6 p-0 order-lg-1 col-md-6 order-md-1">
                            <div class="service__item deep-bg">
                                <img src="../Assets/Templates/Main/img/services/service-1.png" alt="">
                                <h4>Weddings</h4>
                                <p>Book DJs, bands, and vocalists to make your big day unforgettable.</p>
                            </div>
                        </div>
                        <div class="col-lg-6 p-0 order-lg-2 col-md-6 order-md-2">
                            <div class="service__item">
                                <img src="../Assets/Templates/Main/img/services/service-2.png" alt="">
                                <h4>Clubs & Bars</h4>
                                <p>Find trending DJs and artists to light up your venue.</p>
                            </div>
                        </div>
                        <div class="col-lg-6 p-0 order-lg-4 col-md-6 order-md-4">
                            <div class="service__item deep-bg">
                                <img src="../Assets/Templates/Main/img/services/service-4.png" alt="">
                                <h4>Private Parties</h4>
                                <p>From birthdays to anniversaries, get the perfect vibe.</p>
                            </div>
                        </div>
                        <div class="col-lg-6 p-0 order-lg-3 col-md-6 order-md-3">
                            <div class="service__item">
                                <img src="../Assets/Templates/Main/img/services/service-3.png" alt="">
                                <h4>Corporate Events</h4>
                                <p>Professional performers for conferences, launches, and meetups.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section End -->


    <!-- Layout Clearfix to prevent overlap -->
    <div style="clear: both;"></div>
    <!-- Footer Section Begin -->
    <footer class="footer spad set-bg" data-setbg="../Assets/Templates/Main/img/footer-bg.png"
        style="position: relative; clear: both;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="footer__address">
                        <ul>
                            <li>
                                <i class="fa fa-phone"></i>
                                <p>Phone</p>
                                <h6>1-677-124-44227</h6>
                            </li>
                            <li>
                                <i class="fa fa-envelope"></i>
                                <p>Email</p>
                                <h6>support@groovegate.example</h6>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="footer__social">
                        <h2>GrooveGate</h2>
                        <div class="footer__social__links">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa fa-dribbble"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="footer__newslatter">
                        <h4>Stay with us</h4>
                        <form action="#">
                            <input type="text" placeholder="Email">
                            <button type="submit"><i class="fa fa-send-o"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
            <div class="footer__copyright__text">
                <p>Copyright &copy;
                    <script>document.write(new Date().getFullYear());</script> All rights reserved | This template is
                    made with <i class="fa fa-heart" aria-hidden="true"></i> by <a href="https://colorlib.com"
                        target="_blank">Colorlib</a>
                </p>
            </div>
            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="../Assets/Templates/Main/js/jquery-3.3.1.min.js"></script>
    <script src="../Assets/Templates/Main/js/bootstrap.min.js"></script>
    <script src="../Assets/Templates/Main/js/jquery.magnific-popup.min.js"></script>
    <script src="../Assets/Templates/Main/js/jquery.nicescroll.min.js"></script>
    <script src="../Assets/Templates/Main/js/jquery.barfiller.js"></script>
    <script src="../Assets/Templates/Main/js/jquery.countdown.min.js"></script>
    <script src="../Assets/Templates/Main/js/jquery.slicknav.js"></script>
    <script src="../Assets/Templates/Main/js/owl.carousel.min.js"></script>
    <script src="../Assets/Templates/Main/js/main.js"></script>

    <!-- Music Plugin -->
    <script src="../Assets/Templates/Main/js/jquery.jplayer.min.js"></script>
    <script src="../Assets/Templates/Main/js/jplayerInit.js"></script>
</body>

</html>