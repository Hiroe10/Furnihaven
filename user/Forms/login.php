<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - FurniHaven</title>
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
<?php
session_start();
if(isset($_SESSION['user_id'])){
  header("location: ../index.php");
}
include "db.php"; 
$warning = "";
$email = $password = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['btnLogin'])) {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        if (!empty($email) && !empty($password)) {
            $query = "SELECT * FROM user WHERE email=?";
            $stmn = mysqli_stmt_init($connection);

            if (mysqli_stmt_prepare($stmn, $query)) {
                // Bind the email parameter and execute the query
                mysqli_stmt_bind_param($stmn, "s", $email);
                mysqli_stmt_execute($stmn);
                
                // Get the result and fetch the user's data
                $result = mysqli_stmt_get_result($stmn);

                

                // Check if the user exists
                if ($row = mysqli_fetch_assoc($result)) {
                    // Compare the entered password with the hashed password from the database
                    if (password_verify($password, $row['password'])) {
                        // Password is correct, start the session and redirect
                        $_SESSION['firstname'] = $row['firstname'];
                        $_SESSION['lname'] = $row['lastname'];
                        $_SESSION['user_id'] = $id = $row['id'];
                        $_SESSION['email'] = $row['email'];
                        
                        $query2 = "SELECT * FROM cart WHERE user_id = '$id'";
                        $result2 = mysqli_query($connection,$query2);
                        $row2 = mysqli_fetch_assoc($result2);
                        $_SESSION['cart_id'] = $row2['cart_id'];  
                        header("Location: ../index.php"); 
                        exit();
                    } else {
                        // Invalid credentials
                        $warning = "Wrong Password";
                    }
                } else {
                    // Invalid credentials (no such user)
                    $warning = "Invalid Credentials";
                }
            } else {
                $warning = "Database error: Unable to prepare the statement.";
            }
        } else {
            // Check if email or password is empty
            if (empty($email)) $warning = "Please Enter Email";
            else if (empty($password)) $warning = "Please Enter Password";
        }
    }
}
?>

  <div class="background">
    <header>
      <nav class="navbar">
        <a href="../index.php">
          <div class="navi">
            <img src="images/furnihaven.png" alt="FurniHaven Logo" style="width: 70px;">
            <h1>FURNIHAVEN</h1>
          </div>
        </a>
       
      </nav>
    </header>

    
    <div class="left-section">
      <div class="brand">
        <img src="images/furnihaven.png" alt="FurniHaven Logo" class="logo" style="width: 500px;">
        <p>Discover the Art of Comfortable Living</p>
      </div>
    </div>

    <div class="right">
      <div class="login-form">
        <h2>Log In</h2>
        <center><p class="warning"><?php echo $warning; ?></p></center>
        <form method="POST" action="">
          <input type="email" id="email" name="email" placeholder="Email@domain.com" value="<?php echo $email; ?>">
          <input type="password" id="password" name="password" placeholder="Password" value="<?php echo $password; ?>" >
          <button type="submit" name="btnLogin">Log In</button>
          <div class="links">
            <a href="forgotpassword.php">Forgot Password</a> 
            <p>______________________________________________________</p> <br> 
            <p>Don't have an account? <a href="signup.php">Sign up</a></p>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
