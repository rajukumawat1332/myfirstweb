<?php
session_start();
include("supplier_header.php");
include("conect.php");
?>

<script>
    function validation() {
        if(form1.txtname.value=="") {
            alert("please enter car name");
            form1.txtname.focus();
            return false;
        } 
        if(form1.txtdesc.value=="") {
            alert("please enter car Description");
            form1.txtdesc.focus();
            return false;
        } 
        if(form1.selcat.value == "0") {
            alert("please select category");
            form1.selcat.focus();
            return false;
        }    

        if(form1.txtprice.value=="") {
            alert("please enter price");
            form1.txtprice.focus();
            return false;
        } else if(parseInt(form1.txtprice.value)<=0) {
            alert("please enter price greater than 0");
            form1.txtprice.focus();
            return false;
        }

        if(document.getElementById("txtimg1").value=="" || document.getElementById("txtimg2").value=="" || document.getElementById("txtimg3").value=="") {
            alert("Please select all 3 car images");
            return false;
        }
    }
</script>

<?php
// ----------------- SAVE -----------------
if(isset($_POST['btnsave'])) {
    $name = $_POST["txtname"];
    $desc = $_POST["txtdesc"];
    $category_id = $_POST["selcat"];
    $price = $_POST["txtprice"];
    $sid=$_SESSION["suppid"];

    // Image paths
    $ipath1="car_img/".time()."_1.jpeg";
    $ipath2="car_img/".time()."_2.jpeg";
    $ipath3="car_img/".time()."_3.jpeg";

    move_uploaded_file($_FILES["txtimg1"]["tmp_name"], $ipath1);
    move_uploaded_file($_FILES["txtimg2"]["tmp_name"], $ipath2);
    move_uploaded_file($_FILES["txtimg3"]["tmp_name"], $ipath3);

    $res2 = mysqli_query($con,"select max(car_id) from car_detail");
    $cid=0;
    if($r2=mysqli_fetch_array($res2)) {
        $cid=$r2[0];
    } 
    $cid++;  

    $query = "insert into car_detail (car_id,car_name,description,category_id,price,car_image1,car_image2,car_image3,supplier_id) 
              values('$cid','$name','$desc','$category_id','$price','$ipath1','$ipath2','$ipath3','$sid')";

    if(mysqli_query($con,$query)) {
        echo"<script>alert('Car Detail saved Successfully ');window.location.href='supplier_manage_car.php';</script>";
    } else {
        echo"Error in Insertion: ".mysqli_error($con);
    }    
}  

// ----------------- DELETE -----------------
if(isset($_REQUEST['dcid'])) {
    $cid1=$_REQUEST['dcid'];
    $query = "delete from car_detail where car_id='$cid1'";
    if(mysqli_query($con,$query)) {
        echo"<script>alert('Car deleted Successfully ');window.location.href='supplier_manage_car.php';</script>";
    } else {
        echo"Error in deletion: ".mysqli_error($con);
    }  
}  

// ----------------- EDIT -----------------
if(isset($_REQUEST['ecid'])) {
    $cid1=$_REQUEST['ecid'];
    $res5 =mysqli_query($con,"select * from car_detail where car_id='$cid1'");
    $r5=mysqli_fetch_array($res5);

    // yaha sahi key ka use karo
    $name1=$r5['car_name'];
    $desc1=$r5['description'];  // column ka naam DB me jaisa hai use karo
    $category_id1=$r5['category_id'];
    $price1=$r5['price'];
    $cimg1=$r5['car_image1'];
    $cimg2=$r5['car_image2'];
    $cimg3=$r5['car_image3'];
}

// ----------------- UPDATE -----------------
if(isset($_POST['btnupdate'])) {
    $name = $_POST["txtname"];
    $desc = $_POST["txtdesc"];
    $category_id = $_POST["selcat"];
    $price = $_POST["txtprice"];
    $cid = $_REQUEST['ecid'] ;

    $update_query = "update car_detail set car_name='$name',description='$desc',category_id='$category_id',price='$price'";

    if($_FILES["txtimg1"]["size"] > 0) {
        $ipath1="car_img/".time()."_1.jpeg";
        move_uploaded_file($_FILES["txtimg1"]["tmp_name"], $ipath1);
        $update_query .= ",car_image1='$ipath1'";
    }
    if($_FILES["txtimg2"]["size"] > 0) {
        $ipath2="car_img/".time()."_2.jpeg";
        move_uploaded_file($_FILES["txtimg2"]["tmp_name"], $ipath2);
        $update_query .= ",car_image2='$ipath2'";
    }
    if($_FILES["txtimg3"]["size"] > 0) {
        $ipath3="car_img/".time()."_3.jpeg";
        move_uploaded_file($_FILES["txtimg3"]["tmp_name"], $ipath3);
        $update_query .= ",car_image3='$ipath3'";
    }

    $update_query .= " where car_id='$cid'";

    if(mysqli_query($con,$update_query)) {
        echo"<script>alert('Car detail updated Successfully ');window.location.href='supplier_manage_car.php';</script>";
    } else {
        echo"Error in updation: ".mysqli_error($con);
    }    
}  
?>

<div class="container">
     <div class="row">
        <div class="col-md-12 text-center mt-5 ">
          <span style="font-family: 'Georgia', sans-serif;font-size: 2.5rem;background: linear-gradient(90deg, #53504d7b, #2f3732df);-webkit-background-clip: text;-webkit-text-fill-color: transparent;letter-spacing: 3px;font-weight: bold;display: inline-block;"> MANAGE CAR</span>
        </div>
     </div>

      <div class="row mt-5">
        <div class="col-md-6">
          <form method="post" name="form1" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Enter Car Name</label>
                            <input type="text" class="form-control" name="txtname" placeholder="Enter Car Name" value="<?php echo isset($name1)?$name1:""; ?>">
                        </div>

                        <div class="form-group">
                            <label>Enter Description</label>
                            <textarea class="form-control" name="txtdesc" placeholder="Enter Description"><?php echo isset($desc1)?$desc1:""; ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Select Category</label>
                            <select class="form-control" name="selcat">
                                <option value="0">Select Category</option>
                                <?php
                                $res6=mysqli_query($con,"select * from car_category");
                                while($r6=mysqli_fetch_array($res6)) {
                                    ?>
                                        <option value="<?php echo $r6[0]?>" <?php if(isset($category_id1) && $category_id1==$r6[0]){echo "selected='selected'";}?> ><?php echo $r6[1]; ?></option>
                                    <?php
                                } 
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Enter price</label>
                            <input type="text" class="form-control" name="txtprice" placeholder="Enter price" value="<?php echo isset($price1)?$price1:""; ?>">
                        </div>        

                        <div class="form-group">
                            <label>Car Image 1</label>
                            <input type="file" class="form-control" name="txtimg1" id="txtimg1">
                            <?php if(isset($cimg1)) echo "<img src='$cimg1' style='width:200px;height:120px;'>"; ?>
                        </div>
                        <div class="form-group">
                            <label>Car Image 2</label>
                            <input type="file" class="form-control" name="txtimg2" id="txtimg2">
                            <?php if(isset($cimg2)) echo "<img src='$cimg2' style='width:200px;height:120px;'>"; ?>
                        </div>
                        <div class="form-group">
                            <label>Car Image 3</label>
                            <input type="file" class="form-control" name="txtimg3" id="txtimg3">
                            <?php if(isset($cimg3)) echo "<img src='$cimg3' style='width:200px;height:120px;'>"; ?>
                        </div>

                        <?php
                         if(isset($_REQUEST['ecid'])) {
                                ?>
                                <button type="submit" class="btn btn-success" name="btnupdate">UPDATE</button>
                                <?php
                         } else {
                            ?>
                                <button type="submit" class="btn btn-success" name="btnsave" style=" background: linear-gradient(90deg, #53504d7b, #2f3732df);" onclick="return validation();">SAVE</button>
                            <?php
                         }
                        ?>
                </form> 
        </div>

        <div class="col-md-12">
              <?php
                $suupid=$_SESSION["suppid"];
                $res3=mysqli_query($con,"select * from car_detail where supplier_id='$suupid'");
                if(mysqli_num_rows($res3)>0) {
                    echo"<table class='table table-bordered'>
                            <tr>
                                <th>Car ID</th>
                                <th>Car Name</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Image 1</th>
                                <th>Image 2</th>
                                <th>Image 3</th>
                                <th>Edit</th>
                                <th>Delete</th>
                             </tr> ";
                        while($r3=mysqli_fetch_array($res3)) {
                            echo"<tr>";
                            echo"<td>$r3[0]</td>";
                            echo"<td>$r3[1]</td>";
                            echo"<td>$r3[2]</td>";
                            $res5=mysqli_query($con,"select * from car_category where category_id='$r3[3]'");
                            $r5=mysqli_fetch_array($res5);
                            echo"<td>$r5[1]</td>";
                            echo"<td>$r3[4]</td>";
                            echo"<td><img src='$r3[5]' style='width:150px; height:100px;'></td>";
                            echo"<td><img src='$r3[6]' style='width:150px; height:100px;'></td>";
                            echo"<td><img src='$r3[7]' style='width:150px; height:100px;'></td>";
                            echo"<td><a href='supplier_manage_car.php?ecid=$r3[0]'>EDIT</a></td>";
                            echo"<td><a href='supplier_manage_car.php?dcid=$r3[0]'>DELETE</a></td>";
                            echo"</tr>";
                        }
                     echo"</table>";        
                } else {
                    echo"<h2>No Cars Found</h2>";
                }    
              ?>
        </div>
     </div>
</div>

<?php
include("footer.php");
?>
