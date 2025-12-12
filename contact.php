<?php
include("config.php");
$error = "";
$msg = "";

if (isset($_POST['send'])) {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if (!empty($name) && !empty($email) && !empty($phone) && !empty($subject) && !empty($message)) {

        $sql = "INSERT INTO contact (name, email, phone, subject, message) 
                VALUES ('$name','$email','$phone','$subject','$message')";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $msg = "<p class='alert alert-success'>Message Sent Successfully! Our team will contact you soon.</p>";
        } else {
            $error = "<p class='alert alert-warning'>Message could not be sent. Please try again later.</p>";
        }
    } else {
        $error = "<p class='alert alert-warning'>Please fill all the required fields.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Contact Us | Real Estate</title>
    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Muli:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">

</head>
<body>

<div id="page-wrapper">
    <div class="row">
        <?php include("include/header.php");?>

        <!-- Contact Section -->
        <div class="full-row">
            <div class="container">
                <div class="row">

                    <!-- Left – Contact Details -->
                    <div class="col-lg-4 mb-5 bg-secondary text-white p-4 rounded">
                        <h3 class="mb-4 mt-2">Get In Touch</h3>
                        <p>Have questions about buying, selling, leasing, or collaboration?
                            Reach out to us — our team is ready to assist you.</p>

                        <ul class="mt-4">
                            <li class="d-flex mb-3">
                                <i class="fas fa-map-marker-alt mr-2 mt-1"></i>
                                <div>
                                    <strong>Office Address</strong><br>
                                    RR-1, Mianwali Nagar, New Delhi
                                </div>
                            </li>
                            <li class="d-flex mb-3">
                                <i class="fas fa-phone-alt mr-2 mt-1"></i>
                                <div>
                                    <strong>Call Us</strong><br>
                                    +91 9205005675
                                </div>
                            </li>
                            <li class="d-flex mb-3">
                                <i class="fas fa-envelope mr-2 mt-1"></i>
                                <div>
                                    <strong>Email</strong><br>
                                    ontariolearninghub@gmail.com
                                </div>
                            </li>
                        </ul>

                        <div class="mt-4">
                            <span class="d-block">Follow Us:</span>
                            <a href="#" target="_blank" class="text-white mr-2"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" target="_blank" class="text-white mr-2"><i class="fab fa-instagram"></i></a>
                            <a href="#" target="_blank" class="text-white mr-2"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>

                    <!-- Right – Contact Form -->
                    <div class="col-md-12 col-lg-7">
                        <h2 class="text-secondary double-down-line text-center mb-5">Send Us a Message</h2>
                        <?php echo $msg; ?> <?php echo $error; ?>

                        <form action="#" method="post">
                            <div class="row">
                                <div class="form-group col-lg-6 mb-3">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name*" required>
                                </div>
                                <div class="form-group col-lg-6 mb-3">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address*" required>
                                </div>
                                <div class="form-group col-lg-6 mb-3">
                                    <input type="text" name="phone" class="form-control" placeholder="Phone Number*" maxlength="10" required>
                                </div>
                                <div class="form-group col-lg-6 mb-3">
                                    <input type="text" name="subject" class="form-control" placeholder="Subject*" required>
                                </div>
                                <div class="col-lg-12 mb-3">
                                    <textarea name="message" class="form-control" rows="5" placeholder="Type your message..." required></textarea>
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" name="send" class="btn btn-success w-100">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- Google Map -->
        <div class="container mb-4">
            <div class="row">
                <div class="col-12">
                    <div class="map-responsive">
                        <iframe src="https://www.google.com/maps?q=Mianwali%20Nagar,%20New%20Delhi&output=embed"
                                width="100%" height="400" style="border:0;" allowfullscreen loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>

        <?php include("include/footer.php");?>

        <a href="#" class="bg-secondary text-white" id="scroll"><i class="fas fa-angle-up"></i></a>
    </div>
</div>

<!-- Scripts -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/wow.js"></script>
<script src="js/custom.js"></script>

</body>
</html>
