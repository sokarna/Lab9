<?php

session_start();

// Connect to database
require_once "db/connection.php";

// 1. GET EMAIL + PASSWORD FROM FORM
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// 2. REMOVE SPECIAL CHARACTERS (sanitize)
$email    = filter_var($email, FILTER_SANITIZE_EMAIL);
$password = filter_var($password, FILTER_SANITIZE_STRING);

// 3. CHECK IF USER EXISTS
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);
    $dbpassword = $row['password'];   // stored hashed password

    // 4. VERIFY PASSWORD
    if (password_verify($password, $dbpassword)) {
    $_SESSION['username'] = $email; // or username
    header("Location: welcome.php");
    exit();
}


} else {
    echo "bad password"; // email not found
}

?>
<?php
// Connect to database
require_once "db/connection.php";

// 1. GET EMAIL + PASSWORD FROM FORM
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// 2. REMOVE SPECIAL CHARACTERS (sanitize)
$email    = filter_var($email, FILTER_SANITIZE_EMAIL);
$password = filter_var($password, FILTER_SANITIZE_STRING);

// 3. CHECK IF USER EXISTS
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);
    $dbpassword = $row['password'];   // stored hashed password

    // 4. VERIFY PASSWORD
    if (password_verify($password, $dbpassword)) {
        echo "good password";
        // Later you can redirect:
        // header("Location: welcome.php");
    } else {
        echo "bad password";
    }

} else {
    echo "bad password"; // email not found
}

?>
