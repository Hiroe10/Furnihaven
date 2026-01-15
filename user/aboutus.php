<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <style>
       #office, #outdoor, #dining, #bedroom, #living{
            
            color: #FFD600;
        }
        .containers {
            display: flex;
            flex-wrap: wrap;
            width: 100%;
        
            justify-content: center;
            gap: 10px; 
        }
        .containers .image-section {
            width: 50%; 
           
          
        }
        .containers .image-section img {
            max-width: 100%;
            height: auto;
          
        }
        .containers .text-section {
            width: 48%; 
            padding: 10px; 
            margin-top:30px;
        }
        .containers  h1 {
            font-size: 3rem;
            margin-bottom: 25px; 
        }
        .containers p {
            margin: 8px 0; 
            line-height: 3;
            font-size: 18px;
        }
        .containers  a {
            display: inline-block;
            margin-top: 15px; 
            padding: 10px 20px;
            background-color: #000;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }
        .containers  a:hover {
            background-color: #444;
        }
        @media (max-width: 1024px) {
            .containers .image-section, .text-section {
                width: 100%;
                text-align: center;
            }
            .containers h1 {
                font-size: 2.5rem;
            }
            .containers  p {
                font-size: 16px;
            }

            .containers .text-section{
                width: 100%;
            }
        }
        @media (max-width: 768px) {
            .containers .image-section, .text-section {
                width: 100%;
                text-align: center;
            }
            .containers  h1 {
                font-size: 2rem;
            }
            .containers p {
                font-size: 14px;
            }
            .containers {
                padding: 10px;
            }
        }
    </style>
    <?php
    include "header.php";
    ?>
</head>
<body style="font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5e4d6;
            color: #000;
          ">
    
    <div class="containers" style="margin-bottom: 50px; margin-top: 150px;">
      
        <div class="image-section">
            <img src="au.png" alt="Modern living room with furniture">
        </div>

    
        <div class="text-section">
            <h1>ABOUT US</h1>
            <p>Welcome to FurniHaven, your ultimate destination for stylish, functional, and high-quality furniture. At FurniHaven, we believe that furniture is more than just a necessity—it’s the heart of your home.
                Our mission is to help you create spaces that inspire comfort, joy, and personal style, one piece at a time.</p>
            <p>Founded in 1995, FurniHaven was born out of a passion for making beautiful and affordable furniture accessible to everyone. We offer a wide range of products designed to fit every taste and budget, whether you’re furnishing a cozy apartment, a spacious family home, or an office.</p>
            <a href="#">CONTACT NOW</a>
        </div>
    </div>
    
        <?php
            include 'footer.php';
        ?>
   
</body>
</html>
