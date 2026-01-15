<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - FurniHaven</title>
    <link rel="icon" type="image/x-icon" href="Forms/images/furnihaven2.png">
    
     
    
   

    <style>
     
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            line-height: 1.9;
        
        }

        header {
            text-align: center;
        }

      
          header img {
            max-width: 100%;
            height: auto;
            padding-top: 50px;
        }

        .faq-title {
            text-align: center;
            margin: 20px 0;
            font-size: 1.8rem;
            color: #444;
            text-transform: uppercase;
        }


        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
            text-transform: uppercase;
            color: #444;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 18px;
        }

        .faq-section {
            margin-bottom: 20px;
        }

        .faq-section h2 {
            font-size: 1rem;
            margin-bottom: 10px;
            color: #222;
        }

        .faq-section p, .faq-section li {
            margin-bottom: 10px;
            font-size: 0.95rem;
            color: #555;
        }

       
        .highlight {
            font-weight: bold;
        }

        .contact-info {
            margin-top: 20px;
            
            font-size: 0.9rem;
        }

        .contact-info a {
            color: #007BFF;
            text-decoration: none;
        }

        .contact-info a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.5rem;
            }

            .faq-container {
                padding: 15px;
            }

            .faq-section h2 {
                font-size: 1.1rem;
            }

            .faq-section p, .faq-section li {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.3rem;
            }

            header {
                padding: 10px;
            }

            header img {
                max-width: auto;
            }

            .faq-container {
                padding: 10px;
            }

            .faq-section h2 {
                font-size: 1rem;
            }

            .faq-section p, .faq-section li {
                font-size: 0.85rem;
            }

        }
        #office, #outdoor, #dining, #bedroom, #living{
            
            color: #FFD600;
        }

      
    </style>
    <?php
        include 'header.php';
    ?>
</head>
<body style="width:100%;">



   
<header>
        <img src="bg4.png" alt="FurniHaven Banner">
    </header>

    <h1> Frequently Asked Questions </h1> 
    <div class="faq-container">
        <!-- Online Orders -->
        <div class="faq-section">
            <h2>Online Orders</h2>
            <p><span class="highlight">Can I modify my order after placing it?</span><br>
                Once an order is placed, modifications may not be possible. Contact us immediately at <a href="mailto:support@furnihaven.ph">support@furnihaven.ph</a> or +63 917 123 4567 to check if adjustments can still be made.</p>
            <p><span class="highlight">Can I cancel my order?</span><br>
                Orders can be canceled before they are processed for delivery. To cancel, contact us via email or SMS with your order details. Note: Custom or made-to-order items cannot be canceled once production has begun.</p>
            <p><span class="highlight">What should I do if I encounter issues during checkout?</span><br>
                If you experience any technical issues or errors while placing an order, please reach out to us via email or phone for assistance. Include screenshots or error messages for faster resolution.</p>
            <p><span class="highlight">Do you offer installment payment options?</span><br>
                At the moment, we do not offer installment payments for online purchases. Full payment must be made upon checkout or via wallet, and we also offer cash on delivery.</p>
            <p><span class="highlight">What if my order arrives damaged?</span><br>
            Inspect your items upon delivery. If you notice any damage, do not accept the item and inform the delivery team. Contact us with photos and a description of the issue so we can arrange a resolution promptly.</p>
            
            </div>

        <!-- Delivery & Assembly -->
        <div class="faq-section">
            <h2>Delivery & Assembly</h2>
            <p><span class="highlight">How do I schedule delivery?</span><br>
                After confirming your payment, we’ll contact you via the phone number provided at checkout to arrange delivery.</p>
            <ul>
                <li>Metro Manila: 3-15 business days from payment confirmation.</li>
                <li>Visayas & Mindanao: Contact our Sales Team at +63 917 123 4567 for details. <br>
            Note: Deliveries may be rescheduled or delayed due to hazardous conditions like inclement weather. We will inform you of any changes promptly. </li>
            </ul>
            <p><span class="highlight">Can I request a specific delivery time?</span><br>
                Deliveries are scheduled between 9 AM and 5 PM. Due to traffic conditions, exact times cannot be guaranteed, but our team will notify you when en route.</p>
            <p><span class="highlight">Can I reschedule my delivery?</span><br>
                Yes. Notify us at least 24 hours before your scheduled delivery via email <a href="mailto:support@furnihaven.ph">support@furnihaven.ph</a> or phone number +63 917 123 4567 with your name and order number.</p>
            <p><span class="highlight">What happens if I’m unavailable to receive the delivery?</span><br>
            We will reschedule, but additional charges may apply for the new delivery.</p>
            <p><span class="highlight">Important Delivery Notes:</span></p>
           <li> Notify us of restrictions like service elevator unavailability in buildings.</li>
            <li>Village entrance fees are the customer’s responsibility.</li>
            <li>Ensure permits are secured before the delivery date..</li>
       
            </div>

        <!-- Product Warranty -->
        <div class="faq-section">
            <h2>Product Warranty</h2>
            <p><span class="highlight">Do you provide a product warranty?</span><br>
                Yes, all products come with a 60-day manufacturer's warranty against factory defects. Items with defects will be repaired or replaced (subject to availability), or store credit will be provided. Email your sales invoice and photos of the defective item for review.</p>
        </div>

        <!-- Exchange Policy -->
        <div class="faq-section">
            <h2>Exchange Policy</h2>
            <p>Items with factory defects may be exchanged within 7 days, provided:</p>
            <ul>
                <li>Original sales invoice is presented.</li>
                <li>Item is in its original condition and packaging.</li>
                <li>Exchange is completed within 7 days of purchase.</li>
            </ul>
            <p>Change of mind does not qualify for refunds or exchanges. This policy follows Republic Act No. 7394 and applicable DTI regulations.</p>
        </div>

        <!-- Contact Info -->
        <div class="faq-section">
        <div class="contact-info">
              <h2>Contact Us and Location</h2>
            <p>For further inquiries, contact us at:</p>
            <p>Email: <a href="mailto:support@furnihaven.ph">support@furnihaven.ph</a></p>
            <p>Phone: +63 917 123 4567</p>
            <p>Address: FurniHaven Showroom, 1234 Home Avenue, Quezon City, Metro Manila, Philippines 1100</p>
        </div>
    </div>
    </div>
    
        <?php
            include 'footer.php';
        ?>
    
   
</body>

   
</html>
