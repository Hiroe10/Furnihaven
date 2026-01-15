<?php session_start();
    $id;
    if(!isset($_SESSION['user_id'])){
        header("location: Forms/login.php");
    }else{
        $id = $_SESSION['user_id'];
    }

    include "Forms/db.php";


    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        if(isset($_POST['btnDeposit'])){
            
            $amount = str_replace(',', '', $_POST['amount']);
            $query2 = "SELECT balance FROM user WHERE id = '$id'";

            $result = mysqli_query($connection,$query2);

            $row = mysqli_fetch_assoc($result);

            $curr_ammount = $row['balance'];

            $new_amount = $curr_ammount + $amount;
            $query = "UPDATE user SET balance = $new_amount WHERE id = '$id'";

            mysqli_query($connection,$query);

            header("location: myprofile.php");
        }
    }

?>