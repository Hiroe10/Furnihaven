<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>

<?php 
include "header2.php";
   $fname = $_SESSION['firstname'];
   $lname = $_SESSION['lname'];
    
    include "Forms/db.php";
    // if($_SERVER['REQUEST_METHOD'] == 'POST'){

    include 'Forms/db.php';
    $id = $_SESSION['user_id'];
    $query = "SELECT * FROM user WHERE id = '$id'";

    $result = mysqli_query($connection,$query);

    $row = mysqli_fetch_assoc($result);
       
        
?>
<style>
    input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }
    #outdoor, #kitchen, #bedding, #bath{
            
            color: #FFD600;
        }
    table td{
        padding-bottom: 20px;
    }
   #tables{
        padding-bottom: 20px;
        
    }

    .information input{
        margin-bottom: 20px;
    }

    .information input:focus{
        outline: none;
    }
    .right-height{
        height: 100vh;
    }
    .right{
        padding-top: 130px;
    }

    
    @media screen and (max-width: 768px) { 
        .right{
            margin-top:50px;
            padding-top:50px;
        }

        .right-height{
            height: auto;
        }
    }

    
</style>
<form action="placeorder.php" method="post" class="container-fluid">
    <div class="row">
        <div class="left col-lg-7">
            <div style="border-bottom: 3px solid gray; padding-top: 130px; width: 90%; margin:auto;">
                <div class="d-flex">
                    <img src="profile.png" alt="" width="50px" height="50px" >
                    <div class="ps-3 pb-3">
                        <h1><?php echo $fname. " " . $lname; ?></h1>
                        <h4>(<?php echo $_SESSION['email']; ?>)</h4>
                    </div>
                </div>
            </div>
            
            <div style="width: 90%; margin:auto; ">
                <h2 class="my-4">Shipping Address</h2>
                <div class="information">
                    
                    
                    <div class="d-flex justify-content-between">
                    <input type="text" value="Philippines" style="width: 49%; padding: 15px; background-color:#f3f3f3; border:none; font-weight: 500; border-radius: 10px;" disabled>
                        <input type="text" name="province" value="<?php echo $row['province']; ?>" placeholder="Province" style="width: 49%; padding: 15px; background-color:#f3f3f3; border:none; font-weight: 500; border-radius: 10px;" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <input type="text" name="city" value="<?php echo $row['city']; ?>" placeholder="City"  style="width: 49%; padding: 15px; background-color:#f3f3f3; border:none; font-weight: 500; border-radius: 10px;" required>
                        <input type="text" name="baranggay" value="<?php echo $row['baranggay']; ?>" placeholder="Barangay" style="width: 49%; padding: 15px; background-color:#f3f3f3; border:none; font-weight: 500; border-radius: 10px;" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <input type="text" name="ext" value="<?php echo $row['extension']; ?>" placeholder="House No./ Lot No. / Street Name"  style="width: 49%; padding: 15px; background-color:#f3f3f3; border:none; font-weight: 500; border-radius: 10px;" required>
                        <input type="number" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57" name="postal" value="<?php echo $row['postal']; ?>" placeholder=" Postal No." style="width: 49%; padding: 15px; background-color:#f3f3f3; border:none; font-weight: 500; border-radius: 10px;"required>
                    </div>

                    
                </div>

                <div class="d-flex justify-content-between m-auto mt-5" style="width: 90%;">
                        <a href="mycart.php" class="text-decoration-none text-black fs-5 p-2 rounded-3 fw-bold" style="background-color: #FFD600; width:46%; text-align:center;">RETURN</a>
                        <button type="submit" name="Order" class="text-decoration-none text-black fs-5 p-2 rounded-3 fw-bold" style="background-color: #FFD600; width:46%; text-align:center; border:none;">PLACE ORDER</button>
                        
                    </div>
            </div>
        </div>

        <div class="right col-lg-5" style="background-color: #f3f3f3; " >
            <div>
                <div class="right-height" >
                    <h2 style="width: 95%; margin:auto;margin-bottom: 30px;">Order Summary</h2>
                    <table style="width: 95%; margin:auto; border-bottom: 3px solid #AD8C6F; " id="tables"><?php
                        $total = 0;
                        $id = $_SESSION['user_id'];
                            // if(isset($_POST['Place'])){             
                                ?>
                            <?php foreach($_POST['prod_id'] as $key => $value){ ?>
                                <?php   if(in_array($_POST['prod_id'][$key], $_POST['product_id']))
                                    { 
                                        $product_img = $_POST['prod_image'][$key];
                                        $product_name = $_POST['product_name'][$key];
                                        $product_id = $_POST['prod_id'][$key];
                                        // echo '<br>';
                                        $quantity = $_POST['product_quantity'][$key];
                                        // echo '<br>';
                                        $price = $_POST['prod_price'][$key];
                                        // echo '<br>';

                                    $total_amount = $price * $quantity;
                                    $total += $total_amount;

                                    //    $query = "INSERT INTO order (order_date,total_amount, user_id) VALUE ('NOW()','$total_amount',$id')";
                                    // $query5 = "INSERT INTO orders (total_amount,user_id) VALUE ('$total_amount','$id')";

                                    // mysqli_query($connection,$query5);

                                    // $query2 = "SELECT order_id FROM orders ORDER BY order_id DESC";

                                    // $result2 = mysqli_query($connection,$query2);

                                    // $row = mysqli_fetch_assoc($result2);

                                    // $order_id = $row['order_id'];

                                    // $query3 = "INSERT INTO order_details (order_id,quantity,price,product_id) VALUE ('$order_id','$quantity','$price','$product_id')";

                                    // mysqli_query($connection,$query3);
                                    // $query4 = "DELETE FROM cart_item WHERE product_id = '$product_id'";

                                    // mysqli_query($connection,$query4);
                                    
                                        ?>
                                    
                                    
                                        <tr class="fw-bold">
                                            <td><img src="../admin/product/<?php echo $product_img; ?>" width="120px" height="100px" alt="" style="background-color: #AD8C6F; padding: 5px; border-radius: 5px;"></td>
                                            <td><?php echo $product_name; ?><h6 style="color: #F39034;">x<?php echo $quantity; ?></h6></td>
                                            <td>₱<?php echo number_format($total_amount,0); ?></td>
                                            
                                        </tr>
                                        <input type="hidden" name="prod_id[]" value="<?php echo $product_id; ?>">
                                        <input type="hidden" name="product_id[]" value="<?php echo $product_id; ?>">
                                        <input type="hidden" value ="<?php echo $price; ?>" name="product_price[]">
                                        <input type="hidden" min="1"  name="product_quantity[]" value="<?php echo $quantity; ?>" >
                                       
                                    

                                    
                            <?php } 

                                ?>
                        <?php  } ?>
                   
                      </table>

                      <div class="d-flex m-auto justify-content-between py-4" style="width: 95%;">
                        <h3>Total</h3>
                        <h3>₱<?php echo number_format($total,0); ?></h3>
                      </div>
                        
                    </div>
                </div>
            
                
            </div>
        </div>
    </div>
    
  
    
    
</form>
<body>
   
    
</body>
</html>
