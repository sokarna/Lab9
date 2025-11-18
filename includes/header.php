<?php
// Start session BEFORE any HTML output
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default title
if (!isset($title)) {
    $title = "Algoma University";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <title><?php echo $title; ?></title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <div class="container-fluid">

        <a class="navbar-brand fs-4" href="index.php">Algoma University</a>

        <!-- Hamburger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Items -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="labsolutions.php">Lab Solutions</a></li>
            </ul>

            <div class="d-flex">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="signupform.php" class="btn btn-info me-2">Sign Up</a>
                    <a href="loginform.php" class="btn btn-info me-2">Login</a>
                <?php else: ?>
                    <a href="logout.php" class="btn btn-info">Logout</a>
                <?php endif; ?>
            </div>

        </div>
    </div>
</nav>
