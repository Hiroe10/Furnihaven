<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="index.css">
</head>
<style>
        

        #office, #outdoor, #dining, #bedroom, #living{
            
            color: #FFD600;
        }
</style>
<?php 






?>

<body>
    <?php
        include 'header.php';
    ?>
    <div class="banner container-fluid m-0 p-0">
        
        <div class="banner-images">
            
        </div>
        <div class="content">
            <h1>Stylish Furniture</h1>
            <h5>for Every Space</h5>
            <a href="viewall.php">SHOP NOW</a>
        </div>

    </div>

    
    
    <div class="container-fluid mt-3">
        <div class="cold-md-12">
            <div class="content-header text-black">
                <h1>Where Simplicity</h1>
                <h2>Meets Elegance</h2>
                <p>Discover furniture that embodies the perfect harmony of minimalist design and timeless elegance, transforming your space into a serene and sophisticated retreat.</p>
            </div>
            <div class="row">
                <div class="col-md-6 m-auto mb-3">
                    <div class="category" style="width: 100%; height: 450px; background-image:url('Forms/images/1.png'); background-repeat: no-repeat; background-size:cover; border-radius: 20px;">
                        <div class="category-content">
                            <h5>STYLE & COMFORT REDEFINED</h5>
                            <h1>SOFA SETS</h1>
                            <h6>Designed for Relaxation: Can Elevate Your Space with Timeless Quality.</h6>
                            <a href="living.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
                <!-- <video width="320" height="240" autoplay muted>
                    <source src="202409182207.mp4">
                </video> -->

                <div class="col-md-6 m-auto mb-3">
                    <div class="category" style="width: 100%; height: 450px; background-image:url('Forms/images/office.png'); background-repeat: no-repeat; background-size:cover; border-radius: 20px;">
                        <div class="category-content">
                            <h5>REDEFINE YOUR WORKSPACE</h5>
                            <h1>OFFICE COLLECTION</h1>
                            <h6>Elevate your productivity with sleek designs and premium finishes for a workspace that inspires.</h6>
                            <a href="office.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 m-auto mb-3">
                    <div class="category" style="width: 100%; height: 450px; background-image:url('Forms/images/3.png'); background-repeat: no-repeat; background-size:cover; border-radius: 20px;">
                        <div class="category-content">
                            <h5>GATHER IN STYLE</h5>
                            <h1>DINING COLLECTION</h1>
                            <h6>Elegant designs that make every meal feel special.</h6>
                            <a href="dining.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>

                <div  class="col-md-6 m-auto mb-3">
                    <div class="category" style="width: 100%; height: 450px; background-image:url('Forms/images/4.png'); background-repeat: no-repeat; background-size:cover; border-radius: 20px;">
                        <div class="category-content">
                            <h5>WAKE UP IN COMFORT</h5>
                            <h1>BEDROOM COLLECTION</h1>
                            <h6>Create your perfect escape with luxurious beds and cozy essentials for restful nights.</h6>
                            <a href="bedroom.php">SHOP NOW</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="new-arrivals m-auto container-fluid col-12 ">
        <div class="text">
            <h1>NEW ARRIVALS</h1>
            <h6>Fresh Styles Just for You</h6>
            <p>Explore our latest collection of furniture, featuring the freshest styles and trends. Whether updating a room or refreshing your look, these new pieces combine modern design with exceptional quality to elevate your space.</p>
        </div>

        <div class="container-fluid">
            <div class="row p-5">
                <?php
                 include "Forms/db.php";
                 $query = "SELECT * FROM product ORDER BY Product_ID DESC  ";
                 $Record = mysqli_query($connection, $query);
                 
                    for($i = 0; $i < 5; $i++){
                        
                        $row = mysqli_fetch_array($Record);
                        ?>

                        
                        
                        <div class="col-md-5 col-lg-2 m-auto mb-5 bg-white p-3 rounded-4 " id="new-product">
                            <a href="viewproduct.php?product=<?php echo $row['Product_ID']; ?>"><img src="../admin/product/<?php echo $row['Product_Image']; ?>" style="object-fit:cover;" width="100%" height="170"></a>
                            <p class="m-0 text-dark"><?php echo $row['Product_Name']; ?></p>
                            <p class="m-0 text-black">₱<?php echo $row['Product_Price']; ?></p>
                        </div>
                  <?php  }?>
               

                
            </div>
        </div>
        <div class="position-relative">
            <a href="viewall.php" class="btnSeeAll position-absolute bottom-0 end-0 me-5 mb-3">See all products <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        
    </div>

    <div class="tagline" id="tagline">
        <div class="tag-left-section">
            <img src="Forms/images/5.png" alt="">
        </div>
        <div class="tag-right-section">
            <div class="tagline-text">
                <div class="line"></div>
                <div class="tagline-text-inner">
                    <h1>nnovative Designs for</h1>
                    <h1>nspired Spaces</h1>
                </div>
            </div>
            <p>Explore our collection of unique, cutting-edge furniture designed to elevate your home and spark creativity in every room</p>
        </div>
    </div>
    
    <!-- footer -->
    
    <?php
        include "footer.php";
    ?>
</body>
<script>
    const banner = document.querySelector(".banner");
    const bannerImages = document.querySelector(".banner-images");

    // Array of image URLs
    const images = [
        "Forms/images/banner.png",
        "Forms/images/banner2.png",
        "Forms/images/banner3.jpg"
    ];

    let currentIndex = 0;

    // Create image elements dynamically
    images.forEach(image => {
        const imgDiv = document.createElement("div");
        imgDiv.classList.add("banner-image");
        imgDiv.style.backgroundImage = `url("${image}")`;
        bannerImages.appendChild(imgDiv);
    });

    function changeBackground() {
        currentIndex = (currentIndex + 1) % images.length; // Cycle through the array
        bannerImages.style.transform = `translateX(-${100 * currentIndex}vw)`; // Slide effect
    }

    // Change image every 3 seconds
    setInterval(changeBackground, 5000);
</script>



</html>
