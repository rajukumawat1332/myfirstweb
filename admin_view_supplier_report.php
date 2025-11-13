<?php
session_start();
include("admin_header.php");
include("conect.php");
?>

<div class="container">
     <div class="row">
        <div class="col-md-12 text-center mt-5 ">
          <span style="font-family: 'Georgia', sans-serif;font-size: 2.5rem;background: linear-gradient(90deg, #53504d7b, #2f3732df);-webkit-background-clip: text;-webkit-text-fill-color: transparent;letter-spacing: 3px;font-weight: bold;display: inline-block;"> VIEW SUPPLIER DETAIL REPORT</span>
        </div>
     </div>

        <div class="col-md-12">
              <?php
              
                $res3=mysqli_query($con,"select * from supplier_regis ");
                if(mysqli_num_rows($res3)>0) {
                    echo"<table class='table table-bordered'>
                            <tr>
                                <th>SUPPLIER ID</th>
                                <th>SUPPLIER NAME</th>
                                <th> ADDRESS</th>
                                <th>CITY</th>
                                <th>MOBILE NO</th>
                                <th>EMAIL ID</th>
                                
                             </tr> ";
                        while($r3=mysqli_fetch_array($res3)) {
                            echo"<tr>";
                            echo"<td>$r3[0]</td>";
                            echo"<td>$r3[1]</td>";
                            echo"<td>$r3[2]</td>";
                            echo"<td>$r3[3]</td>";
                            echo"<td>$r3[4]</td>";
                             echo"<td>$r3[5]</td>";
                            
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
