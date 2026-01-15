<?php session_start();
    include "Forms/db.php";
    // if($_SERVER['REQUEST_METHOD'] == 'POST'){
       
    $id = $_SESSION['user_id'];
    $cart_id = $_SESSION['cart_id'];
    if(isset($_POST['Order'])){
        $total_amount = 0;
        $province = $_POST['province'];
        $city = $_POST['city'];
        $baranggay = $_POST['baranggay'];
        $ext = $_POST['ext'];
        $postal = $_POST['postal'];

            // Prepare the SQL statement
$query1 = "UPDATE user 
SET province = ?, city = ?, baranggay = ?, extension = ?, postal = ? 
WHERE id = ?";

// Initialize the prepared statement
$stmt = $connection->prepare($query1);

// Bind the parameters to the prepared statement
$stmt->bind_param("sssssi", $province, $city, $baranggay, $ext, $postal, $id);

// Execute the statement
if ($stmt->execute()) {
echo "Record updated successfully.";
} else {
echo "Error updating record: " . $stmt->error;
}

// Close the statement
$stmt->close();


        foreach($_POST['prod_id'] as $key => $value){
            if(in_array($_POST['prod_id'][$key], $_POST['product_id']))
            {
                $product_id = $_POST['prod_id'][$key];
                // echo '<br>';
                $quantity = $_POST['product_quantity'][$key];
                // echo '<br>';
                $price = $_POST['product_price'][$key];
                // echo '<br>';

               $total_amount = $price * $quantity;
                
            //    $query = "INSERT INTO order (order_date,total_amount, user_id) VALUE ('NOW()','$total_amount',$id')";
            // Prepare the first query: Insert into orders
// Prepare the first query: Insert into orders
$query5 = "INSERT INTO orders (expected_delivery, total_amount, user_id, province, city, baranggay, extension, postal, status) 
           VALUES (DATE_ADD(NOW(), INTERVAL 3 DAY), ?, ?, ?, ?, ?, ?, ?, 'Undelivered')";
$stmt5 = mysqli_prepare($connection, $query5);

// Ensure the correct number of parameters and types
// 'd' for double (total_amount), 'i' for integer (user_id), 's' for string (other parameters)
mysqli_stmt_bind_param($stmt5, 'iissssi', $total_amount, $id, $province, $city, $baranggay, $ext, $postal);

// Execute the statement
mysqli_stmt_execute($stmt5);

// Check for errors (optional)
if (mysqli_stmt_errno($stmt5)) {
    echo "Error inserting order: " . mysqli_stmt_error($stmt5);
}

// Prepare the second query: Select from product
$query6 = "SELECT * FROM product WHERE Product_ID = ?";
$stmt6 = mysqli_prepare($connection, $query6);

// Bind parameters to the statement
mysqli_stmt_bind_param($stmt6, 's', $product_id);

// Execute the statement
mysqli_stmt_execute($stmt6);

// Fetch the result
$result6 = mysqli_stmt_get_result($stmt6);
$row6 = mysqli_fetch_assoc($result6);

// Check if product was found (optional)
if (!$row6) {
    echo "No product found with ID: $product_id";
}

// Close statements
mysqli_stmt_close($stmt5);
mysqli_stmt_close($stmt6);


            $curr_quant = $row6['Product_Quantity'];

            $new_quant = $curr_quant - $quantity;

            $query7 = "UPDATE product SET Product_Quantity = '$new_quant' WHERE Product_ID = '$product_id'";
            mysqli_query($connection,$query7);
            

            $query2 = "SELECT order_id FROM orders ORDER BY order_id DESC";

            $result2 = mysqli_query($connection,$query2);

            $row = mysqli_fetch_assoc($result2);

            $order_id = $row['order_id'];

            $query3 = "INSERT INTO order_details (order_id,quantity,price,product_id) VALUE ('$order_id','$quantity','$price','$product_id')";

            mysqli_query($connection,$query3);
            $query4 = "DELETE FROM cart_item WHERE product_id = '$product_id' AND cart_id = '$cart_id'";

            mysqli_query($connection,$query4);
            }

            $query20 = "SELECT balance FROM user WHERE id = '$id'";

            $result20 = mysqli_query($connection,$query20);

            $row20 = mysqli_fetch_assoc($result20);

            $curr_ammount = $row20['balance'];

            $new_amount = $curr_ammount - $total_amount;
            $query21 = "UPDATE user SET balance = $new_amount WHERE id = '$id'";

            mysqli_query($connection,$query21);

            
        }

        



        header("location: notif.php");
    }
    // }
?>