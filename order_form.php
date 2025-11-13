<?php
session_start();
include("header.php");
include("conect.php");
//echo "<br/>".$_SESSION["carid"];
//echo "<br/>".$_SESSION["price"];
?>

<script>
    function validation()
    {
       

         if(form1.txtadd.value=="")
        {
            alert("please enter your delievery Address");
            form1.txtadd.focus();
            return false;
        }

        

        var v= /^[0-9]{10,10}$/
        if(form1.txtmno.value=="")
        {
            alert("please enter your Mobile No");
            form1.txtmno.focus();
            return false;
        } else if(form1.txtmno.value.length!=10)
        {
            alert("please enter your mobile no 10 digit long");
            form1.txtmno.focus();
            return false;
        }
        else{
               if(!v.test(form1.txtmno.value))
                {
                     alert("please enter only digits in your Mobile no");
                     form1.txtmno.focus();
                     return false;
                } 
        }  
        
        


    }

</script>


<?php
if(isset($_POST['btnorder']))
{
   $custid=$_SESSION["custid"];
    $add = $_POST["txtadd"];
    $odate = date("Y-m-d");
    $mno = $_POST["txtmno"];
    $id=$_SESSION["carid"];
    $price=$_SESSION["price"];
   
    
        $res2 = mysqli_query($con,"select max(order_id) from order_detail");
        $oid=0;
        while($r2=mysqli_fetch_array($res2))
        {
            $oid=$r2[0];
        } 
        $oid++;  
        
        $query = "insert into order_detail values('$oid','$odate','$custid','$add','$mno','$id','$price')";
       // echo "<br/>Query = $query";
        if(mysqli_query($con,$query))
        {
             echo"<script>";
             echo"alert('order placed Successfully');";
             echo"window.location.href='cust_view_orders.php';";
             echo"</script>";
        }else{
            echo"Error in order: ".mysqli_error($con);
        }    
     
}  

?>


<div class=container>
     <div class="row">
        <div class="col-md-12 text-center mt-5 ">
          
          <h1> ORDER FORM</h1>
        </div>
     </div>

      <div class="row mt-5">
        <div class="col-md-6">
          <img src="assets/images/regis1.gif" style="width: 100%;"/>
        </div>
        <div class="col-md-6">
               <form method="post" name="form1">
                       
                        <div class="form-group">
                            <label for="exampleFormControlTextarea1">Enter Delievery Address</label>
                            <textarea class="form-control" name="txtadd" placeholder="enter Delievery address" rows="3"></textarea>
                        </div>
                       
                        <div class="form-group">
                            <label for="exampleInputEmail1">Enter Mobile No</label>
                            <input type="text" class="form-control" name="txtmno" placeholder="Enter mobile no">
                           
                        </div>
                       
                       
                        <button type="submit" class="btn btn-success" name="btnorder" onclick="return validation();">Place Your Order</button>
                </form>
        </div>
     </div>
</div>


<?php
include("footer.php");
?>