<?php
include("header.php");
?>

<!-- Hero Section -->
<div class="hero-section">
  <div class="hero-overlay"></div>
  <div class="hero-content text-center">
    <h1 class="hero-title">Welcome to <span>CarXpress</span></h1>
    <p class="hero-subtitle">Luxury • Performance • Innovation</p>
    <a href="#about" class="btn-explore">Explore Now</a>
  </div>
</div>

<!-- Scroll Arrow -->
<div class="scroll-down">
  <a href="#about"><i class="fas fa-chevron-down"></i></a>
</div>

<!-- About Section -->
<section id="about" class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6 reveal-left">
      <img src="assets/images/hside1.gif" class="img-fluid rounded shadow-lg"/>
    </div>
    <div class="col-md-6 reveal-right">
      <div class="glass-card p-4">
        <h2 class="section-title">Drive Your Dreams</h2>
        <p>
          CarXpress is your ultimate destination for premium cars. 
          Get accurate on-road prices, explore the latest offers, and connect with trusted dealers near you.
        </p>
        <p>
          With CarXpress, discover a wide range of vehicles and experience the convenience of a modern car-buying journey.
        </p>
      </div>
    </div>
  </div>
</section>



<?php

include("conect.php");
?>

<style>
/* 🔹 General Styling */
body {
    font-family: 'Poppins', sans-serif;
    background: white;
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





<?php
include("footer.php");
?>

<!-- 🔽 Floating Visit Cars Button -->
<a href="Cars.php" class="visit-cars-btn" title="Visit Cars">
   <i class="fas fa-car-side"></i>
</a>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* Hero Section */
.hero-section {
  position: relative;
  height: 100vh;
  background: url('assets/images/banner3.webp') no-repeat center center/cover;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  transition: background-image 1s ease-in-out;
}
.hero-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.6);
}
.hero-content {
  position: relative;
  z-index: 2;
  max-width: 800px;
}
.hero-title {
  font-size: 3.5rem;
  font-weight: 700;
  letter-spacing: 2px;
  color: #fff;
}
.hero-title span {
  background: linear-gradient(90deg, #FFD700, #FF8C00);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
.hero-subtitle {
  font-size: 1.5rem;
  margin: 15px 0;
  color: #ddd;
}
.btn-explore {
  padding: 12px 28px;
  font-size: 1rem;
  border-radius: 30px;
  border: none;
  color: #000;
  font-weight: bold;
  background: linear-gradient(90deg, #FFD700, #FF8C00);
  text-decoration: none;
  transition: all 0.3s ease;
}
.btn-explore:hover {
  background: linear-gradient(90deg, #FF8C00, #FFD700);
  transform: translateY(-3px);
}

/* Scroll Arrow */
.scroll-down {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 30px;
  color: #FFD700;
  animation: bounce 1.5s infinite;
}
.scroll-down a { color: #FFD700; }
@keyframes bounce {
  0%,20%,50%,80%,100% {transform: translateX(-50%) translateY(0);}
  40% {transform: translateX(-50%) translateY(10px);}
  60% {transform: translateX(-50%) translateY(5px);}
}

/* About Section */
.section-title {
  font-size: 2rem;
  font-weight: bold;
  color: #FFD700;
  margin-bottom: 15px;
}
.glass-card {
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  color: #eee;
  box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}
.glass-card p {
  font-size: 1.1rem;
  line-height: 1.7;
  color: #ccc;
}

/* Reveal Animations */
.reveal-left {
  opacity: 0;
  transform: translateX(-50px);
  transition: all 1s ease;
}
.reveal-right {
  opacity: 0;
  transform: translateX(50px);
  transition: all 1s ease;
}
.reveal-left.active, .reveal-right.active {
  opacity: 1;
  transform: translateX(0);
}

/* Floating Visit Cars Button */
.visit-cars-btn {
  position: fixed;
  bottom: 80px;   /* footer ke upar space */
  right: 30px;
  background: linear-gradient(135deg, #FFD700, #FF8C00);
  color: #000;
  font-size: 28px;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 20px rgba(0,0,0,0.3);
  transition: all 0.3s ease;
  z-index: 9999;
  text-decoration: none;
}
.visit-cars-btn:hover {
  background: linear-gradient(135deg, #FF8C00, #FFD700);
  transform: scale(1.1) rotate(10deg);
  color: #000;
}
.visit-cars-btn i {
  pointer-events: none;
}
</style>

<script>
// Scroll Reveal Animation
window.addEventListener("scroll", () => {
  document.querySelectorAll(".reveal-left, .reveal-right").forEach(el => {
    let position = el.getBoundingClientRect().top;
    let screenPos = window.innerHeight / 1.2;
    if(position < screenPos){
      el.classList.add("active");
    }
  });
});

// Auto Background Slideshow
const heroSection = document.querySelector('.hero-section');
const images = [
  "assets/images/banner1.jpg",
  "assets/images/banner2.webp",
  "assets/images/banner3.webp"
];
let index = 0;

setInterval(() => {
  index = (index + 1) % images.length;
  heroSection.style.backgroundImage = `url('${images[index]}')`;
}, 4000); // 4 seconds interval
</script>
