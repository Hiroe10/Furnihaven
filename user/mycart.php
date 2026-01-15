
<!DOCTYPE html>
<html lang="en">
    
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- <script src="https://kit.fontawesome.com/82b96b4a36.js" crossorigin="anonymous"></script> -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://kit.fontawesome.com/82b96b4a36.js" crossorigin="anonymous"></script>
  
    <style>
      /* Remove background color on hover */
.accordion-button:hover {
    background-color: transparent !important; /* No background color on hover */
    border-color: transparent !important; /* Remove border color on hover */
}

/* Remove focus outline, background color, and border color when focused */
.accordion-button:focus {
    box-shadow: none !important; /* No focus outline */
    background-color: transparent !important; /* No background color when focused */
    border-color: transparent !important; /* No border color when focused */
}

/* Remove background color, text color, and border when the item is expanded */
.accordion-button:not(.collapsed) {
    background-color: transparent !important; /* No active background color */
    color: inherit !important; /* Keep text color unchanged */
    border-color: transparent !important; /* Remove border color */
}

/* Remove border color and background color for collapsed items as well */
.accordion-button.collapsed {
    background-color: transparent !important; /* No background color for collapsed state */
    border-color: transparent !important; /* Remove border color for collapsed state */
}

input[type="checkbox"]{
    appearance: none;
    -webkit-appearance: none;
    width: 17px;
    height:17px;
    background-color: #F1F1F1;
    border-radius: 100%;
    cursor: pointer;
    border: 1px solid gray;
    display: flex;
    justify-content: center;
    align-items: center;
    
}

input[type="checkbox"]:after{
    /* appearance: none; */
    /* -webkit-appearance: none; */
    color: white;
    content: "\f00c";
    font-family: "Font Awesome 5 Free";
    font-weight: bold;
    font-size: 12px;
    margin-top: 3px;
   display: none;
   
}

#title{
    width: 68%;
}

input[type="checkbox"]:checked{
    background-color: #F39034;
    border: 1px solid #F39034;
}

input[type="checkbox"]:checked:after{
    display: block;
}
input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
        -webkit-appearance: none; 
        margin: 0;
        }

        #title #h1{
            font-size:70px;
        }
        @media screen and (max-width: 768px) {
            #title{
                width: 90%;
                margin: auto;
                padding: 0;
               
            }

            #title h1{
                font-size: 2.5rem;
                
            }


            #title h4{
                font-size: 1rem;
                padding-right: 20px;
            }
        }

        @media screen and (max-width: 426px) {
            #title{
                width: 100%;
                margin: 0px;
                /* padding: 0; */
               
            }

            #title h1{
                font-size: 2.5rem;
                /* padding-left: -20px; */
            }


            #title h4{
                font-size: 1rem;
                
            }
        }
        table{
            padding: 20px;
        }
        table th{
            height: 30px;
        }
        table td{
           margin-top: 15px;
           margin-bottom: 15px;
        }
        
    </style>


</head>
<?php include "header2.php"; ?>

<?php 
    
        
    
        include "Forms/db.php";
        
 
        
         
 
         $cart_id = $_SESSION['cart_id'];
         $id = $_SESSION['user_id'];
         $query = "SELECT cart.user_id, cart_item.product_id, cart_item.quantity,product.Product_Quantity, product.Product_Name, product.Product_Price, product.Product_Image FROM cart JOIN cart_item ON cart.cart_id = cart_item.cart_id JOIN product ON cart_item.product_id = product.Product_ID Where cart.cart_id = '$cart_id'";
         $result = mysqli_query($connection,$query);
         $row = mysqli_fetch_assoc($result);
        //  $row = mysqli_fetch_assoc($result);
       
        $query_count = "select ifnull(count(*),0) from cart where user_id = '$id' ";
        $result = mysqli_query($connection,$query);
        $items = mysqli_num_rows($result);
        
     ?>

<body>
    

    <div class="container-fluid" style="margin-top: 80px;">
        <div class="d-flex justify-content-between" id="title">
        <h1 class="ms-4 my-4">My Cart</h1>
        <h4 class="align-self-end">(<?php echo $items; ?> items) </h4>
        </div>
        <form action="shipping.php" method="post" class="row" id="mycart-form" >
            <div class="table-responsive card mb-5 rounded- p-0 m-0 col-lg-8 mx-auto col-sm-10 col-11 " style="border: none;">
                <table class="rounded-3 overflow-hidden px-3 m-0" style="background-color: #F1F1F1;">
                    <tr style="border-bottom: 3px solid black"> 
                        <th style="padding-left: 30px;"></th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th  style="padding-left:50px;"   >Total</th>
                        <th style="padding-left:50px"></th>
                    </tr>
                    
                    

                    <?php while ($row = mysqli_fetch_assoc($result)){ ?>
                        
                        
                        
                        <tr class="" style="border-top: 1px solid lightgray;">
                            <td><input type="checkbox"class="checkbox mx-auto" style="" data-price="<?php echo $row['Product_Price'] * $row['quantity']; ?>" name="product_id[]" value="<?php echo $row['product_id']; ?>"></td>
                            <input type="hidden" name="prod_id[]" value="<?php echo $row['product_id']; ?>">
                            <td class="d-flex"><img src="../admin/product/<?php echo $row['Product_Image']; ?>" alt="" height="90px" width="100px" style="background-color:#AD8C6F; padding: 5px; border-radius: 10px; margin-right: 20px;">
                            <input type="hidden" name="prod_image[]" value="<?php echo $row['Product_Image']; ?>">
                                <div>
                                    <h6><?php echo $row['Product_Name']; ?></h6>
                                    <h6 style="color: #F39034;">₱<?php echo number_format($row['Product_Price']); ?></h6>
                                    
                                </div>
                                
                                <input type="hidden" value ="<?php echo $row['Product_Price'] ?>" name="product_price[]">
                                <input type="hidden" value ="<?php echo $row['Product_Name'] ?>" name="product_name[]">
                             </td>
                            <!-- <?php /*echo $row['quantity']; ?><input type="hidden" value ="<?php echo $row['quantity']*/ ?>" name="product_quantity[]"> -->
                            <td> 
                            <?php
                                $realtime_quant;
                                if($row['quantity'] > $row['Product_Quantity']){
                                    $realtime_quant = $row['Product_Quantity'];
                                }else{
                                    $realtime_quant = $row['quantity'];
                                }
                            ?>
                                <div class="d-flex align-items-center">
                                    <button type="button" id="minus" style="border: none; background-color:#D7DBDE; height: 20px; display:flex; align-items:center; font-weight: bold;">-</button>
                                        <input type="number" onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57" min="1" max="" id="Quantity" name="product_quantity[]" value="<?php echo $realtime_quant; ?>" style="border: none; outline:none; background-color: #D7DBDE; width: 30px; height: 30px; text-align: center; font-weight: bold; margin: 0 5px 0 5px;">
                                        <input type="hidden" id="ProdQuan" value="<?php echo $row['Product_Quantity']; ?>">
                                    <button type="button" id="plus" style="border: none; background-color:#D7DBDE; height: 20px; display:flex; align-items:center; font-weight: bold;">+</button>
                                </div>
                            </td>
                            <td style="padding-left:50px;" id="subtotal">₱<?php echo number_format($row['Product_Price'] * $row['quantity']); ?></td>
                            <input type="hidden" value ="<?php echo $row['Product_Price']; ?>" name="prod_price[]">
                            
                            <td style="padding-left:20px;"><a href="delete.php?id=<?php echo $row['product_id']; ?>" ><img src="delete.png" width="25px" height="28px" alt="" style="margin-top: 20px;"></a></td>

                        </tr>
                       
                    <?php  } ?>
                </table>
            </div>
            <?php
            
            $query_balance = "SELECT * FROM user WHERE id = '$id'";

            $result_balance = mysqli_query($connection,$query_balance);

            $row_balance = mysqli_fetch_assoc($result_balance);
           
            ?>

            <div style="background-color: #f1f1f1; height: 100%; border-radius: 10px;" class="col-lg-3 col-sm-5 m-auto col-9">
                <div class="d-flex p-4 justify-content-between" style="color: #F39034;">
                    <h3>Total</h3>
                    <h3 id="totalPrice">₱0</h3>
                    <input type="hidden" name="CalcTotal" id="calculatedPrice">
                    <input type="hidden" name="Money" id="Money" value="<?php echo $row_balance['balance']; ?>">
                </div>
                
                <div class=" accordion accordion-flush p-0" id="accordionFlushExample" style="border-top: 2px solid black; border-bottom: 2px solid black; width: 90%; margin: auto; ">
                    <div class="accordion-item" style="background-color: #f1f1f1;">
                        <h2 class="accordion-header pb-0 mb-0">
                        <button class="accordion-button collapsed px-0 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne" style="background-color: #f1f1f1;">
                            Order Instruction
                        </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse mt-0 pt-0" data-bs-parent="#accordionFlushExample" style="width: 100%;">
                        <div class="accordion-body ps-0 pt-0 mt-0 w-100"><textarea name="instruction" cols="41" rows="5" id="" style="background-color: white; border: none; outline:none; resize:none; border-radius:10px;"></textarea></div>
                        <button type="button" id="save" style="background-color: #AD8C6F; border:none; color: white; font-weight: bold; margin-bottom: 15px; padding: 4px 25px; border-radius: 10px;">SAVE</button>
                        </div>

                        
                        
                    </div>
                </div>

                <div style="width: 100%;">
                    <h5 class="text-center my-4">Taxes and shipping calculated at checkout</h5>
                    <center><button type="button" id="Checkout" name="Place" style="width: 90%; margin-bottom: 50px; padding: 10px 0; background-color:#FFD600; border: none; font-weight: bold; border-radius: 10px;">CHECK OUT</button></center>
                </div>
                
               
            </div>
            
        </form>
        <div class="modal fade" id="insufficientMoneyModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background-color:#F7EEE3;">
                    <div class="modal-header" style="border-bottom: none;">
                        <h5 class="modal-title" id="modalLabel">Error</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Insufficient Money to complete the checkout process.
                    </div>
                    <div class="modal-footer" style="border-top: none;">
                        <a href="myprofile.php"><button type="button" class="btn  text-black" data-bs-dismiss="modal" style="background-color:#FFD600;">View E-Wallet</button></a> 
                        <button type="button" class="btn text-black" data-bs-dismiss="modal" style="background-color: #EDD7B8;">Close</button>
                    </div>

                    
                </div>
            </div>
        </div>

        <div class="modal fade" id="quantityLimitModal" tabindex="-1" aria-labelledby="quantityLimitModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="background-color:#F7EEE3;">
                    <div class="modal-header" style="border-bottom: none;">
                        <h5 class="modal-title" id="quantityLimitModalLabel">Quantity Limit Exceeded</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p id="modalMessage"></p>
                    </div>
                    <div class="modal-footer" style="border-top: none;">
                        <button type="button" class="btn" style="background-color:#FFD600;" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    
   

    function showModal(message) {
    const modal = new bootstrap.Modal(document.getElementById('quantityLimitModal'));
    document.getElementById('modalMessage').textContent = message;
    modal.show();
}

// Add event listeners to each quantity input field
const quantityInputs = document.querySelectorAll('input[type="number"]');

quantityInputs.forEach(input => {
    input.addEventListener('change', (event) => {
    const row = input.closest('tr');
    const maxQuantity = parseInt(row.querySelector('#ProdQuan').value, 10);
    const currentQuantity = parseInt(input.value, 10);

    if (currentQuantity > maxQuantity) {
        // Reset the input value to the max quantity
        input.value = maxQuantity;

        // Recalculate and reset the row's subtotal
        updateRowTotal(row);

        // Show a modal informing the user about the quantity limit
        showModal(`Quantity must be lower or equal to ${maxQuantity}`, row);

        // Recalculate total if checkbox is checked
        const checkbox = row.querySelector('.checkbox');
        if (checkbox && checkbox.checked) {
            calculateTotal();
        }
    } 
    else if (currentQuantity < 1 || input.value == "") {
        // Reset to 1 if quantity is less than 1
        input.value = 1;

        // Recalculate and reset the row's subtotal
        updateRowTotal(row);

        // Show a modal informing the user about the minimum quantity
        showModal(`Quantity must not be less than 1`, row);

        // Recalculate total if checkbox is checked
        const checkbox = row.querySelector('.checkbox');
        if (checkbox && checkbox.checked) {
            calculateTotal();
        }
    } else {
        // Update row total for valid input
        updateRowTotal(row);

        // Recalculate total if checkbox is checked
        const checkbox = row.querySelector('.checkbox');
        if (checkbox && checkbox.checked) {
            calculateTotal();
        }
    }
});

});




window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        // Force reload if the page was loaded from the cache
        window.location.reload(true); // `true` forces a reload from the server
    }
});

// Alternatively, handle back navigation explicitly
window.addEventListener('popstate', () => {
    window.location.reload(true); // Reload when navigating back
});


const Checkout = document.getElementById("Checkout");
const totalPriceElement = document.getElementById('totalPrice');
const checkboxes = document.querySelectorAll('.checkbox');
const TotalAmount = document.getElementById('calculatedPrice');
// const rowTotal = row.querySelector('#subtotal');

// Function to enable/disable Checkout button based on checked checkboxes
function toggleCheckoutButton() {
    const anyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);
    Checkout.disabled = !anyChecked; // Disable Checkout if no checkboxes are checked
}

// Calculate the total price
function calculateTotal() {
    let total = 0;

    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            const row = checkbox.closest('tr');
            const quantity = parseInt(row.querySelector('input[type="number"]').value);
            const price = parseFloat(checkbox.getAttribute('data-price')) / parseInt(row.querySelector('input[type="number"]').defaultValue);
            const Amount = document.getElementById('calculatedPrice');
            total += quantity * price;

            Amount.value = total;
            
        }
    });
    
    TotalAmount.value = total;
    totalPriceElement.textContent = "₱" + Intl.NumberFormat().format(total);

    // Call toggleCheckoutButton after calculating total
    toggleCheckoutButton();
}

// Update the row's total whenever quantity changes
function updateRowTotal(row) {
    const quantity = parseInt(row.querySelector('input[type="number"]').value);
    const unitPrice = parseFloat(row.querySelector('.checkbox').getAttribute('data-price')) / parseInt(row.querySelector('input[type="number"]').defaultValue);
    const rowTotal = row.querySelector('#subtotal');
    const totalValue = quantity * unitPrice;

    rowTotal.textContent = "₱" + Intl.NumberFormat().format(totalValue);
}

// Add event listeners to checkboxes
checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', () => {
        calculateTotal(); // Recalculate total when checkbox is checked/unchecked
    });
});

// Add event listeners to each minus and plus button
document.querySelectorAll('tr').forEach(row => {
    const minusButton = row.querySelector('#minus');
    const plusButton = row.querySelector('#plus');
    const quantityInput = row.querySelector('input[type="number"]');
    const checkbox = row.querySelector('.checkbox');
    
    
    if (minusButton && plusButton && quantityInput) {
        // Initialize quantity
        let quantity = parseInt(quantityInput.value);

        // Disable minus button if quantity is 1
        function disableMinus() {
            minusButton.disabled = quantity <= 1;
        }
        disableMinus();

        // Minus button functionality
        minusButton.addEventListener('click', () => {
            if (quantity > 1) {
                quantity--;
                quantityInput.value = quantity;
                updateRowTotal(row); // Update the row's total
                if (checkbox.checked) calculateTotal(); // Recalculate total if checked
            }
            disableMinus();
        });

        // Plus button functionality
        // Plus button functionality
plusButton.addEventListener('click', () => {
    const maxQuantity = parseInt(row.querySelector('#ProdQuan').value, 10); // Get the maximum quantity

    if (quantity + 1 > maxQuantity) {
        // Show the InsufficientModal
        showModal(`Quantity must be lower or equal to ${maxQuantity}`);
    } else {
        quantity++;
        quantityInput.value = quantity;
        updateRowTotal(row); // Update the row's total
        if (checkbox.checked) calculateTotal(); // Recalculate total if checked
        disableMinus();
    }
});


        // Update total price if quantity changes
        quantityInput.addEventListener('input', () => {
            if(quantityInput.value != "") {
                quantity = parseInt(quantityInput.value) || 1; // Default to 1 if empty or invalid
                updateRowTotal(row); // Update the row's total
                if (checkbox.checked) calculateTotal(); // Recalculate total if checked
            }
            disableMinus();
        });
    }
});

// Save button functionality
const collapseElement = document.getElementById('flush-collapseOne');
document.getElementById('save').addEventListener('click', () => {
    if (collapseElement.classList.contains('show')) {
        const collapseInstance = bootstrap.Collapse.getInstance(collapseElement) || new bootstrap.Collapse(collapseElement);
        collapseInstance.hide();
    }
});

// Initial call to set the state of the Checkout button
toggleCheckoutButton();


document.getElementById('Checkout').addEventListener('click', function () {
    const calculatedPrice = parseFloat(document.getElementById('calculatedPrice').value) || 0;
    const money = parseFloat(document.getElementById('Money').value) || 0;

    // Check for quantity exceeding prodQuan
    let quantityExceeds = false;
    const quantityInputs = document.querySelectorAll('input[type="number"]');
    quantityInputs.forEach(input => {
        const row = input.closest('tr');
        const maxQuantity = parseInt(row.querySelector('#ProdQuan').value, 10);
        const currentQuantity = parseInt(input.value, 10);
        
        if (currentQuantity > maxQuantity) {
            quantityExceeds = true;
            // Optionally, highlight the row or input to show the issue
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid'); // Remove any previous highlighting
        }
    });

    if (quantityExceeds) {
        // Show modal informing the user
        showModal('Some quantities exceed their allowed limit. Please adjust them before proceeding.');
        return; // Prevent further execution if validation fails
    }

    // Check if the money is insufficient
    if (calculatedPrice > money) {
        // Show modal for insufficient money
        var modal = new bootstrap.Modal(document.getElementById('insufficientMoneyModal'));
        modal.show();
    } else {
        // Submit form
        document.querySelector('#mycart-form').submit();
    }
});


    
// Function to reset the checkboxes and other states
function resetCheckboxes() {
    checkboxes.forEach(checkbox => {
        checkbox.checked = false; // Uncheck all checkboxes
    });

    // Reset total price and calculated values
    TotalAmount.value = 0;
    totalPriceElement.textContent = "₱0";

    // Disable the Checkout button
    Checkout.disabled = true;

    // Optionally, reset row totals
    document.querySelectorAll('tr').forEach(row => {
        const rowTotal = row.querySelector('#subtotal');
        if (rowTotal) {
            rowTotal.textContent = "₱0";
        }
    });
}


// Reset the state on page load

// Automatically reload the page when navigating back

    

</script>
</body>
</html>