<?php
session_start();
?>
<html>
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <style>
    body {
      background: #f9fafc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* HEADING */
    h1 span {
      font-family: 'Georgia', serif;
      font-size: 2.8rem;
      background: linear-gradient(90deg, #c8ca4e, #424315);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      letter-spacing: 3px;
      font-weight: bold;
      display: inline-block;
      animation: fadeInDown 1.2s ease-in-out;
    }

    /* LEFT IMAGE */
    .login-img {
      width: 100%;
      border-radius: 12px;
      animation: fadeInLeft 1.5s ease;
    }

    /* LOGIN CARD */
    .login-card {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      transition: all 0.4s ease;
      animation: fadeInRight 1.5s ease;
    }

    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 30px rgba(200, 202, 78, 0.4);
    }

    /* INPUTS */
    .form-control {
      border-radius: 8px;
      border: 1px solid #ccc;
      transition: 0.3s;
    }

    .form-control:focus {
      border-color: #c8ca4e;
      box-shadow: 0 0 8px rgba(200, 202, 78, 0.6);
    }

    /* BUTTON */
    .btn-login {
      background: linear-gradient(90deg, #f1f375, #757622);
      color: #fff;
      font-weight: bold;
      border-radius: 8px;
      padding: 10px 20px;
      transition: all 0.4s ease;
      width: 100%;
    }

    .btn-login:hover {
      background: linear-gradient(90deg, #757622, #f1f375);
      transform: scale(1.05);
      box-shadow: 0 4px 15px rgba(200, 202, 78, 0.6);
    }

  
  </style>
</head>
<body>

<?php

include("header.php");
include("conect.php");

if(isset($_POST["btnlogin"])) {
  $email = $_POST["txtemail"];
  $pwd = $_POST["txtpwd"];

  $res1 = mysqli_query($con,"select * from admin_detail where email_id='$email' and pwd='$pwd'");
  if(mysqli_num_rows($res1)>0) {
     echo"<script>alert('Admin login Successfully');window.location.href='admin_manage_category.php';</script>";
  } else {
      $res2 = mysqli_query($con,"select * from supplier_regis where email_id='$email' and pwd='$pwd'");
      if(mysqli_num_rows($res2)>0) {
          $r2=mysqli_fetch_array($res2);
          $_SESSION["suppid"] = $r2[0];
          echo"<script>alert('Supplier login Successfully');
          window.location.href='supplier_manage_car.php';</script>";
      } else {
          $res3 = mysqli_query($con,"select * from customer_regis where email_id='$email' and pwd='$pwd'");
          if(mysqli_num_rows($res3)>0) {

              $r3=mysqli_fetch_array($res3);
              $_SESSION["custid"] = $r3[0];
              if(isset($_SESSION["carid"]))
              {
                  
                  echo"<script>alert('Customer login Successfully');
                  window.location.href='order_form.php';
                  </script>";
              }
              else{
                
                  echo"<script>alert('Customer login Successfully');
                  window.location.href='Cars.php';
                  </script>";
              }
          } else {
              echo"<script>alert('Check your Email ID or Password');window.location.href='login.php';</script>";
          }
      }
  }
}
?>

<div class="container" style="margin-bottom:150px;">
  <div class="row">
    <div class="col-md-12 text-center mt-5">
      <h1><span>LOGIN</span></h1>
    </div>
  </div>

  <div class="row mt-5 align-items-center">
    <!-- LEFT IMAGE -->
    <div class="col-md-6">
      <img src="assets/images/login2.gif" class="login-img" alt="Login Image">
    </div>

    <!-- RIGHT FORM -->
    <div class="col-md-6">
      <div class="login-card">
        <form method="post">
          <div class="form-group mb-3">
            <label for="email">Enter Email ID</label>
            <input type="text" id="email" class="form-control" name="txtemail" placeholder="Enter email">
          </div>
          <div class="form-group mb-3">
            <label for="password">Password</label>
            <input type="password" id="password" class="form-control" name="txtpwd" placeholder="Password">
          </div>
          <button type="submit" class="btn btn-login" name="btnlogin">LOGIN</button>
          <?php
          
          ?>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
