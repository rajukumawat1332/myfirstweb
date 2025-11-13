<?php
session_start();
include("supplier_header.php");
include("conect.php");
?>

<div class="container">
     <div class="row">
        <div class="col-md-12 text-center mt-5 ">
          <span style="font-family: 'Georgia', sans-serif;font-size: 2.5rem;background: linear-gradient(90deg, #53504d7b, #2f3732df);-webkit-background-clip: text;-webkit-text-fill-color: transparent;letter-spacing: 3px;font-weight: bold;display: inline-block;"> VIEW NEW ORDER</span>
        </div>
     </div>

        <div class="col-md-12">
              <?php
                $suppid=$_SESSION["suppid"];
                $res3=mysqli_query($con,"select * from order_detail where car_id in (select car_id from car_detail where supplier_id='$suppid')");
                if(mysqli_num_rows($res3)>0) {
                    echo"<table class='table table-bordered'>
                            <tr>
                                <th>ORDER ID</th>
                                <th>ORDER DATE</th>
                                <th>CUSTOMER NAME</th>
                                <th>DELIEVERY ADDRESS</th>
                                <th>DELIEVERY MNO</th>
                                <th>CAR NAME</th>
                                <th>AMOUNT</th>
                                <th>Image</th>
                                <th>Action</th>
                             </tr> ";
                        while($r3=mysqli_fetch_array($res3)) {
                            echo"<tr>";
                            echo"<td>$r3[0]</td>";
                            echo"<td>$r3[1]</td>";
                            //echo"<td>$r3[2]</td>";
                            $res5=mysqli_query($con,"select * from customer_regis where cust_regis_id='$r3[2]'");
                            $r5=mysqli_fetch_array($res5);
                            echo"<td>$r5[1]</td>";
                            echo"<td>$r3[3]</td>";
                            echo"<td>$r3[4]</td>";

                            $res6=mysqli_query($con,"select * from car_detail where car_id='$r3[5]'");
                            $r6=mysqli_fetch_array($res6);
                            echo"<td>$r6[1]</td>";
                            echo"<td>$r3[6]</td>";
                            echo"<td><img src='$r6[5]' style='width:150px; height:100px;'></td>";
                            
                           
                            echo"<td><a href='supplier_view_bill.php?orderid=$r3[0]'  class='btn btn-success'> View Bill</a></td>";
                            

                            
                            echo"</tr>";
                        }
                     echo"</table>";        
                } else {
                    echo"<h2>No Order Found</h2>";
                }    
              ?>
        </div>
     </div>
</div>

<?php
include("footer.php");
?>
