<?php 
session_start();


// include "Forms/db.php";

$user_id = $_SESSION['user_id'];

$rating_id = $_SESSION['rating_id'];
// if(isset($_POST['rating_data'])) {
//     // Sanitize input data
//     $user_review = $connection->real_escape_string($_POST["user_review"]);
//     $rating_data = (int)$_POST["rating_data"];
//     $product_id = (int)$_POST["product_id"];
//     $datetime = date("Y-m-d H:i:s");

//     // Prepare the SQL query
//     $query = "INSERT INTO product_rating (user_id, product_id, rating, review, date) VALUES (?, ?, ?, ?, ?)";

//     if ($stmt = $connection->prepare($query)) {
//         // Bind parameters
//         $stmt->bind_param("iiiss", $user_id, $product_id, $rating_data, $user_review, $datetime);
        
//         // Execute the statement
//         if ($stmt->execute()) {
//             echo "Review submitted successfully.";
//         } else {
//             echo "Error: " . $stmt->error;
//         }

//         // Close the statement
//         $stmt->close();
//     } else {
//         echo "Error preparing statement: " . $connection->error;
//     }
// } else {
//     echo "No data received.";
// }

$connect = new PDO("mysql:host=localhost;dbname=furnihavendb","root","");

if(isset($_POST["rating_data"])){
    $data = array(
        ':user_rating' => $_POST['rating_data'],
        ':user_review' => $_POST['user_review'],
        ':product_id' => $_POST['product_id']
    );

    $query = "INSERT INTO product_rating (user_id, product_id, rating, review) VALUES ('$user_id', :product_id, :user_rating, :user_review)";

    $statement = $connect->prepare($query);

    $statement->execute($data);
}

// if(isset($_POST["action"])){
    $average_rating = 0;
    $total_review = 0;
    $five_star_review = 0;
    $four_star_review = 0;
    $three_star_review = 0;
    $two_star_review = 0;
    $one_star_review = 0;
    $total_user_rating = 0;
    $review_content = array();

    $query15 = "SELECT product_rating.rating,product_rating.review,product_rating.date, user.firstname, user.lastname FROM product_rating JOIN user ON product_rating.user_id = user.id WHERE product_id = '$rating_id' ORDER BY date DESC";
    
    $result15 = $connect->query($query15, PDO::FETCH_ASSOC);

    
    // echo $row15['user_id'];
    foreach($result15 as $row15){
        if($row15['rating'] !=0 || $row15['review'] != ""){
            $timestamp = strtotime($row15['date']);
        $review_content[] = array(
            
            'user_name' => $row15['firstname'] . " " . $row15['lastname'],
            'rating' => $row15['rating'],
            'user_review'=> $row15['review'],
            'datetime' =>  date('l jS, F Y h:i:s A',$timestamp)
            
        );

        if($row15['rating'] == '5'){
            $five_star_review++;
        }

        if($row15['rating'] == '4'){
            $four_star_review++;
        }

        if($row15['rating'] == '3'){
            $three_star_review++;
        }

        if($row15['rating'] == '2'){
            $two_star_review++;
        }

        if($row15['rating'] == '1'){
            $one_star_review++;
        }

        $total_review++;

        $total_user_rating = $total_user_rating + $row15['rating'];
        }
    }

    $average_rating = $total_user_rating / $total_review;

    $output = array(
        'average_rating' => number_format($average_rating,1),
        'total_review' => $total_review,
        'five_star_review' => $five_star_review,
        'four_star_review' => $four_star_review,
        'three_star_review' => $three_star_review,
        'two_star_review' => $two_star_review,
        'one_star_review' => $one_star_review,
        'review_data' => $review_content

    );

    echo json_encode($output);
// }


        

    

?>
