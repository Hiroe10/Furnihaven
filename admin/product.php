<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<style>
    
</style>
<body>
<div class="container mt-5">
        <h2 class="text-center mb-4">Products</h2>
        <div class="rounded-4  table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="bg-dark">ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Image</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php

                    include 'product/db.php';
                    $sql = "SELECT * FROM product";
                    $result = $connection->query($sql);
                    // Check if there are rows in the result
                    if ($result->num_rows > 0) {
                        // Output data for each row
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr >
                                    <td class='m-auto' style='vertical-align:middle;'> $row[Product_ID] </td>
                                    <td style='vertical-align:middle;'> $row[Product_Name] </td>
                                    <td style='vertical-align:middle;'> P$row[Product_Price] </td>
                                    <td style='vertical-align:middle;'> $row[Product_Quantity] </td>
                                    <td style='vertical-align:middle;'><img src='product/$row[Product_Image]' height='100px' width='100px'></td>
                                    <td style='vertical-align:middle;'> $row[Product_Category] </td>
                                    <td style='vertical-align:middle;'> $row[Product_Desc] </td>
                                    <td style='vertical-align:middle;'><a href='update_product.php?id=$row[Product_ID]' class='btn' style='background-color:#AD8C6F; color:white;'>Update</a></td>
                                </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='11' class='text-center'>No records found</td></tr>";
                    }
                    // Close the database connection
                    $connection->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>


</body>
</html>