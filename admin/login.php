<?php
session_start(); // Start session to manage login state

// Database configuration
$host = 'localhost'; // Database host
$username = 'root'; // Database username
$password = ''; // Database password
$dbname = 'furnihavendb'; // Replace with your database name

// Initialize connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$error = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['username'];
    $password_input = $_POST['password'];

    // Prevent SQL Injection
    $email = $conn->real_escape_string($email);
    
    // Query to fetch user
    $sql = "SELECT * FROM admin WHERE username = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        // Check if the password matches
        if ($password_input == $user['password']) { 
            // For security, consider using `password_verify()` for hashed passwords
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: mystore.php"); // Redirect to dashboard after successful login
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that username.";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="../user/Forms/images/furnihaven2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-light" style="background-color:#EADDCD;">
    <div class="container-fluid text-black">
        <a href="../admin/mystore.php" class="text-decoration-none text-black d-flex navbar-brand myacc">
            <img id="company-pic" src="../user/Forms/images/furnihaven.png" alt="FurniHaven Logo" style="width: 50px;">
            <h3 class="my-auto" id="company">FURNIHAVEN</h3>
        </a>
    </div>
</nav>

<div class="container my-5" style="margin-top: 0px;">
    <div class="row justify-content-center align-items-center">
        <div class="col-4">
            <h2 class="text-center mb-4">Admin Login</h2>
            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-dark w-100">Login</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
