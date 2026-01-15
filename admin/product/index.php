<?php
include 'db.php'; // Include database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirmUpload'])) {
    // Backend logic for processing the form
    $prod_name = $_POST['prodName'];
    $prod_price = $_POST['prodPrice'];
    $prod_quantity = $_POST['prodQuantity'];
    $prod_category = $_POST['Pages'];
    $prod_desc = $_POST['prodDesc'];
    $prod_length = $_POST['prodLength'];
    $prod_width = $_POST['prodWidth'];
    $prod_height = $_POST['prodHeight'];

    // File upload handling
    $image_loc1 = $_FILES['prodImage1']['tmp_name'];
    $image_name1 = $_FILES['prodImage1']['name'];
    $image_des1 = "productImage/" . $image_name1;

    $image_loc2 = $_FILES['prodImage2']['tmp_name'];
    $image_name2 = $_FILES['prodImage2']['name'];
    $image_des2 = "productImage/" . $image_name2;

    $image_loc3 = $_FILES['prodImage3']['tmp_name'];
    $image_name3 = $_FILES['prodImage3']['name'];
    $image_des3 = "productImage/" . $image_name3;

    // Move uploaded files
    move_uploaded_file($image_loc1, $image_des1);
    move_uploaded_file($image_loc2, $image_des2);
    move_uploaded_file($image_loc3, $image_des3);

    // Insert product data into the database
    $query1 = "INSERT INTO product (Product_Name, Product_Price, Product_Quantity, Product_Image, Product_Image2, Product_Image3, Product_Category, Product_Desc) 
               VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt1 = mysqli_prepare($connection, $query1);
    mysqli_stmt_bind_param($stmt1, "sdisssss", $prod_name, $prod_price, $prod_quantity, $image_des1, $image_des2, $image_des3, $prod_category, $prod_desc);
    mysqli_stmt_execute($stmt1);

    // Get the last inserted Product ID
    $last_product_id = mysqli_insert_id($connection);

    // Insert product specifications into product_specs table
    $query2 = "INSERT INTO product_specs (Product_ID, Length, Width, Height) VALUES (?, ?, ?, ?)";
    $stmt2 = mysqli_prepare($connection, $query2);
    mysqli_stmt_bind_param($stmt2, "iiii", $last_product_id, $prod_length, $prod_width, $prod_height);
    mysqli_stmt_execute($stmt2);

    // Close statements
    mysqli_stmt_close($stmt1);
    mysqli_stmt_close($stmt2);

    // Success notification
    echo "<script>alert('Product uploaded successfully!');</script>";
    echo "<script>window.location.href = 'index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function validateForm() {
            // Get the form inputs
            const form = document.getElementById('productForm');
            const inputs = form.querySelectorAll('input, textarea, select');
            let isValid = true;

            // Check if all inputs are valid
            inputs.forEach(input => {
                if (!input.checkValidity()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (isValid) {
                // Show the modal if all inputs are valid
                const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
                modal.show();
            }
        }
    </script>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-6 m-auto rounded-4 my-5" style="border: 1px solid rgb(205, 205, 205);">
            <form action="" method="post" enctype="multipart/form-data" id="productForm">
                <div class="mb-3">
                    <p class="text-center fw-bold fs-3 text-warning">Product Detail:</p>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Name:</label>
                    <input type="text" name="prodName" class="form-control" placeholder="Enter product name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Price:</label>
                    <input type="number" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57" min="1" name="prodPrice" class="form-control" placeholder="Enter product price" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Quantity:</label>
                    <input type="number" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57" min="1" name="prodQuantity" class="form-control" placeholder="Enter product quantity" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Add Product Image 1:</label>
                    <input type="file" name="prodImage1" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Add Product Image 2:</label>
                    <input type="file" name="prodImage2" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Add Product Image 3:</label>
                    <input type="file" name="prodImage3" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Select Category</label>
                    <select class="form-select" name="Pages" required>
                        <option value="">Select a category</option>
                        <option value="Living Room">Living Room</option>
                        <option value="Outdoor">Outdoor</option>
                        <option value="Dining">Dining</option>
                        <option value="Bedroom">Bedroom</option>
                        <option value="Office">Office</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Description:</label>
                    <textarea class="form-control" rows="3" name="prodDesc" placeholder="Enter product description" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Length (cm):</label>
                    <input type="number" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57" min="1" name="prodLength" class="form-control" placeholder="Enter product length" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Width (cm):</label>
                    <input type="number" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57" min="1" name="prodWidth" class="form-control" placeholder="Enter product width" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Height (cm):</label>
                    <input type="number" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57" min="1" name="prodHeight" class="form-control" placeholder="Enter product height" required>
                </div>

                <button type="button" class="btn btn-warning fw-bold w-100" onclick="validateForm()">Upload</button>

                <!-- Confirmation Modal -->
                <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="confirmModalLabel">Confirm Upload</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to upload this product?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                <button type="submit" name="confirmUpload" class="btn btn-primary">Yes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
