<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup - FurniHaven</title>
  <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
  <link rel="stylesheet" href="style.css">
  <style>
    @media only screen and (max-width: 600px) {
      * {
        overflow: hidden;
      }
      .right-section {
        margin:  auto;
        width: 90%;
      }
      .background {
        width: 100%;
      }
    }
    @media only screen and (max-width: 768px) {
      * {
        overflow: hidden;
      }
      #right-section {
        margin: auto;
      }

      .right-section input{
        padding: 13px;
        margin-bottom: 6px;
      }

      .right-section button{
        padding:13px
      }
    }

    input{
    outline: none;
  }
    @media only screen and (max-width: 1400px) {
      .left-section {
        display: none;
      }
      .right-section {
        margin: auto;
        left: 0;
        right: 0;
      }
    }
    .strength-message {
      font-size: 14px;
      margin-top: 5px;
    }
    .weak {
      color: red;
    }
    .medium {
      color: orange;
    }
    .strong {
      color: green;
    }
  </style>
</head>
<body>
<?php 
    session_start();
    include "db.php";
    $warning = "";
    
    $firstname = $lastname = $email = "";
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['btnRegister'])) {
            $_SESSION['reg_fname'] = $firstname = $_POST['firstname'];
            $_SESSION['reg_lname'] = $lastname = $_POST['lastname'];
            $_SESSION['reg_email'] = $email = $_POST['email'];
            $_SESSION['reg_pass'] = $password = $_POST['password'];

            $query1 = "SELECT * FROM user WHERE email = '$email'";
            $result = mysqli_query($connection,$query1);

            
            if($result->num_rows > 0){
                $warning = "Email Already Taken";
            }
            else{
             
             header("location: sendOtpReg.php");
            }

           
        }
    }
    ?>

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

    <div id="right-section" class="right-section">
      <div class="signup-form">
        <h2>Sign Up</h2>
        <form action="" method="post">
          <center><span style="color:red;"><?php echo $warning; ?></span></center>
          <input type="text" name="firstname" value="<?php echo $firstname; ?>" placeholder="First Name" required>
          <input type="text" name="lastname" value="<?php echo $lastname; ?>" placeholder="Last Name" required>
          <input type="email" name="email" placeholder="Email" value="<?php echo $email; ?>" required>
          <input type="password" name="password" id="password"  placeholder="Password" required>
          <p id="strength-message" class="strength-message"></p>
          <button type="submit" name="btnRegister" id="btnRegister" disabled>Sign Up</button>
          <div class="links">
            <p>Already have an account? <a href="login.php">Login</a></p>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    
    document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('password');
    const strengthMessage = document.getElementById('strength-message');
    const registerButton = document.getElementById('btnRegister');

    // Function to check password strength
    function checkPasswordStrength(password) {
      const strength = {
        weak: /^(?=.*[a-zA-Z]).{6,}$/, // At least 6 characters with letters
        medium: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/, // At least 8 characters with letters, numbers
        strong: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{10,}$/ // At least 10 characters with letters, numbers, special characters
      };

      if (strength.strong.test(password)) {
        return 'strong';
      } else if (strength.medium.test(password)) {
        return 'medium';
      } else if (strength.weak.test(password)) {
        return 'weak';
      }
      return 'invalid';
    }

    // Event listener for password input
    passwordInput.addEventListener('input', () => {
      const password = passwordInput.value;
      const strength = checkPasswordStrength(password);

      if (strength === 'strong') {
        strengthMessage.textContent = 'Strong password';
        strengthMessage.className = 'strength-message strong';
        registerButton.disabled = false;
      } else if (strength === 'medium') {
        strengthMessage.textContent = 'Medium strength: Add special characters for a stronger password';
        strengthMessage.className = 'strength-message medium';
        registerButton.disabled = false;
      } else if (strength === 'weak') {
        strengthMessage.textContent = 'Weak: Use at least 8 characters, including upper and lowercase letters, numbers, and special symbols.';
        strengthMessage.className = 'strength-message weak';
        registerButton.disabled = true;
      } else {
        strengthMessage.textContent = 'Invalid password: Minimum 6 characters required.';
        strengthMessage.className = 'strength-message weak';
        registerButton.disabled = true;
      }
    });
  });
  
  </script>
</body>
</html>