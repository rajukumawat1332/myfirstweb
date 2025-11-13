<?php
session_start();
include("header.php");
include("conect.php");

$id = $_GET['id'];
$query = "SELECT * FROM car_detail WHERE car_id='$id'";
$res = mysqli_query($con, $query);
$r1 = mysqli_fetch_array($res);
$price=$r1["price"];
if(isset($_REQUEST["ord"]))
{
    if(isset($_SESSION["custid"]))
    {
        //echo "$price $id";
        $_SESSION["price"]=$price;
        $_SESSION["carid"]=$id;
        header("Location: order_form.php");
    }else{
        //echo "$price $id";
        $_SESSION["price"]=$price;
        $_SESSION["carid"]=$id;
        
        header("Location: login.php");
    }
}
?>





<div class="container">
    <div class="row">
        <div class="col-md-12 text-center mt-5">
            <h2>
                <img src="assets/images/logo3.png" style="width:6%;" alt="CarXpress Logo"/> 
                <span style="
                    font-family: 'Georgia', sans-serif;
                    font-size: 2.5rem;
                    background: linear-gradient(90deg, #c8ca4eb8, #424315b8);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    letter-spacing: 3px;
                    font-weight: bold;
                    margin-bottom: 20px;
                    display: inline-block;
                ">  
                  More details of car
                </span>
            </h2>
        </div>
    </div>

    <?php
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $query = "SELECT * FROM car_detail WHERE car_id='$id'";
        $res = mysqli_query($con, $query);

        if($row = mysqli_fetch_assoc($res)){   // 👈 yaha fetch_assoc use kiya
    ?>
    <div class="row mt-5 align-items-center">
        <!-- Car Image Auto-Slider (3 DB images) -->
        <div class="col-md-7 mb-3">
            <div id="carCarousel" class="carousel slide shadow-lg rounded border" data-ride="carousel" data-interval="2500">
                <div class="carousel-inner">
                    <!-- Image 1 -->
                    <div class="carousel-item active">
                        <img src="<?php echo $row['car_image1']; ?>" class="d-block w-100 img-fluid car-img" alt="<?php echo $row['car_name']; ?>">
                    </div>
                    <!-- Image 2 -->
                    <div class="carousel-item">
                        <img src="<?php echo $row['car_image2']; ?>" class="d-block w-100 img-fluid car-img" alt="Car Image 2">
                    </div>
                    <!-- Image 3 -->
                    <div class="carousel-item">
                        <img src="<?php echo $row['car_image3']; ?>" class="d-block w-100 img-fluid car-img" alt="Car Image 3">
                    </div>
                </div>

                <!-- Prev/Next Controls -->
                <a class="carousel-control-prev" href="#carCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                </a>
                <a class="carousel-control-next" href="#carCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                </a>

                <!-- Indicators -->
                <ol class="carousel-indicators">
                    <li data-target="#carCarousel" data-slide-to="0" class="active"></li>
                    <li data-target="#carCarousel" data-slide-to="1"></li>
                    <li data-target="#carCarousel" data-slide-to="2"></li>
                </ol>
            </div>
        </div>

        <!-- Car Details -->
        <div class="col-md-5">
            <div class="card shadow-lg border-0" style="width:100%;">
                <div class="card-body">
                    <h3 class="card-title text-center text-primary mb-3"><?php echo $row['car_name']; ?></h3>
                    <p class="card-text"><b>Price:</b> 
                        <span style="color:green; font-size:1.4rem;">&#8377; <?php echo $row['price']; ?> /-</span>
                    </p>
                    <p class="card-text"><b>Description:</b></p>
                    <p class="card-text text-muted" style="font-size:1.1rem;">
                        <?php echo $row['description']; ?>
                    </p>

                    <div class="text-center mt-4">
                        <a href="Cars.php" class="btn btn-outline-secondary px-4">⬅ Back to Cars</a>
                        <a href="cars_detail.php?ord=x&id=<?php echo $id; ?>" class="btn btn-success px-4">Buy Now 🚗</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
        } else {
            echo "<h3 class='text-center text-danger mt-5'>Car detail not found.</h3>";
        }
    } else {
        echo "<h3 class='text-center text-warning mt-5'>No car selected.</h3>";
    }
    ?>
</div>

<div class="row">
    <div class="col-md-12 text-center mt-5">
        <img src="assets/images/about2.png" class="img-fluid" alt="CarXpress Banner"/>
    </div>
</div>

<style>
.car-img {
    max-height: 600px;
    object-fit: contain;
    border-radius: 12px;
    background: #f8f9fa;
    padding: 8px;
}
@media(max-width:768px){
    .car-img {
        max-height: 350px;
    }
}
</style>

<?php
include("footer.php");
?>
