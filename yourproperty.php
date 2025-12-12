<?php
session_start();
include("config.php");

if (!isset($_SESSION['uemail'])) {
    header("location:login.php");
    exit();
}

$user_id = $_SESSION['uid'];  // USER ID

$query = mysqli_query($con, "SELECT * FROM property WHERE uid = '$user_id'");
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Your Properties</title>
        <link rel="stylesheet" href="css/bootstrap.min.css">
    </head>
    <body>

    <?php include("include/header.php"); ?>

    <div class="container mt-5">
        <h2>Your Listed Properties</h2>
        <hr>

        <div class="row">
            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="admin/property/<?php echo $row['pimage']; ?>" class="card-img-top" height="200">

                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row['title']; ?></h5>
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo $row['location']; ?></p>

                            <a href="propertydetail.php?pid=<?php echo $row['pid']; ?>" class="btn btn-success">View Details</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    </body>
    </html>
<?php
