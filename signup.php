<?php
session_start();
include "db/connection.php";   

$firstname  = htmlspecialchars($_POST['firstname']);
$lastname   = htmlspecialchars($_POST['lastname']);
$username   = htmlspecialchars($_POST['username']);
$email      = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$password   = htmlspecialchars($_POST['password']);
$address    = htmlspecialchars($_POST['address']);
$city       = htmlspecialchars($_POST['city']);
$province   = htmlspecialchars($_POST['province']);
$postalcode = htmlspecialchars($_POST['postalcode']);


$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


$sql = "INSERT INTO users 
        (firstname, lastname, username, email, password, address, city, province, postalcode)
        VALUES 
        ('$firstname', '$lastname', '$username', '$email', '$hashedPassword', 
         '$address', '$city', '$province', '$postalcode')";


if (mysqli_query($conn, $sql)) {

    header("Location: welcome.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
