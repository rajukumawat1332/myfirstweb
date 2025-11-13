<?php
session_start();
?>
<html>
<head>
    <title>car selling</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <style>
        /* Navbar link styling */
        .navbar-nav .nav-link {
            position: relative;
            color: white !important;  /* text color */
            transition: color 0.3s ease;
        }

        /* underline banane ka style (sirf Registration ke alawa sab par) */
        .navbar-nav .nav-link:not(#navbarDropdown)::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background-color: #ffffff; /* underline ka color */
            transition: width 0.3s ease;
        }

        /* hover hone par underline aaye */
        .navbar-nav .nav-link:not(#navbarDropdown):hover::after {
            width: 100%;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #757575;">
        <a class="navbar-brand" href="#">
            <img src="assets/images/logo2.jpg" style="width:15%;"/> CarXpress
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="index.php">Home </a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="about.php">About </a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="#">Cars </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Registration
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="supplier_registration.php">Supplier Registration</a>
                        <a class="dropdown-item" href="customer_registration.php">Customer Registration</a>
                    </div>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="login.php">Login </a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="contect.php">Contact </a>
                </li>
            </ul>
        </div>
    </nav>
</body>
</html>