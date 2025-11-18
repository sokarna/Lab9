<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: loginform.php");
    exit();
}


$title = "Home";
include "includes/header.php";
?>

<h1 class="text-center mt-5 text-danger">Welcome New Member</h1>

<?php include "includes/footer.php"; ?>
