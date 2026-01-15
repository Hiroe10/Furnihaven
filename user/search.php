
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
     <title>Search Result - FurniHaven</title>
</head>
<style>
          #office, #outdoor, #dining, #bedroom, #living{
            
            color: #FFD600;
        }
    </style>
<body>
    <?php
        include "header.php";
        include "Forms/db.php";

        $text = "";

        if(isset($_GET['btnSearch'])){

            $search_value = $_GET['search'];

            $query = "SELECT * FROM product WHERE concat(Product_name,Product_Category,Product_Desc) LIKE '%$search_value%'";

            $result = mysqli_query($connection,$query);

         

            if(mysqli_num_rows($result) < 1){
                $text = "No results found for";
            }else{
                $text = "Search result for";
            }
        }else{
            $query = "SELECT * FROM product";
            $result = mysqli_query($connection,$query);
        }

        
    ?>
   

<div class="container-fluid">
<div class="col-md-12">
    
            <div class="row">
            <h1 class="text-black font-weight-bold text-center mb-5" style="margin-top:200px; font-size:50px;"><?php echo $text; ?> "<?php echo $search_value; ?>"</h1>
            <?php
                include "Forms/db.php";
               
            
            ?>
            
            <?php while ($row = mysqli_fetch_array($result)){  ?>



                <?php if($row['Product_Quantity'] > 0){?>
                <div class="col-md-4 col-lg-3 col-sm-6 m-auto mb-5 ">
                <div class="card m-auto" style="width: 18rem; background-color:#F1F1F1;">
                <a href="viewproduct.php?product=<?php echo $row['Product_ID']; ?>" class="m-auto"><img src="../admin/product/<?php echo $row['Product_Image']; ?>" style="width: 14rem; height: 14rem;" class="card-img-top m-auto mt-4"></a>
                <div class="card-body">
                    <h5 class="card-title fw-bold"><?php echo $row['Product_Name']; ?></h5>
                    <p class="card-text fw-bold">P<?php echo $row['Product_Price']; ?></p>
                    
                    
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