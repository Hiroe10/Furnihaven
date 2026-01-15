<?php
// Database credentials
$host = "localhost"; // Replace with your database host
$user = "root";      // Replace with your database username
$pass = "";          // Replace with your database password
$db   = "furnihavendb"; // Replace with your database name

// Create a connection
$conn = new mysqli($host, $user, $pass, $db);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch data from the 'orders' table
$sql = "SELECT * FROM orders WHERE status = 'Delivered'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Table</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Pending Orders</h2>
        <div class="rounded-4  table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Order ID</th>
                        <th>Order Date</th>
                        <th>Expected Delivery</th>
                        <th>Total Amount</th>
                        <th>User ID</th>
                        <th>Province</th>
                        <th>City</th>
                        <th>Barangay</th>
                        <th>Extension</th>
                        <th>Postal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php
                    // Check if there are rows in the result
                    if ($result->num_rows > 0) {
                        // Output data for each row
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['order_id']) . "</td>
                                    <td>" . htmlspecialchars($row['order_date']) . "</td>
                                    <td>" . htmlspecialchars($row['expected_delivery']) . "</td>
                                    <td>" . htmlspecialchars($row['total_amount']) . "</td>
                                    <td>" . htmlspecialchars($row['user_id']) . "</td>
                                    <td>" . htmlspecialchars($row['province']) . "</td>
                                    <td>" . htmlspecialchars($row['city']) . "</td>
                                    <td>" . htmlspecialchars($row['baranggay']) . "</td>
                                    <td>" . htmlspecialchars($row['extension']) . "</td>
                                    <td>" . htmlspecialchars($row['postal']) . "</td>
                                    <td>" . htmlspecialchars($row['status']) . "</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='11' class='text-center'>No records found</td></tr>";
                    }
                    // Close the database connection
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-pp3Nn5dHEln0Kgt+uZfHpiGOkRyJzXENKz9h4pg1A1XHB2IT7A7vnjI1VVY9W1xJ" crossorigin="anonymous"></script>
</body>
</html>
