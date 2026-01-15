<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Address - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
     #myaddress{
        color: black;
    }

    #myprofile, #myorders,#profileout{
        color: white;
    }
    .left{
        position: fixed;
        left: 20px;
        top: 100px;
        bottom: 20px;
        z-index: 0;
    }
    li{
        margin: 0px;
    }

    .right{
        left: 200px;
        position:relative;
        right: 80px;
        top: 20px;
        margin-bottom: 100px;
        /* border: 1px solid black; */
    
    }
    .e-wallet{
        width: 40%;
    }
    input:focus{
        outline: none;
    }
   
    .group{width: 30%;}

    input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }
        #conte{
           display: flex;
           justify-content: space-between;
        }
        
        #conte2{
                display: flex;
                justify-content: space-between;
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
            width: 90%;
            right: 0;
            left: 0;
            margin-top: 100px;
            bottom: 0;
           
           }
           .group{width: 100%;}

           div.nav-menu{
        display: flex;
        

        
    }
    
    form input{
            width: 100%;
           }
        }

        .right{
            
            margin-top: 50px;
            
           
           }

        #conte2 input{
            width: 100%;
        }

        @media screen and (max-width: 426px) {
            #conte{
                display: block;
                
            }

            #conte2{display: block;}
            .e-wallet{
        width: 50%;
    }
        }

        .information input{
        margin-bottom: 20px;
    }

    .information input:focus{
        outline: none;
    }
    

    
    @media screen and (max-width: 768px) { 
        .right{
            margin-top:50px;
            padding-top:50px;
        }

       
    }
        

</style>
<body>
    <div class="container-fluid" style="margin-top: 80px;">
        <div class="col-lg-12">
            <div class="row">
                <div class="left col-lg-3  m-auto" >
                    
                    <div class=" pt-4 ps-3 rounded-4" style="background-color: #f1f1f1; height:100%; position: relative;">
                        <div class="welcome pt-4 ps-3 rounded-4" style="background-color: #EADDCD; height:170px; position: absolute; width: 102%; left: -5px; top: 0; right: 0; margin: auto;">
                            <div style="position: absolute; width: 90%;">
                                <h3 >Welcome, <?php echo $row['firstname']; ?></h3>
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
                                            <a href="myorders.php" class=" rounded-4 d-flex align-items-center text-decoration-none fw-bold px-3 py-2 bg-white" style=" color: #8F715B;">
                                                ORDERS
                                                <img src="cart.png" alt="" width="25px" height="25px" class="ms-auto">
                                            </a>
                                        </li>
                                        
                                        <li class="rounded-4" style="box-shadow: 3px 3px 1px 2px #D7DBDE; margin-bottom: 15px;">
                                            <a href="" class="rounded-4 d-flex align-items-center text-decoration-none fw-bold px-3 py-2 " style="background-color: #FFD600; color: #8F715B;">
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
                    <h2>My Address</h2>
                    <?php 
    include "Forms/db.php";
    // if($_SERVER['REQUEST_METHOD'] == 'POST'){
       
    $id = $_SESSION['user_id'];
    if(isset($_POST['btnsave'])){
        $total_amount = 0;
        $province = $_POST['province'];
        $city = $_POST['city'];
        $baranggay = $_POST['baranggay'];
        $ext = $_POST['ext'];
        $postal = $_POST['postal'];

        $query1 = "UPDATE user SET province = '$province', city = '$city', baranggay = '$baranggay', extension = '$ext', postal = '$postal' WHERE id = '$id'";

        mysqli_query($connection,$query1);
    }
?>

                    <form class="rounded-4 mt-4" method="post" action="" style="background-color:#f1f1f1; padding: 20px;">
                        <h3 class="mb-3">Shipping Information</h3>
                        <div class="information">
                    
                    
                    <div class="d-flex justify-content-between">
                        <input type="text" value="Philippines" style="width: 49%; padding: 15px; background-color:white; border:none; font-weight: 500; border-radius: 10px;" disabled>
                        <input type="text" name="province" value="<?php echo $row['province']; ?>" placeholder="Province" style="width: 49%; padding: 15px;  border:none; font-weight: 500; border-radius: 10px;" disabled class="bg-white" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <input type="text" name="city" value="<?php echo $row['city']; ?>" placeholder="City"  style="width: 49%; padding: 15px;  border:none; font-weight: 500; border-radius: 10px;" disabled class="bg-white" required>
                        <input type="text" name="baranggay" value="<?php echo $row['baranggay']; ?>" placeholder="Barangay" style="width: 49%; padding: 15px;  border:none; font-weight: 500; border-radius: 10px;" disabled class="bg-white" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <input type="text" name="ext" value="<?php echo $row['extension']; ?>" placeholder="House No./ Lot No. / Street Name"  style="width: 49%; padding: 15px;  border:none; font-weight: 500; border-radius: 10px;" disabled class="bg-white" required>
                        <input type="number" name="postal" value="<?php echo $row['postal']; ?>" placeholder=" Postal No." style="width: 49%; padding: 15px;  border:none; font-weight: 500; border-radius: 10px;" disabled class="bg-white" required>
                    </div>

                    <div class="text-end mt-4">
                            <button id="editBtn" type="button" class="rounded-5" style="border: none; background-color: #FFD600; font-weight: 600; width: 150px; padding:3px;">EDIT</button>
                            <button name="btnsave" id="saveDtls" type="submit" class="rounded-5" style="border: none; background-color: #FFD600; font-weight: 600; width:150px; padding: 3px;" disabled>SAVE DETAILS</button>
                        </div>

                    </form>
                </div>
                        
                    
                    
                </div>
            </div>
        </div>
    </div>
   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script >


     
        // 

        $('#editBtn').on('click',function(){
            $('.right').find('input').prop('disabled',false);
            $(this).prop('disabled',true);
            $('#fname').focus();
            $('#saveDtls').prop('disabled',false);
        })

       


        
    </script>
 
    
</body>

</html>