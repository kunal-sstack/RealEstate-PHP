<?php
ob_start();               // prevents header issues
session_start();
include("config.php");
$error = "";
$msg = "";
if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $pass  = trim($_POST['pass']);
    $hash  = sha1($pass);

    if(!empty($email) && !empty($pass))
    {
        $sql = "SELECT * FROM user WHERE uemail='$email' AND upass='$hash'";
        $result = mysqli_query($con, $sql);

        if(!$result){
            die("SQL ERROR: " . mysqli_error($con));
        }

        $row = mysqli_fetch_assoc($result);

        if($row){
            // SET SESSION CORRECTLY
            $_SESSION['uid']    = $row['uid'];
            $_SESSION['uemail'] = $row['uemail'];
            $_SESSION['utype']  = $row['utype'];

            session_write_close();     // ❤️ ensures session is saved

            header("Location: index.php");
            exit();
        }
        else{
            $error = "<p class='alert alert-warning'>Invalid Email or Password!</p>";
        }

    }
    else {
        $error = "<p class='alert alert-warning'>Please fill all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>

<?php echo $error; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Muli:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/login.css">

    <title>Login | Real Estate</title>
</head>

<body>

<div id="page-wrapper">
    <div class="row">
        <!--	Header start  -->
        <?php include("include/header.php"); ?>
        <!--	Header end  -->

        <div class="page-wrappers login-body full-row bg-gray">
            <div class="login-wrapper">
                <div class="container">
                    <div class="loginbox">
                        <div class="login-right">
                            <div class="login-right-wrap">

                                <h1>Login</h1>
                                <p class="account-subtitle">Access to your dashboard</p>

                                <?php echo $error; ?>

                                <form method="post">
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control" placeholder="Your Email*" required>
                                    </div>

                                    <div class="form-group">
                                        <input type="password" name="pass" class="form-control" placeholder="Your Password*" required>
                                    </div>

                                    <button class="btn btn-success btn-block" name="login" type="submit">Login</button>
                                </form>

                                <div class="login-or">
                                    <span class="or-line"></span>
                                    <span class="span-or">or</span>
                                </div>

                                <div class="text-center dont-have">
                                    Don't have an account? <a href="register.php">Register</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer start -->
        <?php include("include/footer.php"); ?>
        <!-- Footer end -->

        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll">
            <i class="fas fa-angle-up"></i>
        </a>
    </div>
</div>

<!-- JS Files -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/custom.js"></script>

</body>
</html>
