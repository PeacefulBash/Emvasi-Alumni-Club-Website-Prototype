<?php
// checkout.php - Checkout Process
require_once 'includes/header.php';
require_once 'dbConfig.php';

// Get cart data from localStorage (in real implementation, this would be from session/database)
$cart_items = [];
$subtotal = 0;
$shipping = 50.00;
$tax = 0;
$total = 0;

// Sample data for demonstration
if (isset($_POST['cart_data'])) {
    $cart_items = json_decode($_POST['cart_data'], true);
} else {
    // Fallback sample data
    $cart_items = [
        [
            'id' => 1,
            'name' => 'Premium Kente Shirt',
            'image' => 'https://images.unsplash.com/photo-1594736797933-d0ea3ff8db41?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'price' => 699.99,
            'size' => 'M',
            'color' => 'Red & Gold',
            'quantity' => 1
        ],
        [
            'id' => 2,
            'name' => 'Ankara Print Maxi Dress',
            'image' => 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'price' => 899.99,
            'size' => 'L',
            'color' => 'Multicolor',
            'quantity' => 2
        ]
    ];
}

// Calculate totals
$subtotal = array_sum(array_map(function($item) {
    return $item['price'] * $item['quantity'];
}, $cart_items));

$tax = $subtotal * 0.15; // 15% tax
$total = $subtotal + $shipping + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AfroStyle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .checkout-page {
            font-family: "Poppins", sans-serif;
            color: var(--text-light);
            background-color: var(--dark-blue);
            min-height: 100vh;
            padding: 40px 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-title {
            font-size: 2.5rem;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 700;
        }

        .checkout-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 50px;
        }

        .checkout-form {
            background: var(--primary-blue);
            border-radius: 12px;
            padding: 30px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.3rem;
            margin-bottom: 20px;
            font-weight: 600;
            color: var(--gold);
            border-bottom: 2px solid var(--gold);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-light);
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border-color);
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-blue);
            background: rgba(255, 255, 255, 0.15);
        }

        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border-color);
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            font-size: 1rem;
            cursor: pointer;
        }

        .checkout-summary {
            background: var(--primary-blue);
            border-radius: 12px;
            padding: 30px;
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .order-items {
            margin-bottom: 25px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .item-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .item-image {
            width: 60px;
            height: 60px;
            background-size: cover;
            background-position: center;
            border-radius: 6px;
        }

        .item-details h4 {
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .item-options {
            font-size: 0.8rem;
            color: var(--text-gray);
        }

        .item-total {
            font-weight: 600;
            color: var(--gold);
        }

        .summary-totals {
            border-top: 2px solid var(--border-color);
            padding-top: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .total-final {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--gold);
            border-top: 1px solid var(--border-color);
            padding-top: 12px;
            margin-top: 12px;
        }

        .payment-methods {
            margin: 25px 0;
        }

        .payment-option {
            margin-bottom: 15px;
        }

        .payment-option input {
            margin-right: 10px;
        }

        .place-order-btn {
            width: 100%;
            padding: 15px;
            background: var(--gold);
            color: var(--dark-blue);
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .place-order-btn:hover {
            background: var(--light-gold);
            transform: translateY(-2px);
        }

        .secure-checkout {
            text-align: center;
            margin-top: 15px;
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        .secure-checkout i {
            color: var(--gold);
            margin-right: 5px;
        }

        .form-note {
            font-size: 0.9rem;
            color: var(--text-gray);
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .checkout-content {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body class="checkout-page">
    <div class="container">
        <h1 class="page-title">Checkout</h1>

        <div class="checkout-content">
            <!-- Checkout Form -->
            <div class="checkout-form">
                <form id="checkoutForm">
                    <!-- Customer Information -->
                    <div class="form-section">
                        <h2 class="section-title">Customer Information</h2>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-input" required>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="form-section">
                        <h2 class="section-title">Shipping Address</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="firstName" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="lastName" class="form-input" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Street Address *</label>
                            <input type="text" id="address" name="address" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="apartment">Apartment, Suite, etc. (Optional)</label>
                            <input type="text" id="apartment" name="apartment" class="form-input">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label for="postalCode">Postal Code *</label>
                                <input type="text" id="postalCode" name="postalCode" class="form-input" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="country">Country *</label>
                            <select id="country" name="country" class="form-select" required>
                                <option value="">Select Country</option>
                                <option value="Eswatini">Eswatini</option>
                                <option value="South Africa">South Africa</option>
                                <option value="Botswana">Botswana</option>
                                <option value="Namibia">Namibia</option>
                                <option value="Zimbabwe">Zimbabwe</option>
                                <option value="Mozambique">Mozambique</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-input" required>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-section">
                        <h2 class="section-title">Payment Method</h2>
                        <div class="payment-methods">
                            <div class="payment-option">
                                <input type="radio" id="creditCard" name="paymentMethod" value="creditCard" checked>
                                <label for="creditCard">Credit Card</label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" id="debitCard" name="paymentMethod" value="debitCard">
                                <label for="debitCard">Debit Card</label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" id="mobileMoney" name="paymentMethod" value="mobileMoney">
                                <label for="mobileMoney">Mobile Money</label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" id="bankTransfer" name="paymentMethod" value="bankTransfer">
                                <label for="bankTransfer">Bank Transfer</label>
                            </div>
                        </div>

                        <!-- Credit Card Details (shown by default) -->
                        <div id="creditCardDetails">
                            <div class="form-group">
                                <label for="cardNumber">Card Number *</label>
                                <input type="text" id="cardNumber" name="cardNumber" class="form-input" placeholder="1234 5678 9012 3456">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="expiryDate">Expiry Date *</label>
                                    <input type="text" id="expiryDate" name="expiryDate" class="form-input" placeholder="MM/YY">
                                </div>
                                <div class="form-group">
                                    <label for="cvv">CVV *</label>
                                    <input type="text" id="cvv" name="cvv" class="form-input" placeholder="123">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="cardName">Name on Card *</label>
                                <input type="text" id="cardName" name="cardName" class="form-input">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="checkout-summary">
                <h2 class="section-title">Order Summary</h2>
                
                <div class="order-items">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <div class="item-info">
                            <div class="item-image" style="background-image: url('<?php echo $item['image']; ?>');"></div>
                            <div class="item-details">
                                <h4><?php echo $item['name']; ?></h4>
                                <div class="item-options">
                                    Qty: <?php echo $item['quantity']; ?> | Size: <?php echo $item['size']; ?>
                                </div>
                            </div>
                        </div>
                        <div class="item-total">
                            E<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-totals">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span>E<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="total-row">
                        <span>Shipping:</span>
                        <span>E<?php echo number_format($shipping, 2); ?></span>
                    </div>
                    
                    <div class="total-row">
                        <span>Tax:</span>
                        <span>E<?php echo number_format($tax, 2); ?></span>
                    </div>
                    
                    <div class="total-row total-final">
                        <span>Total:</span>
                        <span>E<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>

                <button type="submit" form="checkoutForm" class="place-order-btn" id="placeOrderBtn">
                    <i class="fas fa-lock"></i> Place Order
                </button>

                <div class="secure-checkout">
                    <i class="fas fa-shield-alt"></i> Secure Checkout • Your information is safe with us
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get cart data from localStorage
            const cart = JSON.parse(localStorage.getItem('afrostyle_cart')) || [];
            
            // Payment method toggle
            const paymentMethods = document.querySelectorAll('input[name="paymentMethod"]');
            const creditCardDetails = document.getElementById('creditCardDetails');
            
            paymentMethods.forEach(method => {
                method.addEventListener('change', function() {
                    if (this.value === 'creditCard' || this.value === 'debitCard') {
                        creditCardDetails.style.display = 'block';
                    } else {
                        creditCardDetails.style.display = 'none';
                    }
                });
            });

            // Form submission
            const checkoutForm = document.getElementById('checkoutForm');
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            
            checkoutForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Basic validation
                const requiredFields = this.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = '#e74c3c';
                    } else {
                        field.style.borderColor = '';
                    }
                });
                
                if (!isValid) {
                    alert('Please fill in all required fields.');
                    return;
                }
                
                if (cart.length === 0) {
                    alert('Your cart is empty. Please add items to your cart before checking out.');
                    return;
                }
                
                // Show loading state
                placeOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                placeOrderBtn.disabled = true;
                
                // Simulate order processing
                setTimeout(() => {
                    // In real implementation, you would send data to server
                    const formData = new FormData(this);
                    const orderData = {
                        customer: Object.fromEntries(formData),
                        cart: cart,
                        total: <?php echo $total; ?>
                    };
                    
                    console.log('Order data:', orderData);
                    
                    // Clear cart
                    localStorage.removeItem('afrostyle_cart');
                    
                    // Redirect to success page (to be created)
                    alert('Order placed successfully! Thank you for your purchase.');
                    window.location.href = 'merchandise.php';
                    
                }, 2000);
            });

            // Real-time validation
            const inputs = checkoutForm.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.style.borderColor = '';
                    }
                });
            });
        });
    </script>
</body>
</html>

<?php
require_once 'includes/footer.php';
?>