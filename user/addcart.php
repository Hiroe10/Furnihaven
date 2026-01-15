<?php session_start();
    // include "footer.php";
    $productID = $_REQUEST['id'];
    $cart_id = $_SESSION['cart_id'];
    include "Forms/db.php";
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_POST['btnAddToCart'])){
          if(!isset($_SESSION['user_id'])){
            header("location: Forms/login.php");
          }else{
           
          $quantity =   $_POST['prodQuantity'];
          
        //   $user_id =   $_SESSION['userr_id'];
            $query4 = "SELECT * FROM cart_item WHERE cart_id = '$cart_id' AND product_id = '$productID' ";

            $result4 = mysqli_query($connection,$query4);

            $row4 = mysqli_fetch_assoc($result4);

            
           
            if($result4->num_rows > 0){
                $current_quant = $row4['quantity'];
                $new_quantity = $quantity + $current_quant;
                $query5 = "UPDATE cart_item SET quantity='$new_quantity' WHERE product_id = '$productID'";

                mysqli_query($connection,$query5);
                header("location: viewproduct.php?product=$productID");
            }else{
                $query3 = "INSERT INTO cart_item (cart_id,product_id,quantity) VALUE ('$cart_id','$productID','$quantity')";

                mysqli_query($connection,$query3);

                // echo $cart_id;
                header("location: viewproduct.php?product=$productID");
            }
          }

        }
    }

    // 
    
   
   
?>