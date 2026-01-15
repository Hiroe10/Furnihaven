<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <?php
        include 'header.php';
    ?>
   
</head>
<style>
   
        #office, #outdoor, #bedroom, #living, #dining{
            
            color: #FFD600;
        }

         #product:hover{
   
            opacity: 0.8; 
            transform: scale(1.05);
        }
</style>
<body>
<div class="container-fluid">
        <div class="col-md-12">
            <div class="row">
            <h1 class="text-black font-weight-bold text-center mb-5" style="margin-top:200px; font-size:80px;">ALL PRODUCTS</h1>
            <?php
                include "Forms/db.php";
                $query = "SELECT * FROM product";
                $Record = mysqli_query($connection, $query);
            
            ?>
            
            <?php while ($row = mysqli_fetch_array($Record)){  ?>

               

                <?php if($row['Product_Quantity'] > 0){?>
                <div class="col-md-4 col-lg-3 col-sm-6 m-auto mb-5 " id="product">
                <div class="card m-auto" style="width: 18rem; background-color:#F1F1F1;">
                <a href="viewproduct.php?product=<?php echo $row['Product_ID']; ?>" class="m-auto"><img src="../admin/product/<?php echo $row['Product_Image']; ?>" style="width: 14rem; height: 14rem;" class="card-img-top m-auto mt-4"></a>
                <div class="card-body">
                    <h5 class="card-title fw-bold"><?php echo $row['Product_Name']; ?></h5>
                    <p class="card-text fw-bold">₱<?php echo number_format($row['Product_Price'],0); ?></p>
                    
                    
                </div>
            </div>
            </div>
            <?php } ?>
         <?php } ?>
       
            </div>
        </div>
    </div>
    
</body>
<?php
    include 'footer.php';
?>
</html>