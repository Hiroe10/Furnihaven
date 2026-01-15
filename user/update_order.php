<?php

    include "Forms/db.php";
   $order_id =  $_POST['order_id'];

   $query = "UPDATE orders SET status = 'Delivered' WHERE order_id = '$order_id'";

   mysqli_query($connection,$query);

   header("location: myorders.php");

?>