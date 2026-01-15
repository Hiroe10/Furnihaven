<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/82b96b4a36.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> 
</head>
<style>
        
        .top{
            margin-top: 200px;
        }
        #office, #outdoor, #dining, #bedroom, #living{
            
            color: #FFD600;
        }
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
        }

        .carousel-inner, .carousel-item {
    height: 100%; /* Fixed height for the carousel */
    width: 100%;   /* Full width of the parent */
}

.carousel-item img {
    height: 100%; /* Matches the carousel height */
    width: 100%;  /* Matches the carousel width */
    object-fit:cover;
    /* object-position: center; */
    
}
        #section{
                width: 45%;
            }

            #section2{
                width: 45%;
            }

            #picture{
                height: 500px;
                background-color: #D8B58A;
                padding: 10px;
            }

        @media screen and (max-width: 768px){
            #section,#picture{
                width: 83%;
                
            }

            .top{
            margin-top: 140px;
        }

            #section2{
                width: 83%;
            }

            #picture{
                height: auto;
            }
        }

       
        @media screen and (max-width: 426px){
           
            #picture{
                margin-top: 0;
            }
            #section2{
                width: 100%;
                
            }

            .top{
            margin-top: 100px;
        }

            .carousel-inner, .carousel-item {
    height: 300px; /* Fixed height for the carousel */
    width: 100%;   /* Full width of the parent */
            }
        }   

      
        
</style>
<body >
<?php 
    include "header.php";
    include "Forms/db.php";

    $id = $_REQUEST['product'];
    $cart_id = $_SESSION['cart_id'];
    $query = "SELECT product.Product_ID, product.Product_Name, product.Product_Price, product.Product_Quantity, product.Product_Image, product.Product_Image2, product.Product_Image3, product.Product_Category, product.Product_Desc, product_specs.Length, product_specs.Width, product_specs.Height FROM product JOIN product_specs ON product.Product_ID = product_specs.Product_ID WHERE product.Product_ID='$id'";
    $result = mysqli_query($connection,$query);
    $row = mysqli_fetch_assoc($result);
    $productID =   $row['Product_ID'];
    $query10 = "SELECT cart.user_id, cart_item.product_id, cart_item.quantity,product.Product_Quantity, product.Product_Name, product.Product_Price, product.Product_Image FROM cart JOIN cart_item ON cart.cart_id = cart_item.cart_id JOIN product ON cart_item.product_id = product.Product_ID Where cart.cart_id = '$cart_id' AND cart_item.product_id = '$productID'";

    $result10 = mysqli_query($connection,$query10);

    $row10 = mysqli_fetch_assoc($result10);

    
    $_SESSION['rating_id'] = $id;
            
?>
    <div class="container-fluid top" >
        <div class="row m-auto">
            <div class="col-lg-6 col-md-10 mx-auto rounded-4 mb-5" id="picture">
            <!-- <img class="w-100 h-100 rounded-4" src="../admin/product/" alt="" > -->
            <div id="carouselExample" class="carousel carousel-dark slide h-100">
                <div class="carousel-inner h-100 w-100">
                    <div class="carousel-item active">
                        <img src="../admin/product/<?php echo $row['Product_Image']; ?>" 
                            class="d-block  rounded-4" 
                            alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="../admin/product/<?php echo $row['Product_Image2']; ?>" 
                            class="d-block  rounded-4" 
                             alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="../admin/product/<?php echo $row['Product_Image3']; ?>" 
                            class="d-block  rounded-4" 
                             alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            </div>
            <div class="col-lg-6 col-sm-6 p-5 mx-auto rounded"style=" background-color: #F7F2F2; 600px; padding: 10px; margin-bottom: 50px;" id="section2">

            <form action="addcart.php?id=<?php echo $productID ?>" method="post" class="d-block">
                <h1><?php echo $row['Product_Name']; ?></h1>
                <div class="">
                    <i class="fas fa-star star-light mr-1 main_star"></i>
                    <i class="fas fa-star star-light mr-1 main_star"></i>
                    <i class="fas fa-star star-light mr-1 main_star"></i>
                    <i class="fas fa-star star-light mr-1 main_star"></i>
                    <i class="fas fa-star star-light mr-1 main_star"></i>
                    <span id="average_rating"> / 5</span>
                </div>
                <h6><span id="total_review">0</span> Review</h6>
                <p><b>Stock:</b> <?php echo $row['Product_Quantity'] ;?></p>
                <h1>₱<?php echo number_format($row['Product_Price'],0); ?></h1>
                <p>Quantity:</p>
                <?php 
                $max;
                
                if(mysqli_num_rows($result10)){
                    $max = $row['Product_Quantity'] - $row10['quantity'] ;
                }else{
                    $max = $row['Product_Quantity'];
                } ?>
                <div class="d-flex align-items-center">
                    <button type="button" id="minus" style="border: none; background-color:#D7DBDE; height: 20px; display:flex; align-items:center; font-weight: bold;">-</button>
                <input type="number" min="1" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57"  max="<?php echo $max; ?>" id="Quantity" name="prodQuantity" value="1" style="border: none; background-color: #D7DBDE; width: 30px; height: 30px; text-align: center; font-weight: bold; margin: 0 5px 0 5px;">
                <button type="button" id="plus" style="border: none; background-color:#D7DBDE; height: 20px; display:flex; align-items:center; font-weight: bold;">+</button>
                </div>
                <p>Product Description</p>
                
                <p><?php echo $row['Product_Desc'] ?></p>

                <ul>
                    <li>Length: <?php echo $row['Length'];?>cm</li>
                    <li>Width: <?php echo $row['Width'];?>cm</li>
                    <li>Height: <?php echo $row['Height'];?>cm</li>
                </ul>
               <!-- Toast Notification -->

                   
                    <input type="submit" name="btnAddToCart" value="ADD TO CART" style="width: 100%; border: none;  font-weight: bold; padding: 10px; border-radius: 10px; background-color: #F4C01E;">
                </form>
            </div>
        </div>
    </div>

    <div  id="review_content" >
        
    </div>
                
    <?php 
        include "footer.php";
    ?>


<script>
    // var btnMinus = document.getElementById("minus");
    // var btnPlus = document.getElementById("plus");
    // var quantity = document.getElementById("Quantity");
    // var number = 1;
    
    // function disable(){
    //     if(number < 2){
    //         btnMinus.disabled = true;
    //     }else{
    //         btnMinus.disabled = false;
    //     }
    // };
    // disable();
    // btnMinus.addEventListener('click',function(){
    //     number--;
    //     quantity.value = number;
    //     disable();
    // });

    // btnPlus.addEventListener('click',function(){
    //     number++;
    //     quantity.value = number;
    //     disable();
    // });

//     var btnMinus = document.getElementById("minus");
// var btnPlus = document.getElementById("plus");
// var quantity = document.getElementById("Quantity");
// var number = 1;

// function disable() {
//     if (number < 2) {
//         btnMinus.disabled = true;
//     } else {
//         btnMinus.disabled = false;
//     }
// }

// // Initial call to set the correct state of the minus button
// disable();

// btnMinus.addEventListener('click', function() {
//     number--;
//     quantity.value = number;
//     disable();
// });

// btnPlus.addEventListener('click', function() {
//     number++;
//     quantity.value = number;
//     disable();
// });

// // Listen for manual input changes in the quantity field
// quantity.addEventListener('input', function() {
//     var inputValue = parseInt(quantity.value, 10);

//     // Validate input and handle non-numeric or invalid values
//     if (isNaN(inputValue) || inputValue < 1) {
//         number = 1;
//     } else {
//         number = inputValue;
//     }

//     // Update the value in the input field to ensure it matches `number`
//     quantity.value = number;

//     // Update the minus button state
//     disable();
// });


// document.addEventListener('DOMContentLoaded', function() {
//     var btnMinus = document.getElementById("minus");
//     var btnPlus = document.getElementById("plus");
//     var quantity = document.getElementById("Quantity");
//     var number = 1; // Initial quantity

//     // Function to enable or disable the minus button
//     function updateMinusButton() {
//         btnMinus.disabled = number < 2;
//     }

//     // Initial check to set the correct state of the minus button
//     updateMinusButton();

//     // Event listener for the minus button
//     btnMinus.addEventListener('click', function() {
//         if (number > 1) { // Ensure quantity doesn't go below 1
//             number--;
//             quantity.value = number;
//             updateMinusButton();
//         }
//     });

//     // Event listener for the plus button
//     btnPlus.addEventListener('click', function() {
//         number++;
//         quantity.value = number;
//         updateMinusButton();
//     });

//     // Event listener for manual input in the quantity field
//     quantity.addEventListener('input', function() {
//         var val = parseInt(quantity.value, 10);

//         // Validate the input value
//         if (!isNaN(val) && val >= 1) {
//             number = val; // Update the number if valid
//         } else {
//             // If invalid or empty, reset to minimum value
//             number = 1;
//             quantity.value = number;
//         }

//         // Update the minus button state based on the new quantity
//         updateMinusButton();
//     });

//     // Optional: Prevent invalid input like negative numbers
//     quantity.setAttribute('min', '1');
// });

load_rating_data();
function load_rating_data(){
    $.ajax({
        url: "submit_rating.php",
        method: "POST",
        data: {action: 'load_data'},
        dataType: "JSON",
        success: function(data){
            $('#average_rating').text(data.average_rating);
            $('#total_review').text(data.total_review);

            var count_star = 0;

            // Loop through stars and update UI
            $('.main_star').each(function(){
                count_star++;
                if(Math.ceil(data.average_rating) >= count_star){
                    $(this).addClass('text-warning');
                }
            });

            // Check if there are reviews
            if(data.review_data.length > 0){
                var html = '';
                html += '<div class="mt-0 mb-5 p-3 rounded-5" style="width: 70%; margin:auto; background-color:#F1F1F1;> "';
                html += '<h5 class="my-2">Product Ratings</h5>';
                
                html+= '<div class="p-4 container-fluid rounded-4" style="background-color:white; ">';
                for(var count = 0; count < data.review_data.length; count++){
                    html += '<div class="row mb-3"style="border-bottom: 2px solid #A6A6A6; padding-bottom: 20px;" >';
                    html += 
                        '<div class="col-lg-1" ><div class="rounded-circle bg-danger text-white pt-2 pb-2" style="width:50px; height:48px;"><h3 class="text-center">' + data.review_data[count].user_name.charAt(0) + '</h3></div></div>';
                    html += '<div class="col-sm-11 " style="background-color:white; width:100$; style="border-bottom: 2px solid #A6A6A6;" >';
                    html += '<div class="card" style="background-color:none; border:none;">';
                    html += '<div class="" style="background-color:none; "><b>' + data.review_data[count].user_name + '</b></div>';

                    html += '<div class="card-body">';
                    for(var star = 1; star <= 5; star++){
                        var class_name = '';

                        // Check if the current rating is higher or equal to the star index
                        if(data.review_data[count].rating >= star){
                            class_name = 'text-warning';
                        }else{
                            class_name = 'star-light';
                        }

                        // Add stars to the review
                        html += '<i class="fa fas fa-star ' + class_name + ' mr-1"></i>';
                    }

                    html += '<br>';
                    html += data.review_data[count].user_review;  // Add user review text
                    html += '</div>';

                    // Add review date/time
                    html += '<div class=" text-right" >On ' + data.review_data[count].datetime + '</div>';
                    html += '</div>';  // Close card
                    html += '</div>';  // Close col-sm-11
                    html += '</div>';  // Close row
                }

                html+= '</div>';
              
               
                // Insert the reviews into the #review_content div
                $('#review_content').html(html);
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    var btnMinus = document.getElementById("minus");
    var btnPlus = document.getElementById("plus");
    var quantity = document.getElementById("Quantity");
    var number = 1; // Initial quantity

    // Function to enable or disable the minus button
    function updateMinusButton() {
        btnMinus.disabled = number < 2;
    }

    // Initial setup of the minus button state
    updateMinusButton();

    // Event listener for the minus button
    btnMinus.addEventListener('click', function () {
        if (number > 1) { // Ensure quantity doesn't go below 1
            number--;
            quantity.value = number;
            updateMinusButton();
        }
    });

    // Event listener for the plus button
    btnPlus.addEventListener('click', function () {
        number++;
        quantity.value = number;
        updateMinusButton();
    });

    // Event listener for manual input in the quantity field
    quantity.addEventListener('input', function () {
        var val = parseInt(quantity.value, 10);

        // Allow empty input during typing
        if (!isNaN(val) && val >= 1) {
            number = val; // Update number if valid
        } else if (quantity.value === "") {
            btnMinus.disabled = true; // Disable minus button for empty input
        }
    });

    // Validate input when the user leaves the field
    quantity.addEventListener('blur', function () {
        if (quantity.value === "" || parseInt(quantity.value, 10) < 1) {
            number = 1; // Reset to 1 if invalid
            quantity.value = number;
        }
        updateMinusButton();
    });

    // Optional: Ensure the input cannot be less than 1 with a minimum attribute
    quantity.setAttribute('min', '1');
});
   
</script>
</body>
</html>