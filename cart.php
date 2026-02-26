<?php
// cart.php - Shopping Cart Page
require_once 'includes/header.php';
require_once 'dbConfig.php';

// Sample cart data - in real implementation, this would come from session/database
$cart_items = [
    [
        'id' => 1,
        'name' => 'Premium Kente Shirt',
        'image' => 'https://images.unsplash.com/photo-1594736797933-d0ea3ff8db41?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'price' => 699.99,
        'size' => 'M',
        'color' => 'Red & Gold',
        'quantity' => 1,
        'stock' => 15
    ],
    [
        'id' => 2,
        'name' => 'Ankara Print Maxi Dress',
        'image' => 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'price' => 899.99,
        'size' => 'L',
        'color' => 'Multicolor',
        'quantity' => 2,
        'stock' => 8
    ]
];

$subtotal = array_sum(array_map(function($item) {
    return $item['price'] * $item['quantity'];
}, $cart_items));

$shipping = 50.00;
$tax = $subtotal * 0.15; // 15% tax
$total = $subtotal + $shipping + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - AfroStyle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-page {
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

        .cart-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin-bottom: 50px;
        }

        .cart-items {
            background: var(--primary-blue);
            border-radius: 12px;
            padding: 30px;
        }

        .cart-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .item-info {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .item-image {
            width: 80px;
            height: 80px;
            background-size: cover;
            background-position: center;
            border-radius: 8px;
        }

        .item-details h3 {
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .item-options {
            font-size: 0.9rem;
            color: var(--text-gray);
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid var(--border-color);
            background: transparent;
            color: var(--text-light);
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            padding: 5px;
            border: 1px solid var(--border-color);
            background: transparent;
            color: var(--text-light);
            border-radius: 4px;
        }

        .item-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gold);
        }

        .remove-btn {
            background: none;
            border: none;
            color: var(--text-gray);
            cursor: pointer;
            padding: 5px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            color: #e74c3c;
            background: rgba(231, 76, 60, 0.1);
        }

        .cart-summary {
            background: var(--primary-blue);
            border-radius: 12px;
            padding: 30px;
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .summary-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .summary-total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--gold);
            border-bottom: none;
            padding-top: 15px;
            border-top: 2px solid var(--border-color);
        }

        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: var(--gold);
            color: var(--dark-blue);
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .checkout-btn:hover {
            background: var(--light-gold);
        }

        .continue-shopping {
            display: inline-block;
            margin-top: 15px;
            color: var(--text-gray);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .continue-shopping:hover {
            color: var(--gold);
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-cart-icon {
            font-size: 4rem;
            color: var(--text-gray);
            margin-bottom: 20px;
        }

        .empty-cart h2 {
            margin-bottom: 15px;
            color: var(--text-gray);
        }

        .cart-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--gold);
            color: var(--dark-blue);
        }

        .btn-primary:hover {
            background: var(--light-gold);
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-light);
            border: 2px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }

            .cart-header {
                display: none;
            }

            .cart-item {
                grid-template-columns: 1fr;
                gap: 10px;
                text-align: center;
            }

            .item-info {
                flex-direction: column;
                text-align: center;
            }

            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body class="cart-page">
    <div class="container">
        <h1 class="page-title">Shopping Cart</h1>

        <?php if (empty($cart_items)): ?>
            <!-- Empty Cart State -->
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2>Your cart is empty</h2>
                <p>Browse our collection and add some stylish African fashion to your cart!</p>
                <div class="cart-actions">
                    <a href="merchandise.php" class="btn btn-primary">
                        <i class="fas fa-store"></i> Continue Shopping
                    </a>
                    <a href="category.php?category=new" class="btn btn-secondary">
                        <i class="fas fa-star"></i> New Arrivals
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Cart with Items -->
            <div class="cart-content">
                <!-- Cart Items -->
                <div class="cart-items">
                    <div class="cart-header">
                        <div>Product</div>
                        <div>Price</div>
                        <div>Quantity</div>
                        <div>Total</div>
                        <div></div>
                    </div>

                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item" data-item-id="<?php echo $item['id']; ?>">
                        <div class="item-info">
                            <div class="item-image" style="background-image: url('<?php echo $item['image']; ?>');"></div>
                            <div class="item-details">
                                <h3><?php echo $item['name']; ?></h3>
                                <div class="item-options">
                                    Size: <?php echo $item['size']; ?> | Color: <?php echo $item['color']; ?>
                                </div>
                            </div>
                        </div>
                        <div class="item-price">E<?php echo number_format($item['price'], 2); ?></div>
                        <div class="quantity-selector">
                            <button class="quantity-btn decrease-qty">-</button>
                            <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>">
                            <button class="quantity-btn increase-qty">+</button>
                        </div>
                        <div class="item-price">E<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                        <button class="remove-btn" title="Remove item">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    <?php endforeach; ?>

                    <div class="cart-actions">
                        <a href="merchandise.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        <button class="btn btn-secondary" id="updateCart">
                            <i class="fas fa-sync"></i> Update Cart
                        </button>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="cart-summary">
                    <h2 class="summary-title">Order Summary</h2>
                    
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>E<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span>E<?php echo number_format($shipping, 2); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Tax:</span>
                        <span>E<?php echo number_format($tax, 2); ?></span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span>Total:</span>
                        <span>E<?php echo number_format($total, 2); ?></span>
                    </div>

                    <button class="checkout-btn" id="checkoutBtn">
                        <i class="fas fa-lock"></i> Proceed to Checkout
                    </button>

                    <a href="merchandise.php" class="continue-shopping">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Quantity selectors
            const quantityInputs = document.querySelectorAll('.quantity-input');
            const decreaseBtns = document.querySelectorAll('.decrease-qty');
            const increaseBtns = document.querySelectorAll('.increase-qty');

            decreaseBtns.forEach((btn, index) => {
                btn.addEventListener('click', function() {
                    let input = quantityInputs[index];
                    let value = parseInt(input.value);
                    if (value > 1) {
                        input.value = value - 1;
                        updateItemTotal(this.closest('.cart-item'));
                    }
                });
            });

            increaseBtns.forEach((btn, index) => {
                btn.addEventListener('click', function() {
                    let input = quantityInputs[index];
                    let value = parseInt(input.value);
                    let max = parseInt(input.getAttribute('max'));
                    if (value < max) {
                        input.value = value + 1;
                        updateItemTotal(this.closest('.cart-item'));
                    }
                });
            });

            // Update item total when quantity changes
            quantityInputs.forEach(input => {
                input.addEventListener('change', function() {
                    updateItemTotal(this.closest('.cart-item'));
                });
            });

            function updateItemTotal(cartItem) {
                const price = parseFloat(cartItem.querySelector('.item-price').textContent.replace('E', ''));
                const quantity = parseInt(cartItem.querySelector('.quantity-input').value);
                const totalElement = cartItem.querySelectorAll('.item-price')[1];
                totalElement.textContent = 'E' + (price * quantity).toFixed(2);
            }

            // Remove item functionality
            const removeBtns = document.querySelectorAll('.remove-btn');
            removeBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const cartItem = this.closest('.cart-item');
                    if (confirm('Are you sure you want to remove this item from your cart?')) {
                        cartItem.style.opacity = '0';
                        setTimeout(() => {
                            cartItem.remove();
                            // In real implementation, you would update the cart in session/database
                            checkEmptyCart();
                        }, 300);
                    }
                });
            });

            function checkEmptyCart() {
                const cartItems = document.querySelectorAll('.cart-item');
                if (cartItems.length === 0) {
                    // Reload page to show empty cart state
                    location.reload();
                }
            }

            // Update cart
            document.getElementById('updateCart')?.addEventListener('click', function() {
                const cartItems = document.querySelectorAll('.cart-item');
                const updates = [];
                
                cartItems.forEach(item => {
                    const itemId = item.getAttribute('data-item-id');
                    const quantity = parseInt(item.querySelector('.quantity-input').value);
                    updates.push({ id: itemId, quantity: quantity });
                });

                // In real implementation, send updates to server
                console.log('Cart updates:', updates);
                alert('Cart updated successfully!');
            });

            // Checkout button
            document.getElementById('checkoutBtn')?.addEventListener('click', function() {
                // In real implementation, this would redirect to checkout page
                window.location.href = 'checkout.php';
            });
        });
    </script>
</body>
</html>

<?php
require_once 'includes/footer.php';
?>