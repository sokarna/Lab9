<?php
session_start();
require_once "db/connection.php";

$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$email    = filter_var($email, FILTER_SANITIZE_EMAIL);
$password = filter_var($password, FILTER_SANITIZE_STRING);

$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {

        $_SESSION['user_id'] = $row['id'];  
        $_SESSION['username'] = $row['firstname']; 
        header("Location: welcome.php");
        exit();
    } else {
        echo "Incorrect password";
    }

} else {
    echo "Account not found";
}
?>
