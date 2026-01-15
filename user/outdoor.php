<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outdoor - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <?php
        include 'header.php';
    ?>
   
</head>
<style>
        #outdoor{
            color: white;
        }

        #office, #dining, #bedroom, #living{
            
            color: #FFD600;
        }

        #product{border: none;}

         #product:hover{
   
            opacity: 0.8; 
            transform: scale(1.05);
        }

        #header-pic{
           
            margin-top: 80px; 
            width:100%;
        
        }

        .container-fluid h1{
            font-size: 80px;
        }

        @media screen and (max-width: 426px) {
            #header-pic{
            margin-top: 65px; 
            width:100%;
            
        }

        .container-fluid h1{
            font-size: 2.5em;
        }
    }
</style>
<body>
<img id="header-pic" src="Forms/images/cat2.png"  alt="">
<div class="container-fluid">
        <div class="col-lg-12">
            <div class="row">
            <h1 class="text-black font-weight-bold text-center mb-5">OUTDOOR</h1>
            <?php
                include "Forms/db.php";
                $query = "SELECT * FROM product";
                $Record = mysqli_query($connection, $query);
            
            ?>
            
            <?php while ($row = mysqli_fetch_array($Record)){  ?>

                <?php $check_page = $row['Product_Category'];

                if ($check_page === 'Outdoor'){ ?>

                <?php if($row['Product_Quantity'] > 0){?>

                
                <div class="col-md-6 col-lg-3  m-auto mb-5 " id="product">
                <div class="card m-auto" style="width: 18rem; border:none;  background-color:#F1F1F1;">
               <a href="viewproduct.php?product=<?php echo $row['Product_ID']; ?>" class="m-auto"> <img src="../admin/product/<?php echo $row['Product_Image']; ?>" style="width: 15rem; height: 15rem;" class="card-img-top m-auto mt-4"></a>
                <div class="card-body">
                    <h5 class="card-title fw-bold"><?php echo $row['Product_Name']; ?></h5>
                    <p class="card-text fw-bold">₱<?php echo number_format($row['Product_Price'],0); ?></p>
                    
                    
                </div>
            </div>
            </div>
            <?php } ?>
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