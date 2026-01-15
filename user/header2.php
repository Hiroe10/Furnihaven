<?php
     session_start();

     if(!isset($_SESSION['user_id'])){
        header("location: ../user/Forms/login.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/82b96b4a36.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script type="text/javascript" src="script2.js"></script>
    <link rel="stylesheet" href="header.css"> 
    
</head>
<style>
   
    
    div.nav-menu{
        display: none;
    }

    #form{
        top:80px;
    }
</style>
<body >
    <div class="fixed-top">
        <nav class="navbar py-0 px-4" style="background-color: #EADDCD;">
            <div class="container-fluid">
                <div class="d-flex align-items-center">
                <!-- <span class="menu-trigger">
                            <div class="menu-trigger-inner">
                                <div class="bar1"></div>
                                <div class="bar2"></div>
                                <div class="bar3"></div>         
                            </div>
                </span> -->
                
                <a href="index.php" class="text-decoration-none text-black d-flex navbar-brand myacc"><img src="Forms/images/furnihaven.png" alt="FurniHaven Logo" style="width: 70px;"><h3 style="margin-top: 30px;">FURNIHAVEN</h3></a>
                </div>
                
                  
                
                
                <div class="d-flex align-items-center py-0 my-0">
                    <div>
                    <form id="form" class="formSearch" method="get" action="search.php">
                            <input class="search" name="search" type="text" placeholder="Search" aria-label="Search" style=" border:none; padding: 5px 20px 5px 20px; border-radius: 10px 0 0 10px; background-color: #fff;">
                            <button class="" name="btnSearch" type="submit" style="border:none; background-color:#FFD600; width: 40px; border-radius: 8px; margin-left: -5px"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form> 
                    </div>
        
                    <div class="d-flex my-0 py-0">
                    <div class="myAccount me-2">
                            <?php 
                            if (!isset($_SESSION['user_id'])) {
                                echo "<div class='d-flex'>
                        <a href='Forms/login.php' class='text-decoration-none me-1'><p class='text-black py-0 my-0 myacc'>LOGIN </p></a> | <a href='Forms/signup.php' class=' ms-1 text-decoration-none'><p class='text-black py-0 my-0 myacc'>SIGNUP</p></a>
                        </div>";
                            } else {
                               echo "<button type='button' class='text-black py-0 my-0 myacc myAcc-icon' style='background: none; border:none;'> MY ACCOUNT</button>
                                <div class='popup'>
                                    <div class='arrow-up'></div>
                                    <ul>
                                        <a href='myprofile.php' class='text-decoration-none text-black'><li>My profile</li></a>
                                        <a href='myorders.php' class='text-decoration-none text-black'><li>My orders</li></a>
                                        <a href='Forms/logout.php' class='text-decoration-none text-black'><li>Logout</li></a>
                                    </ul>
                                </div>";
                                
                            } ?>
                            
                            
                        </div>
                        
                        <a href="mycart.php" class="text-black text-decoration-none ps-2  py-0 my-0 myacc">CART <i class="fa-solid fa-shopping-cart" style="position: relative;"><span class="badge" style=" position: absolute; top: -8px; left: 15px; background-color: #f1f1f1;   color: black; border-radius: 50%; padding: 5px 6px; font-size: 8px;"> <?php
                    // Include database connection
                    include "Forms/db.php";

                    // Get the user's cart ID
                    
                    $cart_id = $_SESSION['cart_id'];
                    $id = $_SESSION['user_id'];
                    $query = "SELECT cart.user_id, cart_item.product_id, cart_item.quantity,product.Product_Quantity, product.Product_Name, product.Product_Price, product.Product_Image FROM cart JOIN cart_item ON cart.cart_id = cart_item.cart_id JOIN product ON cart_item.product_id = product.Product_ID Where cart.cart_id = '$cart_id'";
                    $result = mysqli_query($connection, $query);
                    $row = mysqli_fetch_assoc($result);
                    $cart_count = mysqli_num_rows($result); // Default to 0 if no items

                    echo $cart_count > 0 ? $cart_count : '0'; // Show count only if > 0
                    ?></span></i> </a>
                        
                        
                        <i class="fa-solid fa-magnifying-glass me-2 btnSearch cart"></i>
                        <a href="mycart.php" class="text-decoration-none text-black"><i class="fa-solid fa-shopping-cart cart" style="position: relative; margin: 0 7px;"><span class="badge" style=" position: absolute; top: -8px; left: 15px; background-color: #f1f1f1;   color: black; border-radius: 50%; padding: 5px 6px; font-size: 8px;"> <?php
                    // Include database connection
                   
                    $cart_count = mysqli_num_rows($result); // Default to 0 if no items

                    echo $cart_count > 0 ? $cart_count : '0'; // Show count only if > 0
                    ?></span></i></a>
                        <a href="myprofile.php" class="text-decoration-none text-black"><i class="fa-solid fa-user cart ms-2"></i></a>
                       
                        
                    </div>
                </div>
            </div>
            </nav>

            <div class="nav-menu bg-black bg-opacity-50 p-0 " style="width:auto; ">
            
                <ul class="list-unstyled d-flex justify-content-around p-0 ">
                    <li ><a href="myprofile.php" class="text-decoration-none   fw-light px-1" style=" font-size: 14px;" id="myprofile"><i class="fa-solid fa-user"></i> Profile</a></li>
                    <li><a href="myorders.php" class="text-decoration-none   fw-lighter px-1" style="font-size: 14px;" id="myorders"><i class="fa-solid fa-cart-shopping"></i> Orders</a></li>
                    <li><a href="myaddress.php" class="text-decoration-none fw-lighter px-1" style="font-size: 14px;" id="myaddress"><i class="fa-solid fa-address-book"></i> Address</a></li>
                    <li><a href="Forms/logout.php" class="text-decoration-none  fw-lighter px-1" style="font-size: 14px;" id="profileout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
                </ul>
            </div>
        
            
            
    </div>
    
</body>
</html>