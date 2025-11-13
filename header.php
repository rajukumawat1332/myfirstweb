<?php
session_start();
?>
<html>
<head>
    <title>Car Selling</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{
            background-image: url('assets/images/bgcar3.jpg') !important;
            background-size: cover;
        }
        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .navbar-brand img {
            width: 40px;
            height: auto;
            margin-right: 8px;
            border-radius: 5px;
        }

        /* Button style for Cars & Login */
        .nav-btn {
            background: #bccfc3;
            color: #333 !important;
            padding: 6px 15px;
            border-radius: 20px;
            transition: 0.3s;
            margin-left: 8px;
        }
        .nav-btn:hover {
            background: #a9b8ad;
            color: white !important;
        }

        /* Offcanvas Menu */
        .offcanvas-menu {
            position: fixed;
            top: 0;
            right: -250px;
            width: 250px;
            height: 100%;
            background-color: #757575;
            color: white;
            transition: right 0.3s ease;
            padding-top: 60px;
            z-index: 1050;
        }

        .offcanvas-menu.active {
            right: 0;
        }

        .offcanvas-menu a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }

        .offcanvas-menu a:hover {
            background-color: #606060;
        }

        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-dark d-flex justify-content-between" style="background-color: #757575;">
        <a class="navbar-brand" href="#">
            <img src="assets/images/logo2.jpg" style="width:15%;"/> CarXpress
        </a>

        <!-- Right side (Cars & Login buttons + Hamburger) -->
        <div class="d-flex align-items-center">
            <a class="nav-link nav-btn" href="Cars.php"><i class="fa-solid fa-car"></i> Cars</a>
            <?php  
            if(isset($_SESSION["custid"]))
                {
                    ?>
                     <a class="nav-link nav-btn" href="cust_view_orders.php"> View Orders</a>
                     <a class="nav-link nav-btn" href="logout.php"><i class="fa-solid fa-right-to-bracket"></i> Logout</a>        
                    <?php
                }else{
                    ?>
            <a class="nav-link nav-btn" href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
            <?php
                }
            ?>
            <button class="navbar-toggler ml-2" type="button" id="menuBtn">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <!-- Offcanvas Hamburger Menu -->
    <div class="offcanvas-menu" id="offcanvasMenu">
        <span class="close-btn" id="closeBtn">&times;</span>
        <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
        <a href="about.php"><i class="fa-solid fa-circle-info"></i> About</a>
        <a href="supplier_registration.php"><i class="fa-solid fa-user-tie"></i> Supplier Registration</a>
        <a href="customer_registration.php"><i class="fa-solid fa-users"></i> Customer Registration</a>
        <a href="contect.php"><i class="fa-solid fa-envelope"></i> Contact</a>
    </div>

    <script>
        const menuBtn = document.getElementById("menuBtn");
        const closeBtn = document.getElementById("closeBtn");
        const offcanvasMenu = document.getElementById("offcanvasMenu");

        menuBtn.addEventListener("click", () => {
            offcanvasMenu.classList.add("active");
        });

        closeBtn.addEventListener("click", () => {
            offcanvasMenu.classList.remove("active");
        });
    </script>
</body>
</html>
