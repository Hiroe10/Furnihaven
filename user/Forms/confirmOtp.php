<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password - FurniHaven</title>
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
      <?php session_start();
        $warning = "";
        if(isset($_POST['submitOTP'])){
            include 'db.php';
            $email = $_SESSION['email'];
            $query = "SELECT OTP FROM user WHERE email ='$email'";

            $result = mysqli_query($connection,$query);

            $row = mysqli_fetch_assoc($result);
            $otp = $_POST['otp'];
            $real_otp = $row['OTP'];
            if($otp != $real_otp){
                $warning = "OTP is incorrect";
            }else{
                header("location:newpassword.php");
            }
}
    ?>
       
        <form action="" method="post">
        <h1 style="text-align: center; ">We sent your OTP</h1>
        <p style="font-size: 18px;letter-spacing:3px; text-align:center; margin-top: 30px; margin-bottom: 30px;">Enter the OTP below</p>
        <center> <p style="color:red;"><?php   echo $warning; ?></p></center>
        <input type="number" maxlength="4" name="otp" placeholder="Enter OTP">
        <button name="submitOTP" type="submit">Submit</button>
        <center style="margin-top: 20px;"><a style="color:blue;"  href="login.php">Cancel</a></center>
    </form>
      </div>
    </div>
  </div>
</body>
</html>
