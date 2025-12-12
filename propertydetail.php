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
    <meta name="author" content="Unicoder">
    <link rel="shortcut icon" href="images/favicon.ico">

    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <title>Real Estate PHP</title>
</head>
<body>

<div id="page-wrapper">
    <div class="row">

        <?php include("include/header.php"); ?>

        <div class="banner-full-row page-banner" style="background-image:url('images/breadcromb.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="page-name text-white text-uppercase"><b>Property Detail</b></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="full-row">
            <div class="container">
                <div class="row">

                    <?php
                    $id = $_REQUEST['pid'];
                    $query = mysqli_query($con, "SELECT property.*, user.* FROM property, user WHERE property.uid=user.uid AND pid='$id'");
                    while ($row = mysqli_fetch_assoc($query)) {
                        ?>

                        <div class="col-lg-8">

                            <div class="row">
                                <div class="col-md-12">
                                    <div id="propertyCarousel" class="carousel slide" data-ride="carousel">

                                        <div class="carousel-inner">
                                            <?php
                                            $images = array_filter([
                                                    $row['pimage'],
                                                    $row['pimage1'],
                                                    $row['pimage2'],
                                                    $row['pimage3'],
                                                    $row['pimage4']
                                            ]);

                                            $active = "active";
                                            foreach ($images as $img) {
                                                echo '
                                            <div class="carousel-item '.$active.'">
                                                <img src="admin/property/'.$img.'" class="d-block w-100" 
                                                     style="max-height: 550px; object-fit: cover;" alt="Property Image">
                                            </div>';
                                                $active = ""; // Only first image will be active
                                            }
                                            ?>
                                        </div>

                                        <a class="carousel-control-prev" href="#propertyCarousel" role="button" data-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </a>
                                        <a class="carousel-control-next" href="#propertyCarousel" role="button" data-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </a>
                                    </div>

                                    <div class="row mt-3">
                                        <?php foreach ($images as $img) { ?>
                                            <div class="col-3">
                                                <img src="admin/property/<?php echo $img; ?>" class="img-thumbnail"
                                                     style="height:80px; object-fit:cover; cursor:pointer;"
                                                     onclick="document.querySelector('#propertyCarousel .carousel-item.active img').src=this.src;">
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="bg-success px-3 py-2 rounded text-white">For <?php echo $row['stype']; ?></div>
                                    <h5 class="mt-2 text-secondary"><?php echo $row['title']; ?></h5>
                                    <span><i class="fas fa-map-marker-alt text-success"></i> <?php echo $row['location']; ?></span>
                                </div>
                                <div class="col-md-6 text-md-right">
                                    <h5 class="text-success">$<?php echo $row['price']; ?></h5>
                                    <div>Price</div>
                                </div>
                            </div>

                            <div class="property-details">
                                <div class="bg-gray px-4 pt-4 w-100">
                                    <ul>
                                        <li><span><?php echo $row['size']; ?></span> Sqft</li>
                                        <li><span><?php echo $row['bedroom']; ?></span> Bedroom</li>
                                        <li><span><?php echo $row['bathroom']; ?></span> Bathroom</li>
                                        <li><span><?php echo $row['balcony']; ?></span> Balcony</li>
                                        <li><span><?php echo $row['hall']; ?></span> Hall</li>
                                        <li><span><?php echo $row['kitchen']; ?></span> Kitchen</li>
                                    </ul>
                                </div>

                                <h4 class="text-secondary my-4">Description</h4>
                                <p><?php echo $row['pcontent']; ?></p>

                                <h5 class="mt-5 mb-4 text-secondary">Property Summary</h5>
                                <table class="table-striped w-100">
                                    <tbody>
                                    <tr>
                                        <td>BHK:</td> <td><?php echo $row['bhk']; ?></td>
                                        <td>Type:</td> <td><?php echo $row['type']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Floor:</td> <td><?php echo $row['floor']; ?></td>
                                        <td>Total Floors:</td> <td><?php echo $row['totalfloor']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>City:</td> <td><?php echo $row['city']; ?></td>
                                        <td>State:</td> <td><?php echo $row['state']; ?></td>
                                    </tr>
                                    </tbody>
                                </table>

                                <h5 class="mt-5 mb-4 text-secondary">Features</h5>
                                <div><?php echo $row['feature']; ?></div>

                                <h5 class="mt-5 mb-4 text-secondary">Floor Plan</h5>
                                <?php if (!empty($row['video'])): ?>
                                    <h4 class="text-secondary mt-5">Walkthrough Video</h4>

                                    <div class="embed-responsive embed-responsive-16by9 mt-3 mb-5">
                                        <video class="embed-responsive-item" controls>
                                            <source src="admin/property/<?php echo $row['video']; ?>" type="video/mp4">
                                            Your browser does not support HTML video.
                                        </video>
                                    </div>
                                <?php endif; ?>


                                <img src="admin/property/<?php echo $row['mapimage']; ?>" class="img-fluid" alt="Not Available">

                                <h5 class="mt-5 mb-4 text-secondary">Contact Us</h5>
                                <div class="row">
                                    <?php //echo $row['uimage']; ?><div class="col-sm-8">
                                        <h6 class="text-success"><?php echo "Shiv Shankar Sharma" ?></h6>
                                        <ul>
                                            <li><?php echo "+91 98115 50675" ?></li>
                                            <li><?php echo "murruganrealty@gmail.com" ?></li>
                                        </ul>
                                    </div>
                                </div>

                            </div>

                        </div>

                    <?php } ?>


                </div>
            </div>
        </div>

        <?php include("include/footer.php"); ?>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

</body>
</html>