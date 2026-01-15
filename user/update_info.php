<?php

session_start();

$id = $_SESSION['user_id'];
include 'Forms/db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['btnsave'])){
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        

       // Assuming $connection is your database connection and already established

$query = "UPDATE user SET firstname = ?, lastname = ? WHERE id = ?";

// Prepare the statement
$stmt = mysqli_prepare($connection, $query);

// Bind parameters to the prepared statement
mysqli_stmt_bind_param($stmt, "ssi", $fname, $lname, $id);

// Execute the prepared statement
if (mysqli_stmt_execute($stmt)) {
    echo "Record updated successfully.";
} else {
    echo "Error updating record: " . mysqli_error($connection);
}

// Close the statement
mysqli_stmt_close($stmt);


        header('location:myprofile.php');
    }
}


?>