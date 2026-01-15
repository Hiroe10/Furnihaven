<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom styling */
        .thank-you-popup {
            max-width: 400px;
            background-color: #fdf6ee;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin: 250px auto;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .thank-you-popup h4 {
            color: #ff914d;
            font-weight: bold;
        }
        .thank-you-popup p {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .btn-custom {
            background-color: #ffd60a;
            border: none;
            color: #000;
            font-weight: bold;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 5px;
        }
        .btn-custom:hover {
            background-color: #f8c300;
        }
        .btn-outline-custom {
            background-color: #f5e2cc;
            color: #000;
            font-weight: bold;
            padding: 10px 20px;
            margin: 5px;
            border-radius: 5px;
            border: none;
        }
        .btn-outline-custom:hover {
            background-color: #e6d4c2;
        }
        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #000;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include 'header2.php'; ?>
    <!-- Thank You Popup -->
     <div  class="100vh;">
    <div class="thank-you-popup 100vh p-5" >
        
        <h4>Thank you for your purchase!</h4>
        <p>Your order has been successfully placed.</p>
        <div>
            <a href="living.php" class="text-decoration-none text-black btn-outline-custom">Shop More</a>
            <a href="myorders.php" class="text-decoration-none text-black btn-custom">View order</a>
        </div>
    </div>
    </div>

    <?php
        include "footer.php";
    ?>

    <!-- Bootstrap JS and dependencies (Optional if needed for buttons or JS functionality) -->
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body> -->
</html>
