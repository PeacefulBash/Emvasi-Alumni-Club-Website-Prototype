<?php
/**
 * EMVASI ALUMNI COFFEE SHOP - WORLD CLASS ORDERING SYSTEM
 */
require_once('dbConfig.php');

// Set current page class for styling
$current_page = basename($_SERVER['PHP_SELF']);
$page_class = str_replace('.php', '-page', $current_page);

// Success message handling
$order_success = isset($_GET['success']) && $_GET['success'] == '1' ? true : false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop | EMVASI Alumni Club</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="includes/assets/css/style.css">
    <style>
        /* CSS (unchanged from previous version) */
        :root {
            --primary-color: #6f4e37;
            --primary-dark: #4a3325;
            --primary-light: #a67c52;
            --secondary-color: #d4af37;
            --accent-green: #00704a;
            --bg-cream: #f9f6f1;
            --bg-white: #ffffff;
            --bg-dark: #2c1810;
            --text-dark: #2c1810;
            --text-medium: #5d4e37;
            --text-light: #8b7355;
            --text-white: #ffffff;
            --border-color: #d4c5b9;
            --input-bg: #ffffff;
            --input-border: #c4b5a9;
            --input-focus: #6f4e37;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body.coffee_shop-page { background-color: var(--bg-cream); font-family: 'Poppins', sans-serif; color: var(--text-dark); overflow-x: hidden; }
        h1, h2, h3, h4, h5 { font-family: 'Playfair Display', serif; color: var(--text-dark); font-weight: 600; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .coffee-hero { background: linear-gradient(135deg, var(--bg-dark) 0%, var(--primary-color) 100%); color: var(--text-white); padding: 100px 0 80px; text-align: center; position: relative; overflow: hidden; }
        .coffee-hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('images/coffee-hero-bg.jpg') center/cover; opacity: 0.15; z-index: 0; }
        .coffee-hero .container { position: relative; z-index: 1; }
        .hero-title { font-size: 3.5rem; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        .hero-subtitle { font-size: 1.3rem; font-weight: 300; margin-bottom: 30px; color: var(--bg-cream); }
        .hero-badge { display: inline-block; background: var(--secondary-color); color: var(--text-dark); padding: 10px 25px; border-radius: 30px; font-weight: 600; margin-top: 20px; }
        .category-nav { background: var(--bg-white); box-shadow: 0 4px 10px rgba(0,0,0,0.08); padding: 20px 0; position: sticky; top: 0; z-index: 50; margin-bottom: 40px; }
        .category-buttons { display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; }
        .category-btn { background: var(--bg-cream); color: var(--text-dark); border: 2px solid var(--border-color); padding: 12px 30px; border-radius: 30px; cursor: pointer; transition: all 0.3s ease; font-weight: 500; font-size: 1rem; }
        .category-btn:hover, .category-btn.active { background: var(--primary-color); color: var(--text-white); border-color: var(--primary-color); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(111, 78, 55, 0.3); }
        .category-btn i { margin-right: 8px; }
        .menu-section { padding: 40px 0; display: none; }
        .menu-section.active { display: block; animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .section-header { text-align: center; margin-bottom: 50px; }
        .section-header h2 { font-size: 2.5rem; color: var(--primary-color); margin-bottom: 10px; }
        .section-description { color: var(--text-medium); font-size: 1.1rem; max-width: 600px; margin: 0 auto; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; margin-top: 30px; }
        .menu-item { background: var(--bg-white); border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 2px solid transparent; }
        .menu-item:hover { transform: translateY(-8px); box-shadow: 0 8px 25px rgba(111, 78, 55, 0.15); border-color: var(--primary-light); }
        .item-image { width: 100%; height: 220px; background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-color) 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--text-white); position: relative; }
        .item-image img { width: 100%; height: 100%; object-fit: cover; }
        .item-badge { position: absolute; top: 15px; right: 15px; background: var(--secondary-color); color: var(--text-dark); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .item-content { padding: 20px; }
        .item-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; }
        .item-name { font-size: 1.3rem; color: var(--text-dark); font-weight: 600; margin: 0; }
        .item-price { font-size: 1.4rem; color: var(--primary-color); font-weight: 700; white-space: nowrap; }
        .item-description { color: var(--text-medium); font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px; }
        .item-size-options { margin: 15px 0; }
        .size-label { font-size: 0.9rem; color: var(--text-dark); font-weight: 500; margin-bottom: 8px; display: block; }
        .size-buttons { display: flex; gap: 8px; }
        .size-btn { flex: 1; padding: 8px; background: var(--bg-cream); border: 2px solid var(--border-color); border-radius: 8px; cursor: pointer; transition: all 0.3s; font-size: 0.85rem; font-weight: 500; color: var(--text-dark); }
        .size-btn:hover, .size-btn.selected { background: var(--primary-color); color: var(--text-white); border-color: var(--primary-color); }
        .add-to-order-btn { width: 100%; padding: 12px; background: var(--primary-color); color: var(--text-white); border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s; margin-top: 10px; }
        .add-to-order-btn:hover { background: var(--primary-dark); transform: scale(1.02); }
        .add-to-order-btn i { margin-right: 8px; }
        .back-to-menu-btn { background: var(--primary-color); color: var(--text-white); border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s; margin-bottom: 20px; display: inline-flex; align-items: center; }
        .back-to-menu-btn i { margin-right: 8px; }
        .back-to-menu-btn:hover { background: var(--primary-dark); transform: translateY(-2px); }
        .success-message { background: #d4edda; border: 2px solid #c3e6cb; color: #155724; padding: 40px; border-radius: 15px; margin: 40px auto; max-width: 600px; text-align: center; display: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .success-message.show { display: block; animation: slideIn 0.5s ease; }
        .success-content i { font-size: 3rem; color: var(--accent-green); margin-bottom: 20px; }
        .success-content h2 { font-size: 2rem; color: var(--primary-color); margin-bottom: 15px; }
        .success-content p { font-size: 1.1rem; color: var(--text-dark); margin-bottom: 15px; }
        .success-content .back-to-menu-btn { margin-top: 20px; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        .cart-button { position: fixed; bottom: 30px; right: 30px; width: 70px; height: 70px; background: var(--primary-color); color: var(--text-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; cursor: pointer; box-shadow: 0 6px 20px rgba(111, 78, 55, 0.4); transition: all 0.3s; z-index: 1000; }
        .cart-button:hover { transform: scale(1.1); box-shadow: 0 8px 25px rgba(111, 78, 55, 0.5); }
        .cart-count { position: absolute; top: -5px; right: -5px; background: var(--secondary-color); color: var(--text-dark); width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 700; border: 3px solid var(--bg-cream); }
        .cart-sidebar { position: fixed; top: 0; right: -450px; width: 450px; height: 100%; background: var(--bg-white); box-shadow: -5px 0 25px rgba(0,0,0,0.2); transition: right 0.3s ease; z-index: 1001; display: flex; flex-direction: column; }
        .cart-sidebar.open { right: 0; }
        .cart-header { background: var(--primary-color); color: var(--text-white); padding: 25px; display: flex; justify-content: space-between; align-items: center; }
        .cart-header h3 { margin: 0; font-size: 1.5rem; color: var(--text-white); }
        .close-cart { background: none; border: none; color: var(--text-white); font-size: 1.8rem; cursor: pointer; transition: transform 0.3s; }
        .close-cart:hover { transform: rotate(90deg); }
        .cart-items { flex: 1; overflow-y: auto; padding: 20px; }
        .cart-item { background: var(--bg-cream); padding: 15px; border-radius: 10px; margin-bottom: 15px; border-left: 4px solid var(--primary-color); }
        .cart-item-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px; }
        .cart-item-name { font-weight: 600; color: var(--text-dark); font-size: 1.05rem; }
        .cart-item-price { color: var(--primary-color); font-weight: 700; font-size: 1.1rem; }
        .cart-item-details { color: var(--text-medium); font-size: 0.9rem; margin-bottom: 10px; }
        .cart-item-controls { display: flex; justify-content: space-between; align-items: center; }
        .quantity-controls { display: flex; gap: 10px; align-items: center; }
        .qty-btn { width: 30px; height: 30px; background: var(--primary-color); color: var(--text-white); border: none; border-radius: 5px; cursor: pointer; font-size: 1.1rem; transition: all 0.3s; }
        .qty-btn:hover { background: var(--primary-dark); }
        .qty-display { min-width: 40px; text-align: center; font-weight: 600; color: var(--text-dark); }
        .remove-item { background: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-size: 0.85rem; transition: all 0.3s; }
        .remove-item:hover { background: #c82333; }
        .empty-cart { text-align: center; padding: 60px 20px; color: var(--text-medium); }
        .empty-cart i { font-size: 4rem; color: var(--primary-light); margin-bottom: 20px; }
        .cart-footer { background: var(--bg-cream); padding: 25px; border-top: 2px solid var(--border-color); }
        .cart-total { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; font-size: 1.3rem; font-weight: 700; color: var(--text-dark); }
        .cart-total-amount { color: var(--primary-color); font-size: 1.8rem; }
        .checkout-btn { width: 100%; padding: 15px; background: var(--accent-green); color: var(--text-white); border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .checkout-btn:hover { background: #005a3c; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 112, 74, 0.3); }
        .checkout-btn:disabled { background: #ccc; cursor: not-allowed; transform: none; }
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.7); display: none; align-items: center; justify-content: center; z-index: 2000; }
        .modal-overlay.active { display: flex; }
        .checkout-modal { background: var(--bg-white); border-radius: 15px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
        .modal-header { background: var(--primary-color); color: var(--text-white); padding: 25px; display: flex; justify-content: space-between; align-items: center; border-radius: 15px 15px 0 0; }
        .modal-header h3 { margin: 0; font-size: 1.8rem; color: var(--text-white); }
        .close-modal { background: none; border: none; color: var(--text-white); font-size: 2rem; cursor: pointer; transition: transform 0.3s; }
        .close-modal:hover { transform: rotate(90deg); }
        .modal-body { padding: 30px; }
        .form-group { margin-bottom: 25px; }
        .form-label { display: block; margin-bottom: 8px; color: var(--text-dark); font-weight: 600; font-size: 1rem; }
        .form-label .required { color: #dc3545; margin-left: 3px; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: 14px 18px; background: var(--input-bg); border: 2px solid var(--input-border); border-radius: 8px; font-size: 1rem; color: var(--text-dark); transition: all 0.3s; font-family: 'Poppins', sans-serif; }
        .form-input::placeholder, .form-textarea::placeholder { color: var(--text-light); opacity: 1; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { outline: none; border-color: var(--input-focus); box-shadow: 0 0 0 3px rgba(111, 78, 55, 0.1); background: var(--bg-white); }
        .form-textarea { resize: vertical; min-height: 100px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .radio-group { display: flex; gap: 20px; margin-top: 10px; }
        .radio-option { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .radio-option input[type="radio"] { width: 20px; height: 20px; cursor: pointer; accent-color: var(--primary-color); }
        .radio-option label { cursor: pointer; color: var(--text-dark); font-weight: 500; }
        .order-summary { background: var(--bg-cream); padding: 20px; border-radius: 10px; margin: 25px 0; border-left: 4px solid var(--primary-color); }
        .order-summary h4 { color: var(--primary-color); margin-bottom: 15px; }
        .summary-item { display: flex; justify-content: space-between; padding: 8px 0; color: var(--text-dark); font-size: 0.95rem; }
        .summary-total { display: flex; justify-content: space-between; padding: 15px 0; margin-top: 15px; border-top: 2px solid var(--border-color); font-size: 1.3rem; font-weight: 700; color: var(--text-dark); }
        .summary-total-amount { color: var(--primary-color); }
        .submit-order-btn { width: 100%; padding: 18px; background: var(--accent-green); color: var(--text-white); border: none; border-radius: 8px; font-size: 1.2rem; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-top: 20px; }
        .submit-order-btn:hover { background: #005a3c; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 112, 74, 0.3); }
        .submit-order-btn i { margin-right: 10px; }
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1.1rem; }
            .menu-grid { grid-template-columns: 1fr; }
            .cart-sidebar { width: 100%; right: -100%; }
            .form-row { grid-template-columns: 1fr; }
            .category-buttons { justify-content: flex-start; overflow-x: auto; padding-bottom: 10px; -webkit-overflow-scrolling: touch; }
            .category-btn { flex-shrink: 0; }
            .checkout-modal { width: 95%; max-height: 95vh; }
            .modal-body { padding: 20px; }
            .cart-button { width: 60px; height: 60px; font-size: 1.5rem; }
            .section-header h2 { font-size: 2rem; }
        }
        @media (max-width: 480px) {
            .hero-title { font-size: 2rem; }
            .item-name { font-size: 1.1rem; }
            .item-price { font-size: 1.2rem; }
        }
    </style>
</head>
<body class="<?php echo $page_class; ?>">
    <?php if ($order_success): ?>
    <div class="success-message show">
        <div class="success-content">
            <i class="fas fa-check-circle"></i>
            <h2>Order Confirmed!</h2>
            <p><strong>Thank you for your order!</strong></p>
            <p>We've received your order<?php echo isset($_GET['order_id']) ? ' (Order #' . htmlspecialchars($_GET['order_id']) . ')' : ''; ?> and will contact you shortly with confirmation details.</p>
            <button class="back-to-menu-btn" onclick="returnToMenu()">
                <i class="fas fa-arrow-left"></i> Back to Menu
            </button>
        </div>
    </div>
    <?php else: ?>
    <?php include('includes/header.php'); ?>
    
    <!-- HERO SECTION -->
    <section class="coffee-hero">
        <div class="container">
            <h1 class="hero-title">☕ EMVASI Coffee Shop</h1>
            <p class="hero-subtitle">Crafted with passion, served with love</p>
            <div class="hero-badge">
                <i class="fas fa-award"></i> Premium Quality Coffee & Fresh Meals
            </div>
        </div>
    </section>

    <!-- CATEGORY NAVIGATION -->
    <section class="category-nav">
        <div class="container">
            <div class="category-buttons">
                <button class="category-btn" data-category="coffee">
                    <i class="fas fa-mug-hot"></i> Coffee
                </button>
                <button class="category-btn" data-category="breakfast">
                    <i class="fas fa-bacon"></i> Breakfast
                </button>
                <button class="category-btn" data-category="lunch">
                    <i class="fas fa-utensils"></i> Light Meals
                </button>
                <button class="category-btn" data-category="pastries">
                    <i class="fas fa-cookie-bite"></i> Pastries
                </button>
                <button class="category-btn" data-category="beverages">
                    <i class="fas fa-glass-water"></i> Cold Drinks
                </button>
            </div>
        </div>
    </section>

    <main>
        <!-- COFFEE SECTION -->
        <section class="menu-section" data-section="coffee">
            <button class="back-to-menu-btn" onclick="showCategoryNav()">
                <i class="fas fa-arrow-left"></i> Back to Menu
            </button>
            <div class="container">
                <div class="section-header">
                    <h2>☕ Premium Coffee Selection</h2>
                    <p class="section-description">Expertly roasted, perfectly brewed. Our signature blends crafted by master baristas.</p>
                </div>
                <div class="menu-grid">
                    <!-- ESPRESSO -->
                    <div class="menu-item" data-item='{"name":"Espresso","category":"coffee","base_price":25}'>
                        <div class="item-image">
                            <i class="fas fa-coffee"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Espresso</h3>
                                <span class="item-price">E25</span>
                            </div>
                            <p class="item-description">Rich, bold, and smooth. The perfect shot of pure coffee excellence.</p>
                            <div class="item-size-options">
                                <span class="size-label">Select Size:</span>
                                <div class="size-buttons">
                                    <button class="size-btn selected" data-size="Single" data-price="25">Single</button>
                                    <button class="size-btn" data-size="Double" data-price="35">Double</button>
                                </div>
                            </div>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- CAPPUCCINO -->
                    <div class="menu-item" data-item='{"name":"Cappuccino","category":"coffee","base_price":35}'>
                        <div class="item-image">
                            <i class="fas fa-mug-hot"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Cappuccino</h3>
                                <span class="item-price">E35</span>
                            </div>
                            <p class="item-description">Velvety espresso with steamed milk and foam. A classic favorite.</p>
                            <div class="item-size-options">
                                <span class="size-label">Select Size:</span>
                                <div class="size-buttons">
                                    <button class="size-btn selected" data-size="Regular" data-price="35">Regular</button>
                                    <button class="size-btn" data-size="Large" data-price="45">Large</button>
                                </div>
                            </div>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- LATTE -->
                    <div class="menu-item" data-item='{"name":"Caffè Latte","category":"coffee","base_price":38}'>
                        <div class="item-image">
                            <i class="fas fa-coffee"></i>
                            <span class="item-badge">Popular</span>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Caffè Latte</h3>
                                <span class="item-price">E38</span>
                            </div>
                            <p class="item-description">Smooth espresso with steamed milk. Creamy and delightful.</p>
                            <div class="item-size-options">
                                <span class="size-label">Select Size:</span>
                                <div class="size-buttons">
                                    <button class="size-btn selected" data-size="Regular" data-price="38">Regular</button>
                                    <button class="size-btn" data-size="Large" data-price="48">Large</button>
                                </div>
                            </div>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- AMERICANO -->
                    <div class="menu-item" data-item='{"name":"Americano","category":"coffee","base_price":30}'>
                        <div class="item-image">
                            <i class="fas fa-mug-hot"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Americano</h3>
                                <span class="item-price">E30</span>
                            </div>
                            <p class="item-description">Espresso with hot water. Bold and refreshing coffee experience.</p>
                            <div class="item-size-options">
                                <span class="size-label">Select Size:</span>
                                <div class="size-buttons">
                                    <button class="size-btn selected" data-size="Regular" data-price="30">Regular</button>
                                    <button class="size-btn" data-size="Large" data-price="40">Large</button>
                                </div>
                            </div>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- MOCHA -->
                    <div class="menu-item" data-item='{"name":"Mocha","category":"coffee","base_price":42}'>
                        <div class="item-image">
                            <i class="fas fa-coffee"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Mocha</h3>
                                <span class="item-price">E42</span>
                            </div>
                            <p class="item-description">Espresso with chocolate and steamed milk. A sweet indulgence.</p>
                            <div class="item-size-options">
                                <span class="size-label">Select Size:</span>
                                <div class="size-buttons">
                                    <button class="size-btn selected" data-size="Regular" data-price="42">Regular</button>
                                    <button class="size-btn" data-size="Large" data-price="52">Large</button>
                                </div>
                            </div>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- FLAT WHITE -->
                    <div class="menu-item" data-item='{"name":"Flat White","category":"coffee","base_price":40}'>
                        <div class="item-image">
                            <i class="fas fa-mug-hot"></i>
                            <span class="item-badge">Barista Choice</span>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Flat White</h3>
                                <span class="item-price">E40</span>
                            </div>
                            <p class="item-description">Microfoam perfection. Smooth, velvety, and rich in flavor.</p>
                            <div class="item-size-options">
                                <span class="size-label">Select Size:</span>
                                <div class="size-buttons">
                                    <button class="size-btn selected" data-size="Regular" data-price="40">Regular</button>
                                    <button class="size-btn" data-size="Large" data-price="50">Large</button>
                                </div>
                            </div>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BREAKFAST SECTION -->
        <section class="menu-section" data-section="breakfast">
            <button class="back-to-menu-btn" onclick="showCategoryNav()">
                <i class="fas fa-arrow-left"></i> Back to Menu
            </button>
            <div class="container">
                <div class="section-header">
                    <h2>🍳 Breakfast Delights</h2>
                    <p class="section-description">Start your day right with our fresh, hearty breakfast options.</p>
                </div>
                <div class="menu-grid">
                    <!-- CROISSANT SANDWICH -->
                    <div class="menu-item" data-item='{"name":"Croissant Sandwich","category":"breakfast","base_price":50}'>
                        <div class="item-image">
                            <i class="fas fa-bread-slice"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Croissant Sandwich</h3>
                                <span class="item-price">E50</span>
                            </div>
                            <p class="item-description">Flaky croissant with egg, cheese, and bacon or avocado.</p>
                            <div class="item-size-options">
                                <span class="size-label">Select Type:</span>
                                <div class="size-buttons">
                                    <button class="size-btn selected" data-size="Bacon" data-price="50">Bacon</button>
                                    <button class="size-btn" data-size="Avocado" data-price="48">Avocado</button>
                                </div>
                            </div>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- BREAKFAST BURRITO -->
                    <div class="menu-item" data-item='{"name":"Breakfast Burrito","category":"breakfast","base_price":60}'>
                        <div class="item-image">
                            <i class="fas fa-egg"></i>
                            <span class="item-badge">Popular</span>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Breakfast Burrito</h3>
                                <span class="item-price">E60</span>
                            </div>
                            <p class="item-description">Scrambled eggs, sausage, cheese, and veggies in a warm tortilla.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- OATMEAL BOWL -->
                    <div class="menu-item" data-item='{"name":"Oatmeal Bowl","category":"breakfast","base_price":35}'>
                        <div class="item-image">
                            <i class="fas fa-bowl-food"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Oatmeal Bowl</h3>
                                <span class="item-price">E35</span>
                            </div>
                            <p class="item-description">Warm oatmeal with fresh fruit, nuts, and honey.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- LIGHT MEALS SECTION -->
        <section class="menu-section" data-section="lunch">
            <button class="back-to-menu-btn" onclick="showCategoryNav()">
                <i class="fas fa-arrow-left"></i> Back to Menu
            </button>
            <div class="container">
                <div class="section-header">
                    <h2>🥗 Light Meals & Lunch</h2>
                    <p class="section-description">Fresh, delicious, and satisfying options for any time of day.</p>
                </div>
                <div class="menu-grid">
                    <!-- CHICKEN WRAP -->
                    <div class="menu-item" data-item='{"name":"Chicken Wrap","category":"lunch","base_price":55}'>
                        <div class="item-image">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Chicken Wrap</h3>
                                <span class="item-price">E55</span>
                            </div>
                            <p class="item-description">Grilled chicken, lettuce, tomato, and mayo in a soft wrap.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- CAESAR SALAD -->
                    <div class="menu-item" data-item='{"name":"Caesar Salad","category":"lunch","base_price":45}'>
                        <div class="item-image">
                            <i class="fas fa-leaf"></i>
                            <span class="item-badge">Healthy</span>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Caesar Salad</h3>
                                <span class="item-price">E45</span>
                            </div>
                            <p class="item-description">Crisp romaine, croutons, parmesan, and classic Caesar dressing.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- TURKEY SANDWICH -->
                    <div class="menu-item" data-item='{"name":"Turkey Sandwich","category":"lunch","base_price":50}'>
                        <div class="item-image">
                            <i class="fas fa-bread-slice"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Turkey Sandwich</h3>
                                <span class="item-price">E50</span>
                            </div>
                            <p class="item-description">Sliced turkey, avocado, lettuce, and mustard on whole grain.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PASTRIES SECTION -->
        <section class="menu-section" data-section="pastries">
            <button class="back-to-menu-btn" onclick="showCategoryNav()">
                <i class="fas fa-arrow-left"></i> Back to Menu
            </button>
            <div class="container">
                <div class="section-header">
                    <h2>🥐 Fresh Pastries & Treats</h2>
                    <p class="section-description">Baked fresh daily. The perfect accompaniment to your coffee.</p>
                </div>
                <div class="menu-grid">
                    <!-- BUTTER CROISSANT -->
                    <div class="menu-item" data-item='{"name":"Butter Croissant","category":"pastries","base_price":25}'>
                        <div class="item-image">
                            <i class="fas fa-croissant"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Butter Croissant</h3>
                                <span class="item-price">E25</span>
                            </div>
                            <p class="item-description">Flaky, buttery croissant baked fresh daily.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- CHOCOLATE MUFFIN -->
                    <div class="menu-item" data-item='{"name":"Chocolate Muffin","category":"pastries","base_price":30}'>
                        <div class="item-image">
                            <i class="fas fa-cookie"></i>
                            <span class="item-badge">Popular</span>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Chocolate Muffin</h3>
                                <span class="item-price">E30</span>
                            </div>
                            <p class="item-description">Rich chocolate muffin with a soft, moist center.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- CINNAMON ROLL -->
                    <div class="menu-item" data-item='{"name":"Cinnamon Roll","category":"pastries","base_price":35}'>
                        <div class="item-image">
                            <i class="fas fa-cookie-bite"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Cinnamon Roll</h3>
                                <span class="item-price">E35</span>
                            </div>
                            <p class="item-description">Sweet, swirled roll with cinnamon and icing.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- COLD BEVERAGES SECTION -->
        <section class="menu-section" data-section="beverages">
            <button class="back-to-menu-btn" onclick="showCategoryNav()">
                <i class="fas fa-arrow-left"></i> Back to Menu
            </button>
            <div class="container">
                <div class="section-header">
                    <h2>🥤 Cold Drinks & Refreshments</h2>
                    <p class="section-description">Cool down with our selection of iced coffees, smoothies, and fresh juices.</p>
                </div>
                <div class="menu-grid">
                    <!-- ICED LATTE -->
                    <div class="menu-item" data-item='{"name":"Iced Latte","category":"beverages","base_price":40}'>
                        <div class="item-image">
                            <i class="fas fa-glass-water"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Iced Latte</h3>
                                <span class="item-price">E40</span>
                            </div>
                            <p class="item-description">Chilled espresso with milk over ice.</p>
                            <div class="item-size-options">
                                <span class="size-label">Select Size:</span>
                                <div class="size-buttons">
                                    <button class="size-btn selected" data-size="Regular" data-price="40">Regular</button>
                                    <button class="size-btn" data-size="Large" data-price="50">Large</button>
                                </div>
                            </div>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- MANGO SMOOTHIE -->
                    <div class="menu-item" data-item='{"name":"Mango Smoothie","category":"beverages","base_price":45}'>
                        <div class="item-image">
                            <i class="fas fa-blender"></i>
                            <span class="item-badge">Healthy</span>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Mango Smoothie</h3>
                                <span class="item-price">E45</span>
                            </div>
                            <p class="item-description">Fresh mango blended with yogurt and ice.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>

                    <!-- FRESH ORANGE JUICE -->
                    <div class="menu-item" data-item='{"name":"Fresh Orange Juice","category":"beverages","base_price":35}'>
                        <div class="item-image">
                            <i class="fas fa-glass-citrus"></i>
                        </div>
                        <div class="item-content">
                            <div class="item-header">
                                <h3 class="item-name">Fresh Orange Juice</h3>
                                <span class="item-price">E35</span>
                            </div>
                            <p class="item-description">Freshly squeezed orange juice, full of vitamin C.</p>
                            <button class="add-to-order-btn">
                                <i class="fas fa-plus-circle"></i> Add to Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FLOATING CART BUTTON -->
    <div class="cart-button" onclick="toggleCart()">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-count">0</span>
    </div>

    <!-- CART SIDEBAR -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3><i class="fas fa-shopping-bag"></i> Your Order</h3>
            <button class="close-cart" onclick="toggleCart()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="empty-cart">
                <i class="fas fa-shopping-basket"></i>
                <h4>Your cart is empty</h4>
                <p>Start adding items from our menu</p>
            </div>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span class="cart-total-amount">E0.00</span>
            </div>
            <button class="checkout-btn" onclick="openCheckoutModal()" disabled>
                <i class="fas fa-cash-register"></i> Proceed to Checkout
            </button>
        </div>
    </div>

    <!-- CHECKOUT MODAL -->
    <div class="modal-overlay" id="checkoutModal">
        <div class="checkout-modal">
            <div class="modal-header">
                <h3><i class="fas fa-clipboard-check"></i> Complete Your Order</h3>
                <button class="close-modal" onclick="closeCheckoutModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="checkoutForm" action="coffee_shop_process.php" method="POST">
                    <h4 style="color: var(--primary-color); margin-bottom: 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">
                        <i class="fas fa-user"></i> Customer Information
                    </h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Full Name <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="customer_name" 
                                class="form-input" 
                                placeholder="Enter your full name" 
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                Phone Number <span class="required">*</span>
                            </label>
                            <input 
                                type="tel" 
                                name="customer_phone" 
                                class="form-input" 
                                placeholder="+268 7XXX XXXX" 
                                required
                            >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Email Address
                        </label>
                        <input 
                            type="email" 
                            name="customer_email" 
                            class="form-input" 
                            placeholder="your.email@example.com"
                        >
                    </div>
                    <h4 style="color: var(--primary-color); margin: 30px 0 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">
                        <i class="fas fa-truck"></i> Order Type
                    </h4>
                    <div class="form-group">
                        <label class="form-label">
                            How would you like to receive your order? <span class="required">*</span>
                        </label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input 
                                    type="radio" 
                                    id="pickup" 
                                    name="order_type" 
                                    value="pickup" 
                                    checked 
                                    onchange="toggleDeliveryAddress()"
                                >
                                <label for="pickup">Pickup from Coffee Shop</label>
                            </div>
                            <div class="radio-option">
                                <input 
                                    type="radio" 
                                    id="delivery" 
                                    name="order_type" 
                                    value="delivery"
                                    onchange="toggleDeliveryAddress()"
                                >
                                <label for="delivery">Delivery</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" id="deliveryAddressGroup" style="display: none;">
                        <label class="form-label">
                            Delivery Address <span class="required">*</span>
                        </label>
                        <textarea 
                            name="delivery_address" 
                            class="form-textarea" 
                            placeholder="Enter your complete delivery address with landmarks"
                            rows="3"
                        ></textarea>
                        <small style="color: var(--text-medium); display: block; margin-top: 5px;">
                            <i class="fas fa-info-circle"></i> Additional delivery charges may apply
                        </small>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Preferred Date <span class="required">*</span>
                            </label>
                            <input 
                                type="date" 
                                name="preferred_date" 
                                class="form-input" 
                                required
                                min="<?php echo date('Y-m-d'); ?>"
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                Preferred Time <span class="required">*</span>
                            </label>
                            <input 
                                type="time" 
                                name="preferred_time" 
                                class="form-input" 
                                required
                            >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Special Instructions (Optional)
                        </label>
                        <textarea 
                            name="special_instructions" 
                            class="form-textarea" 
                            placeholder="Any dietary restrictions, allergies, or special requests?"
                            rows="3"
                        ></textarea>
                    </div>
                    <div class="order-summary">
                        <h4><i class="fas fa-receipt"></i> Order Summary</h4>
                        <div id="modalOrderSummary"></div>
                        <div class="summary-total">
                            <span>Total Amount:</span>
                            <span class="summary-total-amount" id="modalTotal">E0.00</span>
                        </div>
                    </div>
                    <input type="hidden" name="order_items" id="orderItemsJson">
                    <input type="hidden" name="total_amount" id="totalAmountInput">
                    <button type="submit" class="submit-order-btn">
                        <i class="fas fa-check-circle"></i> Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- JAVASCRIPT -->
      <?php include('includes/footer.php'); ?>
    <script>
        // ========== GLOBAL VARIABLES ==========
        let cart = []; // Array to store cart items
        let cartTotal = 0; // Total cart amount

        // ========== CATEGORY NAVIGATION ==========
        document.addEventListener('DOMContentLoaded', function() {
            // Category button click handlers
            const categoryButtons = document.querySelectorAll('.category-btn');
            const menuSections = document.querySelectorAll('.menu-section');
            const categoryNav = document.querySelector('.category-nav');
            
            // Ensure no sections are active on page load
            menuSections.forEach(section => section.classList.remove('active'));
            
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    menuSections.forEach(section => section.classList.remove('active'));
                    const category = this.getAttribute('data-category');
                    const targetSection = document.querySelector(`[data-section="${category}"]`);
                    if (targetSection) {
                        targetSection.classList.add('active');
                    }
                    categoryNav.style.display = 'none';
                    targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });
            
            window.showCategoryNav = function() {
                categoryNav.style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };
            
            window.returnToMenu = function() {
                window.location.href = 'coffee_shop.php';
            };
            
            // Clear cart on successful order
            const successMessage = document.querySelector('.success-message.show');
            if (successMessage) {
                cart = [];
                updateCart();
                updateCartCount();
            }
            
            // ========== SIZE SELECTION HANDLERS ==========
            const sizeButtons = document.querySelectorAll('.size-btn');
            sizeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const siblings = this.parentElement.querySelectorAll('.size-btn');
                    siblings.forEach(btn => btn.classList.remove('selected'));
                    this.classList.add('selected');
                });
            });
            
            // ========== ADD TO CART HANDLERS ==========
            const addToCartButtons = document.querySelectorAll('.add-to-order-btn');
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const menuItem = this.closest('.menu-item');
                    const itemData = JSON.parse(menuItem.getAttribute('data-item'));
                    const sizeOptions = menuItem.querySelector('.item-size-options');
                    let selectedSize = null;
                    let selectedPrice = itemData.base_price;
                    if (sizeOptions) {
                        const selectedSizeBtn = sizeOptions.querySelector('.size-btn.selected');
                        if (selectedSizeBtn) {
                            selectedSize = selectedSizeBtn.getAttribute('data-size');
                            selectedPrice = parseFloat(selectedSizeBtn.getAttribute('data-price'));
                        }
                    }
                    const cartItem = {
                        name: itemData.name,
                        category: itemData.category,
                        size: selectedSize,
                        price: selectedPrice,
                        quantity: 1,
                        id: Date.now()
                    };
                    addToCart(cartItem);
                    this.innerHTML = '<i class="fas fa-check"></i> Added!';
                    this.style.background = 'var(--accent-green)';
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-plus-circle"></i> Add to Order';
                        this.style.background = 'var(--primary-color)';
                    }, 1500);
                });
            });
        });

        // ========== CART MANAGEMENT FUNCTIONS ==========
        function addToCart(item) {
            cart.push(item);
            updateCart();
            updateCartCount();
        }
        
        function removeFromCart(itemId) {
            cart = cart.filter(item => item.id !== itemId);
            updateCart();
            updateCartCount();
        }
        
        function updateQuantity(itemId, change) {
            const item = cart.find(i => i.id === itemId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromCart(itemId);
                } else {
                    updateCart();
                }
            }
        }
        
        function updateCart() {
            const cartItemsContainer = document.getElementById('cartItems');
            const cartTotalElement = document.querySelector('.cart-total-amount');
            const checkoutBtn = document.querySelector('.checkout-btn');
            cartTotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-basket"></i>
                        <h4>Your cart is empty</h4>
                        <p>Start adding items from our menu</p>
                    </div>
                `;
                checkoutBtn.disabled = true;
            } else {
                let cartHTML = '';
                cart.forEach(item => {
                    cartHTML += `
                        <div class="cart-item">
                            <div class="cart-item-header">
                                <span class="cart-item-name">${item.name}</span>
                                <span class="cart-item-price">E${(item.price * item.quantity).toFixed(2)}</span>
                            </div>
                            <div class="cart-item-details">
                                ${item.size ? `Size: ${item.size} • ` : ''}E${item.price.toFixed(2)} each
                            </div>
                            <div class="cart-item-controls">
                                <div class="quantity-controls">
                                    <button class="qty-btn" onclick="updateQuantity(${item.id}, -1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <span class="qty-display">${item.quantity}</span>
                                    <button class="qty-btn" onclick="updateQuantity(${item.id}, 1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <button class="remove-item" onclick="removeFromCart(${item.id})">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    `;
                });
                cartItemsContainer.innerHTML = cartHTML;
                checkoutBtn.disabled = false;
            }
            cartTotalElement.textContent = `E${cartTotal.toFixed(2)}`;
        }
        
        function updateCartCount() {
            const cartCountElement = document.querySelector('.cart-count');
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCountElement.textContent = totalItems;
            cartCountElement.style.display = totalItems === 0 ? 'none' : 'flex';
        }
        
        function toggleCart() {
            const cartSidebar = document.getElementById('cartSidebar');
            cartSidebar.classList.toggle('open');
        }
        
        function openCheckoutModal() {
            if (cart.length === 0) return;
            const modal = document.getElementById('checkoutModal');
            modal.classList.add('active');
            updateModalOrderSummary();
            const dateInput = document.querySelector('input[name="preferred_date"]');
            const today = new Date().toISOString().split('T')[0];
            dateInput.setAttribute('min', today);
            dateInput.value = today;
        }
        
        function closeCheckoutModal() {
            const modal = document.getElementById('checkoutModal');
            modal.classList.remove('active');
        }
        
        document.getElementById('checkoutModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCheckoutModal();
            }
        });
        
        function updateModalOrderSummary() {
            const summaryContainer = document.getElementById('modalOrderSummary');
            const modalTotal = document.getElementById('modalTotal');
            const orderItemsJson = document.getElementById('orderItemsJson');
            const totalAmountInput = document.getElementById('totalAmountInput');
            let summaryHTML = '';
            cart.forEach(item => {
                summaryHTML += `
                    <div class="summary-item">
                        <span>${item.quantity}x ${item.name}${item.size ? ' (' + item.size + ')' : ''}</span>
                        <strong>E${(item.price * item.quantity).toFixed(2)}</strong>
                    </div>
                `;
            });
            summaryContainer.innerHTML = summaryHTML;
            modalTotal.textContent = `E${cartTotal.toFixed(2)}`;
            orderItemsJson.value = JSON.stringify(cart);
            totalAmountInput.value = cartTotal.toFixed(2);
        }
        
        function toggleDeliveryAddress() {
            const deliveryRadio = document.getElementById('delivery');
            const addressGroup = document.getElementById('deliveryAddressGroup');
            const addressTextarea = addressGroup.querySelector('textarea');
            if (deliveryRadio.checked) {
                addressGroup.style.display = 'block';
                addressTextarea.required = true;
            } else {
                addressGroup.style.display = 'none';
                addressTextarea.required = false;
            }
        }
        
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();
            if (cart.length === 0) {
                alert('Your cart is empty. Please add items before checkout.');
                return;
            }
            this.submit();
        });
        
    </script>
</body>
</html>