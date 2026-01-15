<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - FurniHaven</title>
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

    #myprofile{
        color: black;
    }

    #myaddress, #myorders,#profileout{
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

    #conte .group{
        width:48%;
    }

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

    #conte .group{
        width:100%;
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
                                        <a href="" class="me-2 px-4 rounded-5 fw-bolder"  style="text-decoration:none; height: 25px; color:black; background-color:#FFD600;">DEPOSIT</a>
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
                                            <a href="myprofile.php" class="rounded-4 d-flex align-items-center text-decoration-none fw-bold px-3 py-2" style="background-color: #FFD600; color: #8F715B;">
                                                PROFILE
                                                <img src="profile2.png" alt=""  width="25px" height="25px" class="ms-auto">
                                            </a>
                                        </li>
                                        <li class="rounded-4" style="box-shadow: 3px 3px 1px 2px #D7DBDE; margin-bottom: 15px;">
                                            <a href="myorders.php" class=" rounded-4 d-flex align-items-center text-decoration-none fw-bold px-3 py-2 bg-white" style="color: #8F715B;">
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
                    <h2>Personal Information</h2>

                    <form class="rounded-4 mt-4 w-100" action="deposit.php" method="post" style="background-color:#f1f1f1; padding: 20px;">
                       
                        <h3 class="mb-3">E-Wallet</h3>
                        <div class="d-flex align-items-center w-100">
                            <div class="e-wallet pt-4 ps-3 rounded-5  " style="background-color:  #fff;  height:170px;">
                                        <div class="d-flex justify-content-between">
                                            <h5 style="color: #a6a6a6;">Total Balance</h5>
                                            
                                        </div>
                                        <h2 class="mt-3">₱ <?php echo number_format($row['balance'],0); ?></h2>
                            </div>

                            <div class="ms-5 d-flex align-items-center ">
                                <div>
                                <button class="rounded-5 mt-4" type="button" id="depositBtn"  style="padding: 10px; border: 3px solid black"><img src="t.webp" alt="" width="30" height="30"></button>
                                <p>DEPOSIT</p>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="DepositModal" tabindex="-1" aria-labelledby="quantityLimitModalLabel" aria-hidden="true" >
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="background-color:#F7EEE3;">
                                    <div class="modal-header" style="border-bottom:none;">
                                        <h5 class="modal-title" style="margin-left: 186px;" id="quantityLimitModalLabel">DEPOSIT</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-0" style="border-top: 3px solid #AD8C6F; width: 87%; margin:auto;">
                                        <h5 class="pt-3">Enter Amount</h5>
                                        <input id="numberInput"required oninput="formatNumber(this)" type="text" name="amount" class="w-100 rounded-3 mt-2" style="border: none; padding: 10px;" placeholder="Enter Amount">

                                        <button type="submit" name="btnDeposit" class="btn w-100 fw-bolder mt-4" style="background-color:#FFD600 ; color:black;"  >Deposit</button>
                                        <button type="button" class="btn w-100 fw-bolder mt-3" style="background-color:#EDD7B8 ; color:black;"  data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                    <div class="modal-footer" style="border-top: none;">
                                        
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        
                    </form>

                    <form class="rounded-4 mt-4" method="post" action="update_info.php" style="background-color:#f1f1f1; padding: 20px;">
                        <h3 class="mb-3">My Information</h3>
                        <div id="conte">
                            <div class="group">
                                <p class="mb-2">First Name</p>
                                <input required id="fname" name="fname" class="rounded-3" style="width: 100%; border:none; padding: 10px;  background-color:white;" type="text" value="<?php echo $row['firstname']; ?>" disabled>
                            </div>

                            <div class="group">
                                <p class="mb-2">Last Name</p>
                                <input required name="lname" class="rounded-3" style="width: 100%; border:none; padding: 10px;  background-color:white;" type="text" value="<?php echo $row['lastname']; ?>" disabled>
                            </div>

                           
                           
                        </div>
                        <div class="text-end mt-4">
                            <button id="editBtn" type="button" class="rounded-5" style="border: none; background-color: #FFD600; font-weight: 600; width: 150px; padding:3px;">EDIT</button>
                            <button name="btnsave" id="saveDtls" type="submit" class="rounded-5" style="border: none; background-color: #FFD600; font-weight: 600; width:150px; padding: 3px;" disabled>SAVE DETAILS</button>
                        </div>
                        
                    </form>
                    <?php 

$confirm = $newpass = $currpass = $user_pass = $row['password'];
                            $warning = "";

                            if($_SERVER['REQUEST_METHOD'] == "POST"){
                                if(isset($_POST['savepass'])){
                                    
                                    

                                    $currpass = $_POST['current_pass'];

                                    $newpass = $_POST['new_pass'];

                                    $confirm = $_POST['confirm_pass'];
                                    
                                   
                                    if(!password_verify($currpass,$user_pass)){
                                        $warning = "Wrong password";
                                    }else if($newpass != $confirm){
                                        $warning = "Confirm password didn't match";
                                    }else{
                                        $hash = password_hash($newpass,PASSWORD_DEFAULT);
                                        $query10 = "UPDATE user SET password = ? WHERE id = '$id'";
                                        $stmn = mysqli_stmt_init($connection);

                                        mysqli_stmt_prepare($stmn, $query10);
                                        mysqli_stmt_bind_param($stmn, "s", $hash);

                                        mysqli_stmt_execute($stmn) ;
                                            
                                        
                                        mysqli_stmt_close($stmn);
                                    }
                                }
                            }

                        ?>

                    <form class="rounded-4 mt-4" action="" method="post" style="background-color:#f1f1f1; padding: 20px;">
                        
                        <h3 class="mb-3">Change Password</h3>
                        <center><span style="color:red;"><?php  echo $warning;; ?> </span></center>
                        <div class="mt-2" id="conte2">
                            <div class="group">
                                <p  class="mb-2">Current password</p>
                                <input required id="currpass" value="" name="current_pass" class="rounded-3" style="width: 100%; border:none; padding: 10px;  background-color:white;" type="password" placeholder="Enter current password" disabled>
                            </div>

                            <div class="group">
                            <p class="mb-2">New password</p>
                                <input required class="rounded-3" name="new_pass" style="width: 100%; border:none; padding: 10px; background-color:white;" type="password" placeholder="Enter new password" disabled>
                                <small id="passwordStrength" class="text-muted">Strength: </small> <!-- Strength indicator -->
                            </div>

                            <div class="group">
                                <p class="mb-2">Confirm password</p>
                                <input required class="rounded-3 " value="" name="confirm_pass" style="width: 100%; border:none; padding: 10px; background-color:white;" type="password"  placeholder="Confirm new password"  disabled>
                            </div>
                           
                        </div>

                        
                        <div class="text-end mt-4">
                            <button id="changepass" type="button" class="rounded-5" style="border: none; background-color: #FFD600; font-weight: 600; width: 150px; padding:3px;">CHANGE</button>
                            <button id="cancel" type="button" class="rounded-5 d-none" style="border: none; background-color: #FFD600; font-weight: 600; width:150px; padding: 3px;" >CANCEL</button>
                            <button id="savepass" name="savepass" type="submit" class="rounded-5" style="border: none; background-color: #FFD600; font-weight: 600; width:150px; padding: 3px;" disabled>SAVE</button>
                            
                        </div>

                       

    
                        
                    </form>

                    
                </div>
            </div>
        </div>
    </div>
   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script >
document.getElementById("depositBtn").addEventListener('click',function(){
            var modal = new bootstrap.Modal(document.getElementById('DepositModal'));
            modal.show();
        });

        // 

        $('#editBtn').on('click',function(){
            $('#conte').find('input').prop('disabled',false);
            $(this).prop('disabled',true);
            $('#fname').focus();
            $('#saveDtls').prop('disabled',false);
        })

        $('#changepass').on('click',function(){
            $('#conte2').find('input').prop('disabled',false);
            $(this).addClass('d-none');
            $('#currpass').focus();
            $('#savepass').prop('disabled',false);
            $('#cancel').removeClass('d-none');
        })

        $('#cancel').on('click',function(){
            $('#conte2').find('input').prop('disabled',true);
            $(this).addClass('d-none');
            $('#currpass').focus();
            $('#savepass').prop('disabled',false);
            $('#changepass').removeClass('d-none');
            $('span').text("");
        })

        
        function formatNumber(input) {
      // Remove non-digit characters
      let value = input.value.replace(/\D/g, '');
      
      // Add commas for every three digits
      value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ',');

      // Update the input field with the formatted value
      input.value = value;
    }




    document.getElementById("changepass").addEventListener("click", function () {
        document.getElementById("conte2").querySelectorAll("input").forEach(input => input.disabled = false);
        this.classList.add("d-none");
        document.getElementById("currpass").focus();
        document.getElementById("savepass").disabled = true; // Initially disable the save button
        document.getElementById("cancel").classList.remove("d-none");
    });

    document.getElementById("cancel").addEventListener("click", function () {
        document.getElementById("conte2").querySelectorAll("input").forEach(input => input.disabled = true);
        this.classList.add("d-none");
        document.getElementById("savepass").disabled = true; // Disable save button
        document.getElementById("changepass").classList.remove("d-none");
        document.querySelector("span").innerText = "";
    });

    function checkPasswordStrength(password) {
        let strengthText = "";
        const saveButton = document.getElementById("savepass");

        // Regex for different strength levels
        const strongRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/; // Strong: Minimum 8 chars, uppercase, lowercase, number, special char
        const mediumRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d@$!%*?&]{6,}$/; // Medium: Minimum 6 chars, uppercase, lowercase, number

        if (strongRegex.test(password)) {
            strengthText = "Strong";
            saveButton.disabled = false;
        } else if (mediumRegex.test(password)) {
            strengthText = "Medium";
            saveButton.disabled = false;
        } else {
            strengthText = "Weak";
            saveButton.disabled = true;
        }

        document.getElementById("passwordStrength").innerText = strengthText;
    }

    // Attach the event listener to the new password input
    const newPasswordInput = document.querySelector("input[name='new_pass']");
    newPasswordInput.addEventListener("input", function () {
        checkPasswordStrength(this.value);
    });



        
    </script>
 
    
</body>

</html>