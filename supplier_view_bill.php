<?php
session_start();
include("conect.php");
include("supplier_header.php"); // 👉 header add किया गया है

// order id
if(isset($_GET['orderid'])) {
    $orderid = $_GET['orderid'];

    $res = mysqli_query($con,"SELECT * FROM order_detail WHERE order_id='$orderid'");
    $order = mysqli_fetch_array($res);

    $res2 = mysqli_query($con,"SELECT * FROM customer_regis WHERE cust_regis_id='$order[2]'");
    $cust = mysqli_fetch_array($res2);

    $res3 = mysqli_query($con,"SELECT * FROM car_detail WHERE car_id='$order[5]'");
    $car = mysqli_fetch_array($res3);
} else {
    die("Order ID not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice - CarXpress</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f0f2f5;
        margin: 0;
        padding: 0.1px;
    }
    .invoice-box {
        max-width: 800px;
        margin: auto;
        padding: 30px;
        border: 2px solid #eee;
        background: #fff;
        box-shadow: 0 0 15px rgba(0,0,0,.15);
        border-radius: 10px;
    }
    h1 {
        text-align: center;
        color: #2c3e50;
    }
    .invoice-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        border-bottom: 2px solid #ccc;
        padding-bottom: 10px;
    }
    .invoice-header img {
        width: 100px;
    }
    .customer-details, .order-details {
        margin: 20px 0;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    table th, table td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: center;
    }
    table th {
        background: #2c3e50;
        color: white;
    }
    .total {
        text-align: right;
        font-weight: bold;
        font-size: 18px;
        margin-top: 10px;
    }
    .footer {
        text-align: center;
        margin-top: 30px;
        font-size: 14px;
        color: gray;
    }
    .back-btn {
        display: inline-block;
        margin-bottom: 20px;
        padding: 8px 16px;
        background: #2c3e50;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        transition: 0.3s;
    }
    .back-btn:hover {
        background: #1a242f;
    }
</style>
</head>
<body>

<div class="invoice-box">

    <!-- 👉 Back Button -->
    <a href="supplier_view_new_orders.php" class="back-btn">⬅ Back to Orders</a>

    <div class="invoice-header">
        <div>
            <h2>CarXpress</h2>
            <p><b>Invoice #: </b><?php echo $order[0]; ?><br>
            <b>Date: </b><?php echo $order[1]; ?></p>
        </div>
        <div>
            <img src="assets/images/logo3.png" alt="CarXpress Logo">
        </div>
    </div>

    <div class="customer-details">
        <h3>Customer Details</h3>
        <p><b>Name:</b> <?php echo $cust[1]; ?><br>
           <b>Mobile:</b> <?php echo $order[4]; ?><br>
           <b>Address:</b> <?php echo $order[3]; ?></p>
    </div>

    <div class="order-details">
        <h3>Order Details</h3>
        <table>
            <tr>
                <th>Car Name</th>
                <th>Image</th>
                <th>Amount</th>
            </tr>
            <tr>
                <td><?php echo $car[1]; ?></td>
                <td><img src="<?php echo $car[5]; ?>" width="150"></td>
                <td>₹ <?php echo number_format($order[6]); ?></td>
            </tr>
        </table>
    </div>

    <p class="total">Total: ₹ <?php echo number_format($order[6]); ?></p>

    <div class="footer">
        <p>Thank you for choosing CarXpress.<br>Visit again!</p>
    </div>
</div>



</body>
</html>
