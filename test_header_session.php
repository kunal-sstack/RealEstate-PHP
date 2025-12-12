<?php
session_start();

$_SESSION['uid'] = 999;
$_SESSION['uemail'] = "test@gmail.com";
$_SESSION['utype'] = "agent";

echo "<h3>BEFORE HEADER</h3>";
print_r($_SESSION);

include("include/header.php");

echo "<h3>AFTER HEADER</h3>";
print_r($_SESSION);
?>
