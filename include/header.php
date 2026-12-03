<?php
// header.php the top pf every PHP page contains bootstrap + navigaton bar
// the page sets$pageTitle before including this file

$title = isset($pageTitle)?$pageTitle : "FindIT@SQU";
?>
<!DOCTYPE html>
<html>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> | FindIT@SQU</title>
    <!-- <link rel="stylesheet" href="css/style.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

    <!--Nav -> Logo and Navigation-->
    <nav class="navbar navbar-expand-lg bg-dark sticky-top" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.html">
                <img src="images/logo.png" alt="FindIT@SQU Logo" width="50" height="50" class="rounded">
                <span>FindIT@SQU</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav ms-auto mb-2 mb-xl-0">
                    <li class="nav-item"><a href="index.html" class="nav-link active" aria-current="page">Home</a></li>
                    <li class="nav-item"><a href="brows.html" class="nav-link">Browse and Search Items</a></li>
                    <li class="nav-item"><a href="lost.html" class="nav-link">Lost Items</a></li>
                    <li class="nav-item"><a href="found.html" class="nav-link">Found Items</a></li>
                    <li class="nav-item"><a href="Rprt-lost.html" class="nav-link">Report Lost Item</a></li>
                    <li class="nav-item"><a href="Report-found.html" class="nav-link">Report Found Item</a></li>
                    <li class="nav-item"><a href="item-details.html" class="nav-link">Item Details</a></li>
                    <li class="nav-item"><a href="dashboard.php" class="nav-link">My Dashboard</a></li>
                    <li class="nav-item"><a href="about.html" class="nav-link">About Us</a></li>
                    <li class="nav-item"><a href="contact.html" class="nav-link">Contact Us</a></li>
                    <li class="nav-item"><a href="login.html" class="nav-link">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <main class="flex-grow-1 py-5">