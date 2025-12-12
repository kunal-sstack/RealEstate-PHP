<?php
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Meta Tags -->
    <meta name="description" content="Real Estate PHP">
    <meta name="keywords" content="real estate, property sale, purchase, lease, consultancy">
    <meta name="author" content="Unicoder">
    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

    <!-- Css Link -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
    <link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="css/layerslider.css">
    <link rel="stylesheet" type="text/css" href="css/color.css" id="color-change">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <!-- Title -->
    <title>About Us | Real Estate</title>
</head>
<body>

<div id="page-wrapper">
    <div class="row">

        <?php include("include/header.php");?>

        <!-- About Section -->
        <div class="full-row">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-lg-12">
                        <h3 class="double-down-line-left text-secondary position-relative pb-4 mb-4">
                            About Our Company
                        </h3>
                    </div>
                </div>

                <div class="row about-company">
                    <div class="col-md-12 col-lg-7">
                        <div class="about-content">
                            <p>Welcome to <b>Murrugan Realty</b> — your trusted partner in the real estate industry.
                                We specialize in delivering professional, transparent, and result-driven real estate solutions
                                for individuals, investors, builders, and corporate clients.</p>

                            <p>Our services cover the complete real estate spectrum:</p>
                            <ul>
                                <li>✔️ SALE & PURCHASE of Residential & Commercial Properties</li>
                                <li>✔️ LEASE & RENTAL Services</li>
                                <li>✔️ PROJECT COLLABORATIONS</li>
                                <li>✔️ PROPERTY MANAGEMENT</li>
                                <li>✔️ FINANCIAL ASSISTANCE & LOAN SUPPORT</li>
                                <li>✔️ LIASIONING WORK with Government Authorities</li>
                                <li>✔️ INVESTMENT & LEGAL CONSULTANCY</li>
                            </ul>

                            <p>Our mission is simple — to provide a seamless, secure, and profitable real estate experience.
                                We believe in strong client relationships, ethical business practices, and modern real estate technologies.</p>

                            <p><b>Whether you’re looking to buy, sell, lease, invest, or collaborate — we are here to guide you at every step.</b></p>

                            <p class="mt-3"><b>📞 Get in touch today and let’s build something valuable together.</b></p>
                        </div>
                    </div>

                    <div class="col-md-12 col-lg-5 mt-5">
<!--                        <div class="about-img">-->
<!--                            <img src="logo/restatelg_white.png" height="100px" width="70px" alt="about image" class="img-fluid rounded">-->
<!--                        </div>-->
                    </div>
                </div>
            </div>
        </div>

        <?php include("include/footer.php");?>

        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a>
    </div>
</div>

<!-- JS Links -->
<script src="js/jquery.min.js"></script>
<script src="js/greensock.js"></script>
<script src="js/layerslider.transitions.js"></script>
<script src="js/layerslider.kreaturamedia.jquery.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.slider.js"></script>
<script src="js/wow.js"></script>
<script src="js/jquery.cookie.js"></script>
<script src="js/custom.js"></script>

</body>
</html>
