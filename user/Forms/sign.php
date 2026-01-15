<?php
 session_start();
  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;

  require 'phpmailer/src/Exception.php';
  require 'phpmailer/src/PHPMailer.php';
  require 'phpmailer/src/SMTP.php';


 include "db.php";
 
 if(!isset($_SESSION['reg_fname'])){
    header("location: signup.php");
 }else{
    $reg_otp = $_SESSION['RegOTP'];
    $firstname = $_SESSION['reg_fname'];
    $lastname = $_SESSION['reg_lname'];
    $email = $_SESSION['reg_email'];
    $password = $_SESSION['reg_pass'];
    
 }



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup - FurniHaven</title>
  <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/x-icon" href="../Forms/images/furnihaven2.png">

</head>
<style> input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }
  
  input{
    outline: none;
  }
  @media only screen and (max-width: 600px) {
    *{
    overflow: hidden;
  }
  
  .right{
    
    margin: auto;
    width: 90%;
    
  }

  .background{
    width: 100%;
  }
  }
  @media only screen and (max-width: 768px) {
  /* For mobile phones: */
  
  *{
    overflow: hidden;
  }
  
  .right{ 
    
    margin: auto;
    
    
  }

  
}

@media only screen and (max-width: 1400px) {
  .left-section{
    display: none;
  }

  .right{
   
   margin: auto;
   left: 0;
   right: 0;
   
   
 }
}
</style>
<body>

  <div class="background">
    <header>
      <nav class="navbar">
        <div class="navi">
          <img src="images/furnihaven.png" alt="FurniHaven Logo" style="width: 70px;">
          <h1>FURNIHAVEN</h1>
        </div>
      </nav>
    </header>

    
    <div class="left-section">
      <div class="brand">
        <img src="images/furnihaven.png" alt="FurniHaven Logo" class="logo" style="width: 500px;">
        <p>Discover the Art of Comfortable Living</p>
      </div>
    </div>
   
    <div class="right" style="height: auto;">
      <div class="login-form" >
      <?php 
        $warning = "";
        if(isset($_POST['submitOTP'])){
            include 'db.php';
           
            
            $otp = $_POST['otp'];

            if($otp != $reg_otp){
                $warning = "OTP is incorrect";
            }else{
                $hash = password_hash($password,PASSWORD_DEFAULT);
                $query = "INSERT INTO user (firstname, lastname,email,password) VALUES (?, ?, ?, ?)";
                $stmn = mysqli_stmt_init($connection);

                mysqli_stmt_prepare($stmn, $query);
                mysqli_stmt_bind_param($stmn, "ssss", $firstname, $lastname, $email, $hash);

                mysqli_stmt_execute($stmn) ;
                    
                
                mysqli_stmt_close($stmn);

                echo "
                <script>
                    alert('You Successfully Registered');
                    window.location.href='login.php';
                </script>
                ";   

                $query3 = "SELECT id FROM user ORDER BY id DESC ";

                $result3 = mysqli_query($connection,$query3);

                $row3 = mysqli_fetch_assoc($result3);

                $user_id = $row3['id'];

                $query4 = "INSERT INTO cart (user_id) VALUE ('$user_id')";

                mysqli_query($connection,$query4);
            }
}
    ?>
       
        <form action="" method="post">
        <h1 style="text-align: center; ">Verify your account</h1>
        <p style="font-size: 18px;letter-spacing:3px; text-align:center; margin-top: 20px; margin-bottom: 30px;">Enter the OTP below</p>
        <center> <p style="color:red;"><?php   echo $warning; ?></p></center>
        <input type="number" name="otp" placeholder="Enter OTP">
        <button name="submitOTP" type="submit">Submit</button>
        <center style="margin-top: 20px;"><a style="color:blue;"  href="signup.php">Cancel</a></center>
    </form>
      </div>
    </div>
  </div>
</body>
</html>

