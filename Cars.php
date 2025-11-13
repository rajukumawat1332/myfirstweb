<?php
include("header.php");
include("conect.php");
?>

<style>
/* 🔹 General Styling */
body {
    font-family: 'Poppins', sans-serif;
    background: white;
    margin: 0;
    padding: 0;
}

/* 🔹 Title Styling */
h2 span {
    background: linear-gradient(90deg, #c8ca4eb8, #424315b8);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    letter-spacing: 3px;
    font-weight: bold;
    display: inline-block;
}

/* 🔹 Hamburger Menu */
.sidebar {
    height: 100%;
    width: 0;
    position: fixed;
    z-index: 1050;
    top: 0;
    left: 0;
    background: #2a1e0cc2;
    overflow-x: hidden;
    transition: 0.4s;
    padding-top: 60px;
}
.sidebar a {
    padding: 12px 30px;
    text-decoration: none;
    font-size: 18px;
    color: #f1f1f1;
    display: block;
    transition: 0.3s;
}
.sidebar a:hover {
    background: #30d0bd87;
    color: #2a1e0cc2;
}
.sidebar .closebtn {
    position: absolute;
    top: 15px;
    right: 25px;
    font-size: 35px;
    color: #fff;
}

/* 🔹 Hamburger Button */
.openbtn {
    font-size: 20px;
    cursor: pointer;
    background-color: #2a1e0cc2;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 8px;
    transition: 0.3s;
}
.openbtn:hover {
    background: #30d0bd87;
    color: #000;
}

/* 🔹 Car Cards */
.card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    transition: transform .3s ease, box-shadow .3s ease;
}
.card:hover {
    transform: translateY(-10px);
    box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
}
.card-img-top {
    height: 220px;
    object-fit: cover;
    transition: transform .4s ease;
}
.card:hover .card-img-top {
    transform: scale(1.1);
}
.card-title {
    font-size: 1.3rem;
    font-weight: 600;
}
.card-text {
    font-size: 1.1rem;
    color: #444;
}
</style>

<div class="container">
    <div class="row">
        <div class="col-md-12 text-center mt-5">
            <h2>
                <img src="assets/images/logo3.png" style="width:6%;"/> 
                <span>Cars</span>
            </h2>
        </div>
    </div>

    <!-- 🔹 Hamburger Button -->
    <div class="mt-3">
        <button class="openbtn" onclick="openNav()">☰ Car Categories</button>
    </div>

    <!-- 🔹 Sidebar for Categories -->
    <div id="mySidebar" class="sidebar">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <?php
        $res1 = mysqli_query($con,"select * from car_category");
        while($r1 = mysqli_fetch_array($res1)) {
            ?>
            <a href="Cars.php?category_id=<?php echo $r1[0]; ?>"><?php echo $r1[1]; ?></a>
            <?php   
        }
        ?>
    </div>

    <!-- 🔹 Cars List -->
    <div class="row mt-5">
        <?php
        if(isset($_REQUEST['category_id'])){
            $category_id = $_REQUEST['category_id'];
            $query = "select * from car_detail where category_id='$category_id'"; 
        } else {
            $query = "select * from car_detail";
        }

        $res2 = mysqli_query($con,$query);
        if(mysqli_num_rows($res2) > 0){
            while($r2 = mysqli_fetch_array($res2)) {
                ?>
                <div class="col-md-4 mt-4">
                    <div class="card">
                        <a href="cars_detail.php?id=<?php echo $r2[0]; ?>">
                            <img class="card-img-top" src="<?php echo $r2[5]; ?>" alt="Car image">
                        </a>
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $r2[1];?></h5>
                            <p class="card-text">Price: &#8377; <?php echo $r2[4];?> /-</p>
                        </div>
                    </div>
                </div>
            <?php
            }
        } else {
            echo "<h2 class='text-center w-100 mt-5'>🚘 No car detail found</h2>";
        }
        ?>
    </div>
</div>

<script>
function openNav() {
  document.getElementById("mySidebar").style.width = "250px";
}
function closeNav() {
  document.getElementById("mySidebar").style.width = "0";
}
</script>

<?php
include("footer.php");
?>
