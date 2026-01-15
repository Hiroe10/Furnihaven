<?php
    session_start();
    
    if(!isset($_SESSION['id'])){
        header("location:login.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="../user/Forms/images/furnihaven2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/82b96b4a36.js" crossorigin="anonymous"></script>
    <style>
        .hidden {
            display: none !important;
        }

       
    </style>
</head>
<body>
    <?php 
    include 'header.php';
    ?>
    <div>
        <h2 class="text-center my-3">Dashboard</h2>
    </div>

    <div style="border: 1px solid black;" class="col-md-10 m-auto rounded-4">
        <div class="bg-black bg-gradient text-center rounded-top-4  m-auto">
        <button id="addPost" type="button" class="text-white text-decoration-none fs-5 fw-bold px-5 btn"><i class="fa-solid fa-plus text-white"></i> Add Product</button>
            <button id="viewProduct" type="button" class="text-white text-decoration-none fs-5 fw-bold px-5 btn"><i class="fa-solid fa-eye text-white"></i> View Product</button>
            <button id="viewUsers" type="button" class="text-white text-decoration-none fs-5 fw-bold px-5 btn"><i class="fa-solid fa-user text-white"></i> Users</button>
            <button id="viewOrders" type="button" class="text-white text-decoration-none fs-5 fw-bold px-5 bg-none btn"><i class="fa-solid fa-clock"></i> Pending Orders</button>
            <button id="viewdelivered" type="button" class="text-white text-decoration-none fs-5 fw-bold px-5 bg-none btn"><i class="fa-solid fa-truck text-white"></i> Delivered Orders</button>
        </div>
        <div  id="post" class="d-flex justify-content-center rounded-4">
            <iframe id="iframe" src="product/index.php" frameborder="0" class="col-md-12 rounded-4" height="430"></iframe>
        </div>

        <div id="orders" class=" d-flex justify-content-center rounded-4">
            <iframe  style="width: 95%;"  id="iframe2" src="orders.php" frameborder="0" class="hidden col-ml-12 rounded-4" height="430"></iframe>
        </div>

       

        <div id="products" class=" d-flex justify-content-center rounded-4">
            <iframe  style="width: 95%" id="iframe3" src="product.php" frameborder="0" class="hidden col-md-12 rounded-4" height="430"></iframe>
        </div>

        <div id="users" class="d-flex justify-content-center rounded-4">
            <iframe  style="width: 95%" id="iframe4" src="users.php" frameborder="0" class="hidden col-md-12 rounded-4" height="430"></iframe>
        </div>

        <div id="undelivered" class=" d-flex justify-content-center rounded-4">
            <iframe  style="width: 100%" id="iframe5" src="delivered.php" frameborder="0" class="hidden col-md-12 rounded-4" height="430"></iframe>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('addPost').addEventListener('click', function () {
                document.getElementById('post').classList.remove('hidden');
                document.getElementById('iframe').classList.remove('hidden');
                document.getElementById('products').classList.add('hidden');
                document.getElementById('iframe3').classList.add('hidden');
                document.getElementById('orders').classList.add('hidden');
                document.getElementById('iframe2').classList.add('hidden');
                document.getElementById('users').classList.add('hidden');
                document.getElementById('iframe4').classList.add('hidden');

                document.getElementById('undelivered').classList.add('hidden');
                document.getElementById('iframe5').classList.add('hidden');
            });

            document.getElementById('viewOrders').addEventListener('click', function () {
                document.getElementById('post').classList.add('hidden');
                document.getElementById('iframe').classList.add('hidden');
                document.getElementById('orders').classList.remove('hidden');
                document.getElementById('iframe2').classList.remove('hidden');
                document.getElementById('products').classList.add('hidden');
                document.getElementById('iframe3').classList.add('hidden');
                document.getElementById('users').classList.add('hidden');
                document.getElementById('iframe4').classList.add('hidden');

                document.getElementById('undelivered').classList.add('hidden');
                document.getElementById('iframe5').classList.add('hidden');
            });

            document.getElementById('viewProduct').addEventListener('click', function () {
                document.getElementById('post').classList.add('hidden');
                document.getElementById('iframe').classList.add('hidden');
                document.getElementById('orders').classList.add('hidden');
                document.getElementById('iframe2').classList.add('hidden');
                document.getElementById('products').classList.remove('hidden');
                document.getElementById('iframe3').classList.remove('hidden');
                document.getElementById('users').classList.add('hidden');
                document.getElementById('iframe4').classList.add('hidden');

                document.getElementById('undelivered').classList.add('hidden');
                document.getElementById('iframe5').classList.add('hidden');
            });

            document.getElementById('viewUsers').addEventListener('click', function () {
                document.getElementById('post').classList.add('hidden');
                document.getElementById('iframe').classList.add('hidden');
                document.getElementById('orders').classList.add('hidden');
                document.getElementById('iframe2').classList.add('hidden');
                document.getElementById('products').classList.add('hidden');
                document.getElementById('iframe3').classList.add('hidden');

                document.getElementById('users').classList.remove('hidden');
                document.getElementById('iframe4').classList.remove('hidden');

                document.getElementById('undelivered').classList.add('hidden');
                document.getElementById('iframe5').classList.add('hidden');
            });

            document.getElementById('viewdelivered').addEventListener('click', function () {
                document.getElementById('post').classList.add('hidden');
                document.getElementById('iframe').classList.add('hidden');
                document.getElementById('orders').classList.add('hidden');
                document.getElementById('iframe2').classList.add('hidden');
                document.getElementById('products').classList.add('hidden');
                document.getElementById('iframe3').classList.add('hidden');

                document.getElementById('users').classList.add('hidden');
                document.getElementById('iframe4').classList.add('hidden');

                document.getElementById('undelivered').classList.remove('hidden');
                document.getElementById('iframe5').classList.remove('hidden');
            });
        });
    </script>
</body>
</html>
