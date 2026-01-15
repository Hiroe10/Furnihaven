<?php
// Database configuration
$host = 'localhost'; // Database host
$username = 'root'; // Database username
$password = ''; // Database password
$dbname = 'furnihavendb'; // Replace with your database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if Product_ID is provided in URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = $_GET['id'];

    // Fetch product details from the database
    $sql = "SELECT * FROM product WHERE Product_ID = $product_id";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
    } else {
        die("Product not found.");
    }
} else {
    die("Invalid Product ID.");
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $product_price = (int)$_POST['product_price'];
    $product_quantity = (int)$_POST['product_quantity'];

    // Update query
    $update_sql = "UPDATE product
                   SET Product_Name = '$product_name', 
                       Product_Price = $product_price, 
                       Product_Quantity = $product_quantity 
                   WHERE Product_ID = $product_id";

    if ($conn->query($update_sql) === TRUE) {
        echo "<div class='alert alert-success'>Product updated successfully.</div>";
        // Refresh data after update
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Update Product</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text" class="form-control" id="product_name" name="product_name" 
                       value="<?php echo htmlspecialchars($row['Product_Name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="product_price">Product Price</label>
                <input type="number" class="form-control" id="product_price" name="product_price" 
                       value="<?php echo htmlspecialchars($row['Product_Price']); ?>" required>
            </div>
            <div class="form-group">
                <label for="product_quantity">Product Quantity</label>
                <input type="number" class="form-control" id="product_quantity" name="product_quantity" 
                       value="<?php echo htmlspecialchars($row['Product_Quantity']); ?>" required>
            </div>
            <button type="submit" class="btn" style="background-color:#AD8C6F; color:white;">Update Product</button>
            <a href="product.php" class="btn btn-dark">Back to Product List</a>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
