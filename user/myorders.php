<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/82b96b4a36.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <?php
        include "header2.php";

        include "Forms/db.php";
        $id = $_SESSION['user_id'];
        $query = "SELECT * FROM USER where id = '$id'";

        $result = mysqli_query($connection,$query);

        $row = mysqli_fetch_assoc($result);
    ?>
</head>
<style>

#myorders{
        color: black;
    }

    #myaddress, #myprofile,#profileout{
        color: white;
    }
    .left{
        position: fixed;
        left: 20px;
        top: 100px;
        bottom: 20px;
    }
    li{
        margin: 0px;
    }

    .right{
        
        position:absolute;
        right: 80px;
        top: 150px;
        bottom: 20px;
        /* border: 1px solid black; */
    
    }

    input:focus{
        outline: none;
    }

    .trr{
        width:100%;
    }
    input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }

        
        @media screen and (max-width: 768px) {
           .left{
            display: none;
            padding-top: 200px;
            bottom: 0;
            top: 0;
           }

           .right{
            position: static;
            width: 100%;
            right: 0;
            left: 0;
            margin-top: 80px;
            bottom: 0;
           
           }
          
           .group{width: 100%;}

           div.nav-menu{
        display: flex;
        
                
        
           }
        }

        @media screen and (max-width: 426px) {
            .trr{
            width:800px ;
    }
        }
</style>
<body>
    <div class="container-fluid" style="margin-top: 80px;">
        <div class="col-lg-12">
            <div class="row">
                <div id="left" class="left col-lg-3  m-auto" >
                    
                    <div class=" pt-4 ps-3 rounded-4" style="background-color: #f1f1f1; height:100%; position: relative;">
                        <div class="welcome pt-4 ps-3 rounded-4" style="background-color: #EADDCD; height:170px; position: absolute; width: 102%; left: -5px; top: 0; right: 0; margin: auto;">
                            <div style="position: absolute; width: 90%;">
                                <h3 >Welcome, <?php echo $_SESSION['firstname']; ?></h3>
                                <div class="m-auto pt-4 ps-3 rounded-5  " style="background-color:  #fff; width:100%; height:170px; margin: auto;">
                                    <div class="d-flex justify-content-between">
                                        <h5 style="color: #a6a6a6;">E-wallet Balance</h5>
                                        <a href="myprofile.php" class="me-2 px-4 rounded-5 fw-bolder"  style="text-decoration:none; height: 25px; color:black; background-color:#FFD600;">DEPOSIT</a>
                                    </div>
                                    <h2 class="mt-3">₱ <?php echo number_format($row['balance'],0); ?></h2>
                                </div>

                                <div class="sidebar mt-4" style="position: absolute; width: 95%; left: 10px;">
                                    <!-- <ul style="list-style: none; padding: 0;">
                                        <a href="" style="text-decoration: none; color: black; width: 90%; font-weight: bold; margin: 0px;" ><li  class="rounded-4" style="margin: 0px; background-color: #fff; color: #8F715B; padding: 10px 10px 10px 20px; ;width:100%; box-shadow: 3px 3px 1px 2px #D7DBDE; margin: 0; ">ORDERS</li> <img style="margin: 0px; padding: 0;" src="" alt=""></a>
                                        <a href="" style="text-decoration: none; color: black; width: 90%; font-weight: bold;margin: 0px;"><li  class="rounded-4" style="margin: 0px; background-color: #FFD600; color: #8F715B; padding: 10px 10px 10px 20px; ;width:100%; box-shadow: 3px 3px 1px 2px #D7DBDE; margin: 0; ">PROFILE</li> <img  style="margin: 0px; padding: 0px;" alt=""></a>
                                        <a href="" style="text-decoration: none; color: black; width: 90%; font-weight: bold;margin: 0px;"><li  class="rounded-4" style="margin: 0px; background-color: #FFD600; color: #8F715B; padding: 10px 10px 10px 20px; ;width:100%; box-shadow: 3px 3px 1px 2px #D7DBDE; margin: 0;">ADDRESS</li> <img  style="margin: 0px; padding: 0px;" alt=""></a>
                                        <a href="" style="text-decoration: none; color: black; width: 90%; font-weight: bold;margin: 0px;"><li  class="rounded-4" style="margin: 0px; background-color: #FFD600; color: #8F715B; padding: 10px 10px 10px 20px; ;width:100%; box-shadow: 3px 3px 1px 2px #D7DBDE; margin : 0;">LOGOUT</li> <img  style="margin: 0px; padding: 0px;" alt=""></a>
                                    </ul> -->
                                    <ul class="list-unstyled p-0">
                                        <li class="rounded-4" style="box-shadow: 3px 3px 1px 2px #D7DBDE; margin-bottom: 15px;">
                                            <a href="myprofile.php" class="rounded-4 d-flex align-items-center text-decoration-none fw-bold px-3 py-2 bg-white" style=" color: #8F715B;">
                                                PROFILE
                                                <img src="profile2.png" alt=""  width="25px" height="25px" class="ms-auto">
                                            </a>
                                        </li>
                                        <li class="rounded-4" style="box-shadow: 3px 3px 1px 2px #D7DBDE; margin-bottom: 15px;">
                                            <a href="myorders.php" class=" rounded-4 d-flex align-items-center text-decoration-none fw-bold px-3 py-2 " style="color: #8F715B; background-color: #FFD600;">
                                                ORDERS
                                                <img src="cart.png" alt="" width="25px" height="25px" class="ms-auto">
                                            </a>
                                        </li>
                                        
                                        <li class="rounded-4" style="box-shadow: 3px 3px 1px 2px #D7DBDE; margin-bottom: 15px;">
                                            <a href="myaddress.php" class="rounded-4 d-flex align-items-center text-decoration-none fw-bold px-3 py-2 bg-white" style=" color: #8F715B;">
                                                ADDRESS
                                                <img src="location.png" alt=""  width="20px" height="25px" class="ms-auto">
                                            </a>
                                        </li>
                                        <li class="rounded-4" style="box-shadow: 3px 3px 1px 2px #D7DBDE; margin-bottom: 15px;">
                                            <a href="Forms/logout.php" class="rounded-4 d-flex align-items-center text-decoration-none fw-bold px-3 py-2 bg-white" style=" color: #8F715B;">
                                                LOGOUT
                                                <img src="logout.png" alt=""  width="25px" height="20px" class="ms-auto">
                                            </a>
                                        </li>
                                    </ul>

                            </div>
                            </div>
                            
                            
                        </div>
                       
                    </div>
                    
                </div>
                <div class="right col-lg-8 mx-auto">
                    <h2>Orders</h2>
                    
                    
                       

                     

                    <div class="table-responsive card mb-5 rounded- p-0 m-0 col-lg-12 mx-auto col-sm-12 col-12 " style="border: none;">
                            <table class="rounded-3 overflow-hidden m-0 w-100" style="background-color: #F1F1F1;">
                                <tr class="d-flex justify-content-between" style="border-bottom: 3px solid #AD8C6F; "> 
                                   
                                    <th class="w-50"></th>
                                    <th class="m-auto">Expected Delivery</th>
                                    <th class="pe-4">Complete Order</th>
                                    
                                </tr>
                                
                                

                                <?php
                                 $id = $_SESSION['user_id'];
                                 include "Forms/db.php";
                                 $query = "SELECT orders.order_id,orders.user_id,orders.total_amount, orders.expected_delivery,user.firstname, order_details.quantity, order_details.price, product.Product_Name, product.Product_Image, product.Product_ID,orders.status FROM orders JOIN user ON orders.user_id = user.id JOIN order_details ON orders.order_id = order_details.order_id JOIN product ON order_details.product_id = product.Product_ID WHERE orders.user_id = '$id' ORDER BY orders.status  DESC ,orders.order_id DESC";
                                 $result = mysqli_query($connection,$query);
         
                                
                                while ($row = mysqli_fetch_assoc($result)){ ?>
                                    
                                    
                                    
                                    <tr class="trr d-flex justify-content-between " style="border-top: 1px solid lightgray;">
                                        
                                        <td class="d-flex ps-4 py-3" style="width: 57%;" ><img src="../admin/product/<?php echo $row['Product_Image']; ?>" alt="" height="90px" width="100px" style="background-color:#AD8C6F; padding: 5px; border-radius: 10px; margin-right: 20px;">
                                        
                                            <div class="mt-3">
                                                <h6><?php echo $row['Product_Name']; ?></h6>
                                                <h6 style="color: #F39034;">x<?php echo number_format($row['quantity']); ?></h6>
                                                
                                            </div>
                                            
                                        </td>
                                       <td class="d-flex align-items-center justify-content-between" style="width: 16%;">
                                        <div class="m-auto"><?php echo date('F j, Y', strtotime($row['expected_delivery']));  ?></div>
                                       </td>
                                        <td class=" fw-bolder mt-4" id="subtotal" >
                                            <p class="text-end">₱<?php echo number_format($row['total_amount']); ?></p>
                                            <?php 
                                                if($row['status'] == "Undelivered"){
                                                    echo "<button id='receive' class='receive-btn rounded-3' type='button' style='background-color:#FFD600; padding: 2px 15px; border:none;'>Receive Order</button>";
                                                    

                                                }
                                               else{
                                                    echo "<h6 style='color: #F39034;'>Received</h6>";
                                              } ?>
                                        
                                        </td>
                                        <td><form id="formOrder" method="post" action="update_order.php">
                                            <!--  -->

                                            <div class="modal fade" id="confirmation"  tabindex="-1" aria-labelledby="quantityLimitModalLabel" aria-hidden="true" >
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content" style="background-color:#F7EEE3;">
                                                        <div class="modal-header" style="border-bottom:none;">
                                                            <h5 class="modal-title" style="margin-left: 176px;" id="quantityLimitModalLabel">Confirmation!</h5>
                                                            <button type="button"  class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body p-0" style=" width: 87%; margin:auto;">
                                                            <!-- <h5 class="pt-3">Enter Amount</h5>
                                                            <input id="numberInput" oninput="formatNumber(this)" type="text" name="amount" class="w-100 rounded-3 mt-2" style="border: none; padding: 10px;" placeholder="Enter Amount">

                                                            <button type="submit" name="btnDeposit" class="btn w-100 fw-bolder mt-4" style="background-color:#FFD600 ; color:black;"  data-bs-dismiss="modal">Deposit</button>
                                                            <button type="button" class="btn w-100 fw-bolder mt-3" style="background-color:#EDD7B8 ; color:black;"  data-bs-dismiss="modal">Cancel</button> -->
                                                            <h4 class="text-center mt-2 mb-4 fs-6">
                                                            Have you received your order?
                                                            

                                                            <div class="form-group text-center mt-4">
                                                            <button type="button" class="btn" style="background-color:#F39034; color: white;" data-bs-dismiss="modal" aria-label="Close">No</button>
                                                                <button type="button" class="btn " style="background-color: #FFD600;"  id="yes">Yes</button>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer" style="border-top: none;">
                                                            
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <!--  -->
                                            <div class="modal fade" id="orderModal"  tabindex="-1" aria-labelledby="quantityLimitModalLabel" aria-hidden="true" >
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content" style="background-color:#F7EEE3;">
                                                        <div class="modal-header" style="border-bottom:none;">
                                                            <h5 class="modal-title" style="margin-left: 156px;" id="quantityLimitModalLabel">Rate your item!</h5>
                                                            <button type="button" id="xBtn" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body p-0" style=" width: 87%; margin:auto;">
                                                            <!-- <h5 class="pt-3">Enter Amount</h5>
                                                            <input id="numberInput" oninput="formatNumber(this)" type="text" name="amount" class="w-100 rounded-3 mt-2" style="border: none; padding: 10px;" placeholder="Enter Amount">

                                                            <button type="submit" name="btnDeposit" class="btn w-100 fw-bolder mt-4" style="background-color:#FFD600 ; color:black;"  data-bs-dismiss="modal">Deposit</button>
                                                            <button type="button" class="btn w-100 fw-bolder mt-3" style="background-color:#EDD7B8 ; color:black;"  data-bs-dismiss="modal">Cancel</button> -->
                                                            <h4 class="text-center mt-2 mb-4">
                                                                
                                                            <input type="hidden" id="order_id" name="order_id" value="<?php  echo $row['order_id']; ?>">
                                                            <input type="hidden" id="Product_id" value="<?php echo $row['Product_ID']; ?>">
                                                                <i class="fas fa-star star-light submit_star mr-1" id="submit_star_1" data-rating="1"></i>
                                                                <i class="fas fa-star star-light submit_star mr-1" id="submit_star_2" data-rating="2"></i>
                                                                <i class="fas fa-star star-light submit_star mr-1" id="submit_star_3" data-rating="3"></i>
                                                                <i class="fas fa-star star-light submit_star mr-1" id="submit_star_4" data-rating="4"></i>
                                                                <i class="fas fa-star star-light submit_star mr-1" id="submit_star_5" data-rating="5"></i>
                                                                
                                                            </h4>
                                                            <div class="form-group">
                                                                <p>Write your reviews</p>
                                                                
                                                                <textarea name="user_review" id="user_review" rows="5" class="form-control" placeholder="Add a comment" style="resize: none;"></textarea>
                                                            </div>

                                                            <div class="form-group text-center mt-4">
                                                                <button type="button" class="btn w-100" style="background-color:#FFD600; font-weight:bold;"  id="save_review">Submit</button>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer" style="border-top: none;">
                                                            
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        </td>

                                        
                                    

                                    </tr>
                                
                                <?php  } ?>
                            </table>
                        </div>
                    

                    
                </div>
            </div>
        </div>
    </div>
    
    <script >

$(document).ready(function () {
    var rating_data = 0;

    // Handle click on the "Receive Order" button to open the modal
    $(".receive-btn").on('click', function () {
        var modal = new bootstrap.Modal(document.getElementById('confirmation'));
        modal.show();

        // Get the product ID from the current row's "Receive Order" button's closest parent
        var product_id = $(this).closest('tr').find('#Product_id').val();
        var order_id = $(this).closest('tr').find('#order_id').val();
        $('#order_id').val(order_id);
        // Pass the product ID to the modal or use it for AJAX later
        $('#Product_id').val(product_id); // Set the product_id input inside modal (if needed)
    });
    $("#yes").on('click', function () {
        
        var modal = new bootstrap.Modal(document.getElementById('orderModal'));
        $('#confirmation').modal('hide');
        modal.show();
        // Get the product ID from the current row's "Receive Order" button's closest parent
        var product_id = $(this).closest('tr').find('#Product_id').val();
        var order_id = $(this).closest('tr').find('#order_id').val();
        $('#order_id').val(order_id);
        // Pass the product ID to the modal or use it for AJAX later
        $('#Product_id').val(product_id); // Set the product_id input inside modal (if needed)
        
    });
    
    $("#xBtn").on('click', function () {
        $('#formOrder').submit();
    });

    

    

    // Mouse enter event for stars
    $(document).on('mouseenter', '.submit_star', function () {
        var rating = $(this).data('rating');
        reset_background();

        for (var count = 1; count <= rating; count++) {
            $('#submit_star_' + count).addClass('text-warning'); // Add 'text-warning' class to the stars
        }
    });

    // Mouse leave event for stars
    $(document).on('mouseleave', '.submit_star', function () {
        reset_background();

        // Highlight stars up to the selected rating
        if (rating_data > 0) {
            for (var count = 1; count <= rating_data; count++) {
                $('#submit_star_' + count).addClass('text-warning');
            }
        }
    });

    // Reset the star background
    function reset_background() {
        for (var count = 1; count <= 5; count++) {
            $('#submit_star_' + count).removeClass('text-warning'); // Remove 'text-warning' class
        }
    }

    // Handle the click on the stars to set the rating
    $(document).on('click', '.submit_star', function () {
        rating_data = $(this).data('rating');

        // Highlight stars up to the clicked star
        reset_background();
        for (var count = 1; count <= rating_data; count++) {
            $('#submit_star_' + count).addClass('text-warning');
        }
    });

    // Handle the save button click (submit the rating and review)
    $('#save_review').click(function () {
        var user_review = $('#user_review').val();
        var product_id = $('#Product_id').val(); // Get the product ID from the hidden input
        
        $('#formOrder').submit();
        $.ajax({
            url: "submit_rating.php",
            method: "POST", // Corrected 'mehod' to 'method'
            data: {
                rating_data: rating_data,
                user_review: user_review,
                product_id: product_id // Send product ID with the request
            },
            success: function (response) {
                // Handle the response (optional)
                load_rating_data();
                console.log(response);
                // Optionally, close the modal
                $('#orderModal').modal('hide');
            }
        });
    });
});



    
    
    </script>
</body>
</html>
        
