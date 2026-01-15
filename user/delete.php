<?php 
    include "Forms/db.php";
	$id = $_REQUEST['id'];

	$query= "DELETE FROM cart_item WHERE product_id = '$id'";
	$result = mysqli_query($connection, $query);
		
	if (mysqli_query($connection, $query)) {
		header('location: mycart.php');
	} else {
		echo "Error deleting record: " . mysqli_error($connection);
	}
			
	mysqli_close($connection);

?>