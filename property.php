<?php
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="Real Estate PHP">
    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
    <link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="css/layerslider.css">
    <link rel="stylesheet" type="text/css" href="css/color.css" id="color-change">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <title>Real Estate PHP</title>
</head>
<body>

<div id="page-wrapper">
    <div class="row">
        <!-- HEADER -->
        <?php include("include/header.php"); ?>

        <!-- PROPERTY GRID SECTION -->
        <div class="full-row">
            <div class="container">
                <div class="row">

                    <!-- LEFT → PROPERTY LISTING -->
                    <div class="col-lg-8">
                        <div class="row">

                            <?php
                            $query = mysqli_query($con,
                                    "SELECT property.*, user.uname,user.utype 
                             FROM property, user 
                             WHERE property.uid = user.uid"
                            );
                            while($row = mysqli_fetch_assoc($query)) {

                                // Collect ALL images
                                $images = array_filter([
                                        $row['pimage'],
                                        $row['pimage1'],
                                        $row['pimage2'],
                                        $row['pimage3'],
                                        $row['pimage4']
                                ]);

                                // Fallback if no image
                                if (empty($images)) {
                                    $images[] = "default.jpg";
                                }
                                $mainImage = reset($images);
                                ?>

                                <div class="col-md-6">
                                    <div class="featured-thumb hover-zoomer mb-4">
                                        <div class="overlay-black overflow-hidden position-relative">

                                            <!-- MAIN IMAGE -->
                                            <a href="propertydetail.php?pid=<?php echo $row['pid']; ?>">
                                                <img src="admin/property/<?php echo $mainImage; ?>"
                                                     alt="Property" class="img-fluid mb-2">
                                            </a>

                                            <!-- STATUS / PRICE -->
                                            <div class="sale bg-success text-white">For <?php echo $row['stype']; ?></div>
                                            <div class="price text-primary text-capitalize">
                                                $<?php echo $row['price']; ?> |
                                                <span class="text-white"><?php echo $row['size']; ?> Sqft</span>
                                            </div>
                                        </div>

                                        <!-- LISTING DETAILS -->
                                        <div class="featured-thumb-data shadow-one">
                                            <div class="p-4">
                                                <h5 class="text-secondary hover-text-success text-capitalize">
                                                    <a href="propertydetail.php?pid=<?php echo $row['pid']; ?>">
                                                        <?php echo $row['title']; ?>
                                                    </a>
                                                </h5>
                                                <span class="location text-capitalize">
                                                <i class="fas fa-map-marker-alt text-success"></i>
                                                <?php echo $row['location']; ?>
                                            </span>
                                            </div>

                                            <div class="px-4 pb-4 d-inline-block w-100">
                                                <div class="float-left"><i class="fas fa-user text-success mr-1"></i>By : <?php echo $row['uname']; ?></div>
                                                <div class="float-right"><i class="far fa-calendar-alt text-success mr-1"></i> <?php echo date('d-m-Y', strtotime($row['date'])); ?></div>
                                            </div>

                                            <!-- IMAGE GALLERY (THUMBNAILS) -->
                                            <div class="d-flex flex-wrap p-2">
                                                <?php foreach ($images as $img): ?>
                                                    <a href="propertydetail.php?pid=<?php echo $row['pid']; ?>">
                                                        <img src="admin/property/<?php echo $img; ?>"
                                                             class="img-thumbnail mr-1 mb-1"
                                                             style="width:65px; height:65px; object-fit:cover;">
                                                    </a>
                                                <?php endforeach; ?>
                                            </div>

                                            <!-- VIEW BUTTON -->
                                            <div class="text-center pb-3">
                                                <a href="propertydetail.php?pid=<?php echo $row['pid']; ?>" class="btn btn-success btn-sm">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php } ?>
                        </div>
                    </div>

                    <!-- SIDEBAR -->
                    <div class="col-lg-4">
                        <div class="sidebar-widget">
                            <h4 class="double-down-line-left text-secondary position-relative pb-4 my-4">Instalment Calculator</h4>
                            <form class="d-inline-block w-100" action="calc.php" method="post">
                                <div class="input-group mb-2"><span class="input-group-text">$</span><input type="text" class="form-control" name="amount" placeholder="Price"></div>
                                <div class="input-group mb-2"><span class="input-group-text"><i class="far fa-calendar-alt"></i></span><input type="text" class="form-control" name="month" placeholder="Duration"></div>
                                <div class="input-group mb-2"><span class="input-group-text">%</span><input type="text" class="form-control" name="interest" placeholder="Interest Rate"></div>
                                <button type="submit" name="calc" class="btn btn-danger mt-4">Calculate</button>
                            </form>
                        </div>

                        <!-- FEATURED PROPERTIES -->
                        <h4 class="double-down-line-left text-secondary position-relative pb-4 mb-4 mt-5">Featured Property</h4>
                        <ul class="property_list_widget">
                            <?php
                            $query = mysqli_query($con, "SELECT * FROM property WHERE isFeatured = 1 ORDER BY date DESC LIMIT 3");
                            while ($row = mysqli_fetch_assoc($query)) {
                                ?>
                                <li>
                                    <img src="admin/property/<?php echo $row['pimage']; ?>" alt="">
                                    <h6><a href="propertydetail.php?pid=<?php echo $row['pid']; ?>"><?php echo $row['title']; ?></a></h6>
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo $row['location']; ?></span>
                                </li>
                            <?php } ?>
                        </ul>

                        <!-- RECENT -->
                        <div class="sidebar-widget mt-5">
                            <h4 class="double-down-line-left text-secondary position-relative pb-4 mb-4">Recently Added</h4>
                            <ul class="property_list_widget">
                                <?php
                                $query = mysqli_query($con, "SELECT * FROM property ORDER BY date DESC LIMIT 6");
                                while ($row = mysqli_fetch_assoc($query)) {
                                    ?>
                                    <li>
                                        <img src="admin/property/<?php echo $row['pimage']; ?>" alt="">
                                        <h6><a href="propertydetail.php?pid=<?php echo $row['pid']; ?>"><?php echo $row['title']; ?></a></h6>
                                        <span><i class="fas fa-map-marker-alt"></i> <?php echo $row['location']; ?></span>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <?php include("include/footer.php"); ?>
        <a href="#" id="scroll"><i class="fas fa-angle-up"></i></a>
    </div>
</div>

<!-- JS -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/custom.js"></script>

</body>
</html>
