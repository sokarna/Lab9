<?php
session_start();
include "db/connection.php";   // your DB connection file

// Get all user inputs and sanitize them
$firstname  = htmlspecialchars($_POST['firstname']);
$lastname   = htmlspecialchars($_POST['lastname']);
$username   = htmlspecialchars($_POST['username']);
$email      = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$password   = htmlspecialchars($_POST['password']);
$address    = htmlspecialchars($_POST['address']);
$city       = htmlspecialchars($_POST['city']);
$province   = htmlspecialchars($_POST['province']);
$postalcode = htmlspecialchars($_POST['postalcode']);

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// SQL INSERT Statement
$sql = "INSERT INTO users 
        (firstname, lastname, username, email, password, address, city, province, postalcode)
        VALUES 
        ('$firstname', '$lastname', '$username', '$email', '$hashedPassword', 
         '$address', '$city', '$province', '$postalcode')";

// Execute query
if (mysqli_query($conn, $sql)) {
    // Redirect to welcome.php
    header("Location: welcome.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
