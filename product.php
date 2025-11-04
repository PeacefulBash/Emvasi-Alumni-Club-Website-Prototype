<?php
// product.php - Individual Product Page
require_once 'includes/header.php';
require_once 'dbConfig.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// In real implementation, you would fetch product data from database
// For now, we'll use placeholder data
$product = [
    'id' => $product_id,
    'name' => 'Premium Kente Shirt',
    'category' => 'Men\'s Traditional',
    'price' => 699.99,
    'compare_price' => 899.99,
    'description' => 'High-quality Kente print shirt made from premium cotton. Features authentic African patterns with modern tailoring. Perfect for special occasions, ceremonies, or making a fashion statement.',
    'features' => [
        '100% Premium Cotton',
        'Authentic Kente Print',
        'Modern Tailored Fit',
        'Handcrafted Details',
        'Machine Washable'
    ],
    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
    'colors' => [
        ['name' => 'Red & Gold', 'value' => '#c53030'],
        ['name' => 'Blue & Silver', 'value' => '#3182ce'],
        ['name' => 'Green & Gold', 'value' => '#38a169']
    ],
    'images' => [
        'https://images.unsplash.com/photo-1594736797933-d0ea3ff8db41?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1506634572416-48cdfe530110?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1519457431-44ccd64a579b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
    ],
    'in_stock' => true,
    'sku' => 'AKS' . str_pad($product_id, 3, '0', STR_PAD_LEFT)
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - AfroStyle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .product-page {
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

        .breadcrumb {
            margin-bottom: 30px;
        }

        .breadcrumb a {
            color: var(--text-gray);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: var(--gold);
        }

        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 60px;
        }

        .product-gallery {
            position: relative;
        }

        .main-image {
            width: 100%;
            height: 500px;
            background-size: cover;
            background-position: center;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .image-thumbnails {
            display: flex;
            gap: 10px;
        }

        .thumbnail {
            width: 80px;
            height: 80px;
            background-size: cover;
            background-position: center;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .thumbnail.active {
            border-color: var(--gold);
        }

        .product-info {
            padding: 20px 0;
        }

        .product-category {
            color: var(--text-gray);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .product-title {
            font-size: 2.2rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .current-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
        }

        .original-price {
            font-size: 1.3rem;
            color: var(--text-gray);
            text-decoration: line-through;
        }

        .product-description {
            line-height: 1.6;
            margin-bottom: 25px;
            color: var(--text-gray);
        }

        .product-features {
            margin-bottom: 25px;
        }

        .features-list {
            list-style: none;
        }

        .features-list li {
            padding: 5px 0;
            position: relative;
            padding-left: 25px;
        }

        .features-list li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--gold);
            font-weight: bold;
        }

        .option-section {
            margin-bottom: 25px;
        }

        .option-title {
            font-size: 1.1rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .size-options {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .size-option {
            padding: 10px 15px;
            border: 2px solid var(--border-color);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .size-option.selected {
            border-color: var(--gold);
            background: rgba(212, 175, 55, 0.1);
        }

        .color-options {
            display: flex;
            gap: 15px;
        }

        .color-option {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            position: relative;
        }

        .color-option.selected {
            border-color: var(--gold);
        }

        .color-name {
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 2px solid var(--border-color);
            background: transparent;
            color: var(--text-light);
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .quantity-input {
            width: 60px;
            text-align: center;
            padding: 10px;
            border: 2px solid var(--border-color);
            background: transparent;
            color: var(--text-light);
            border-radius: 6px;
            font-size: 1.1rem;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .btn-large {
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
        }

        .btn-primary {
            background: var(--gold);
            color: var(--dark-blue);
            flex: 2;
        }

        .btn-primary:hover {
            background: var(--light-gold);
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-light);
            border: 2px solid var(--border-color);
            flex: 1;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .product-meta {
            border-top: 1px solid var(--border-color);
            padding-top: 20px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: var(--text-gray);
        }

        .related-products {
            margin-top: 60px;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .main-image {
                height: 400px;
            }

            .product-title {
                font-size: 1.8rem;
            }

            .current-price {
                font-size: 1.6rem;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body class="product-page">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="merchandise.php">Home</a> / 
            <a href="category.php?category=mens">Men</a> / 
            <a href="category.php?category=traditional">Traditional</a> / 
            <span><?php echo $product['name']; ?></span>
        </div>

        <!-- Product Detail -->
        <div class="product-detail">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="main-image" style="background-image: url('<?php echo $product['images'][0]; ?>');" id="mainImage"></div>
                <div class="image-thumbnails">
                    <?php foreach ($product['images'] as $index => $image): ?>
                    <div class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" 
                         style="background-image: url('<?php echo $image; ?>');"
                         data-image="<?php echo $image; ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info">
                <div class="product-category"><?php echo $product['category']; ?></div>
                <h1 class="product-title"><?php echo $product['name']; ?></h1>
                
                <div class="product-price">
                    <span class="current-price">E<?php echo number_format($product['price'], 2); ?></span>
                    <?php if ($product['compare_price']): ?>
                    <span class="original-price">E<?php echo number_format($product['compare_price'], 2); ?></span>
                    <?php endif; ?>
                </div>

                <div class="product-description">
                    <?php echo $product['description']; ?>
                </div>

                <div class="product-features">
                    <ul class="features-list">
                        <?php foreach ($product['features'] as $feature): ?>
                        <li><?php echo $feature; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Size Options -->
                <div class="option-section">
                    <div class="option-title">Size</div>
                    <div class="size-options">
                        <?php foreach ($product['sizes'] as $size): ?>
                        <div class="size-option" data-size="<?php echo $size; ?>">
                            <?php echo $size; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Color Options -->
                <div class="option-section">
                    <div class="option-title">Color</div>
                    <div class="color-options">
                        <?php foreach ($product['colors'] as $index => $color): ?>
                        <div class="color-option <?php echo $index === 0 ? 'selected' : ''; ?>" 
                             style="background-color: <?php echo $color['value']; ?>;"
                             data-color="<?php echo $color['name']; ?>">
                            <span class="color-name"><?php echo $color['name']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Quantity Selector -->
                <div class="option-section">
                    <div class="option-title">Quantity</div>
                    <div class="quantity-selector">
                        <button class="quantity-btn" id="decreaseQty">-</button>
                        <input type="number" class="quantity-input" id="quantity" value="1" min="1" max="10">
                        <button class="quantity-btn" id="increaseQty">+</button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button class="btn-large btn-primary add-to-cart">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <button class="btn-large btn-secondary add-to-wishlist">
                        <i class="far fa-heart"></i> Wishlist
                    </button>
                </div>

                <!-- Product Meta -->
                <div class="product-meta">
                    <div class="meta-item">
                        <i class="fas fa-box"></i>
                        <span><?php echo $product['in_stock'] ? 'In Stock' : 'Out of Stock'; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>SKU: <?php echo $product['sku']; ?></span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-truck"></i>
                        <span>Free shipping on orders over E500</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-undo"></i>
                        <span>30-day return policy</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <section class="related-products">
            <h2 class="section-title">You May Also Like</h2>
            <div class="products-grid">
                <!-- Repeat the product card structure from category.php -->
                <?php for($i = 1; $i <= 4; $i++): ?>
                <div class="product-card">
                    <div class="product-badge"><?php echo $i % 2 == 0 ? 'New' : ''; ?></div>
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1506634572416-48cdfe530110?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');">
                        <div class="product-overlay">
                            <button class="quick-view-btn">Quick View</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Men's Traditional</div>
                        <h3 class="product-title">African Print Shirt <?php echo $i; ?></h3>
                        <div class="product-price">
                            <span class="current-price">E<?php echo number_format(599.99 + ($i * 50), 2); ?></span>
                        </div>
                        <div class="product-actions">
                            <button class="action-btn add-to-cart">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button class="action-btn wishlist">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </section>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Cart array to store items
        let cart = JSON.parse(localStorage.getItem('afrostyle_cart')) || [];
        
        // Update cart count in header
        function updateCartCount() {
            const cartCount = document.querySelector('.cart-count');
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            if (cartCount) {
                cartCount.textContent = totalItems;
            }
        }

        // Image gallery functionality
        const thumbnails = document.querySelectorAll('.thumbnail');
        const mainImage = document.getElementById('mainImage');

        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', function() {
                const imageUrl = this.getAttribute('data-image');
                mainImage.style.backgroundImage = `url('${imageUrl}')`;
                
                // Update active thumbnail
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Size selection
        const sizeOptions = document.querySelectorAll('.size-option');
        sizeOptions.forEach(option => {
            option.addEventListener('click', function() {
                sizeOptions.forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        // Color selection
        const colorOptions = document.querySelectorAll('.color-option');
        colorOptions.forEach(option => {
            option.addEventListener('click', function() {
                colorOptions.forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        // Quantity selector
        const quantityInput = document.getElementById('quantity');
        const decreaseBtn = document.getElementById('decreaseQty');
        const increaseBtn = document.getElementById('increaseQty');

        decreaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value > 1) {
                quantityInput.value = value - 1;
            }
        });

        increaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value < 10) {
                quantityInput.value = value + 1;
            }
        });

        // Add to cart functionality
        const addToCartBtn = document.querySelector('.add-to-cart');
        addToCartBtn.addEventListener('click', function() {
            const size = document.querySelector('.size-option.selected')?.getAttribute('data-size') || 'M';
            const color = document.querySelector('.color-option.selected')?.getAttribute('data-color') || 'Red & Gold';
            const quantity = parseInt(quantityInput.value);
            const productId = <?php echo $product['id']; ?>;
            const productName = '<?php echo $product['name']; ?>';
            const productPrice = <?php echo $product['price']; ?>;
            const productImage = '<?php echo $product['images'][0]; ?>';
            
            // Check if product already in cart
            const existingItem = cart.find(item => item.id === productId.toString());
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    id: productId.toString(),
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    quantity: quantity,
                    size: size,
                    color: color
                });
            }
            
            // Save to localStorage
            localStorage.setItem('afrostyle_cart', JSON.stringify(cart));
            
            // Update cart count
            updateCartCount();
            
            // Visual feedback
            this.innerHTML = '<i class="fas fa-check"></i> Added to Cart';
            this.style.background = '#4CAF50';
            
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-cart"></i> Add to Cart';
                this.style.background = '';
            }, 2000);
            
            console.log('Added to cart:', { 
                id: productId, 
                name: productName, 
                quantity: quantity, 
                size: size, 
                color: color 
            });
        });

        // Wishlist functionality
        const wishlistBtn = document.querySelector('.add-to-wishlist');
        wishlistBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                this.innerHTML = '<i class="fas fa-heart"></i> In Wishlist';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                this.innerHTML = '<i class="far fa-heart"></i> Wishlist';
            }
        });

        // Initialize cart count on page load
        updateCartCount();
    });
</script>
</body>
</html>

<?php
require_once 'includes/footer.php';
?>