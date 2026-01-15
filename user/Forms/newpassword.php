<?php 
   
?>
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
<style>
  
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
    <?php session_start();
        include "db.php";

        $warning = "";
        $email = $_SESSION['email'];
        if(isset($_POST['resetpass'])){
            $newpass = $_POST['newpass'];
            $conpassword = $_POST['conpass'];

            if($newpass != $conpassword){
                $warning = "Password doesn't not match";
            }else{

              $hash = password_hash($newpass,PASSWORD_DEFAULT);
              $query10 = "UPDATE user SET password = ? WHERE email = '$email'";
              $stmn = mysqli_stmt_init($connection);

              mysqli_stmt_prepare($stmn, $query10);
              mysqli_stmt_bind_param($stmn, "s", $hash);

              mysqli_stmt_execute($stmn) ;
                  
              
              mysqli_stmt_close($stmn);
                header("location: login.php");
            }
        }


    ?>
    <div class="right" style="height: auto;">
      <div class="login-form" >
        

        <form action="newpassword.php" method="post">
        <h1 style="text-align: center; ">Change Password</h1>
        <center><p style="color:red; margin: 10px 0"><?php echo $warning; ?></p></center>
        <input type="password" name="newpass" placeholder="Enter new password">
        <input type="password" name="conpass" placeholder="Confirm new password">
        <button name="resetpass" type="submit">Reset Password</button>
        <center style="margin-top: 20px;"><a style="color:blue;"  href="login.php">Cancel</a></center>
    </form>
      </div>
    </div>
  </div>
</body>
</html>
