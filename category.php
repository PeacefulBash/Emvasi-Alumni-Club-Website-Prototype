<?php
// category.php - Category Product Listing Page

// Fix the require paths - header and footer are in includes/ directory
require_once 'includes/header.php';
require_once 'dbConfig.php';

// Get category from URL
$category_slug = isset($_GET['category']) ? $_GET['category'] : 'all';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Get category name from slug
$category_names = [
    'mens' => 'Men\'s Collection',
    'womens' => 'Women\'s Collection',
    'kids' => 'Kids\' Collection',
    'traditional' => 'Traditional Wear',
    'accessories' => 'Accessories',
    'new' => 'New Arrivals',
    'sale' => 'Sale Items',
    'all' => 'All Products'
];

$category_name = $category_names[$category_slug] ?? 'Products';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_name; ?> - UniStyle</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Category Page Styles */
        .product-title-link {
    text-decoration: none;
    color: inherit;
}

.product-title-link:hover .product-title {
    color: var(--gold);
}
        :root {
            --primary-blue: #1a365d;
            --dark-blue: #0f1f38;
            --accent-blue: #2d5aa0;
            --light-blue: #4a7bc8;
            --gold: #d4af37;
            --light-gold: #f4e4a9;
            --text-light: #f8f9fa;
            --text-gray: #e2e8f0;
            --border-color: #2d3748;
        }

        .category-page {
            font-family: "Poppins", sans-serif;
            color: var(--text-light);
            background-color: var(--dark-blue);
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .category-header {
            background: linear-gradient(rgba(15, 31, 56, 0.9), rgba(15, 31, 56, 0.9)), url('https://images.unsplash.com/photo-1594736797933-d0ea3ff8db41?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            padding: 80px 0;
            text-align: center;
        }

        .category-title {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .category-description {
            font-size: 1.2rem;
            color: var(--text-gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .category-content {
            padding: 60px 0;
        }

        .filters-sidebar {
            background: var(--primary-blue);
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .filter-section {
            margin-bottom: 25px;
        }

        .filter-title {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: var(--gold);
            font-weight: 600;
        }

        .filter-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .filter-option {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-option input {
            margin: 0;
        }

        .filter-option label {
            color: var(--text-light);
            cursor: pointer;
        }

        .price-range {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .price-input {
            width: 100px;
            padding: 8px 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
        }

        .btn {
            padding: 8px 15px;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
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

        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .sort-options {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .sort-select {
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: var(--primary-blue);
            color: var(--text-light);
        }

        .view-options {
            display: flex;
            gap: 10px;
        }

        .view-btn {
            padding: 8px 12px;
            border: 1px solid var(--border-color);
            background: var(--primary-blue);
            color: var(--text-light);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .view-btn.active {
            background: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        .products-count {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        /* Product Grid Styles */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .product-card {
            background: var(--primary-blue);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--gold);
            color: var(--dark-blue);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .product-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
            overflow: hidden;
        }

        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 54, 93, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .quick-view-btn {
            background: var(--gold);
            color: var(--dark-blue);
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-view-btn:hover {
            background: var(--light-gold);
            transform: scale(1.05);
        }

        .product-info {
            padding: 20px;
        }

        .product-category {
            color: var(--text-gray);
            font-size: 0.9rem;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--text-light);
            font-weight: 600;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .current-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--gold);
        }

        .original-price {
            font-size: 1rem;
            color: var(--text-gray);
            text-decoration: line-through;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .add-to-cart {
            background: var(--accent-blue);
            color: var(--text-light);
        }

        .add-to-cart:hover {
            background: var(--light-blue);
        }

        .wishlist {
            background: transparent;
            color: var(--text-light);
            border: 1px solid var(--border-color);
        }

        .wishlist:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--gold);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 50px;
        }

        .page-btn {
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            background: var(--primary-blue);
            color: var(--text-light);
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .page-btn:hover, .page-btn.active {
            background: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        @media (max-width: 768px) {
            .category-title {
                font-size: 2.2rem;
            }
            
            .products-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .sort-options {
                width: 100%;
                justify-content: space-between;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="category-page">
    <!-- Category Header -->
    <section class="category-header">
        <div class="container">
            <h1 class="category-title"><?php echo $category_name; ?></h1>
            <p class="category-description">
                <?php 
                $descriptions = [
                    'mens' => 'Discover our premium collection of men\'s  fashion',
                    'womens' => 'Explore elegant women\'s clothing with authentic prints',
                    'kids' => 'Comfortable and stylish clothing for the little ones',
                    'Splendour' => 'Classy wear celebrating academia',
                    'accessories' => 'Complete your look with our accessories',
                    'new' => 'Latest arrivals and trending  fashion pieces',
                    'sale' => 'Special discounts on selected fashion items',
                    'all' => 'Browse our complete collection of classy fashion'
                ];
                echo $descriptions[$category_slug] ?? 'Browse our collection of sophisticated fashion';
                ?>
            </p>
        </div>
    </section>

    <!-- Category Content -->
    <section class="category-content">
        <div class="container">
            <div class="filters-sidebar">
                <div class="filter-section">
                    <h3 class="filter-title">Price Range</h3>
                    <div class="price-range">
                        <input type="number" class="price-input" placeholder="Min" value="0">
                        <span>-</span>
                        <input type="number" class="price-input" placeholder="Max" value="2000">
                        <button class="btn btn-primary">Apply</button>
                    </div>
                </div>

                <div class="filter-section">
                    <h3 class="filter-title">Size</h3>
                    <div class="filter-options">
                        <div class="filter-option">
                            <input type="checkbox" id="size-s">
                            <label for="size-s">Small (S)</label>
                        </div>
                        <div class="filter-option">
                            <input type="checkbox" id="size-m">
                            <label for="size-m">Medium (M)</label>
                        </div>
                        <div class="filter-option">
                            <input type="checkbox" id="size-l">
                            <label for="size-l">Large (L)</label>
                        </div>
                        <div class="filter-option">
                            <input type="checkbox" id="size-xl">
                            <label for="size-xl">Extra Large (XL)</label>
                        </div>
                    </div>
                </div>

                <div class="filter-section">
                    <h3 class="filter-title">Color</h3>
                    <div class="filter-options">
                        <div class="filter-option">
                            <input type="checkbox" id="color-black">
                            <label for="color-black">Black</label>
                        </div>
                        <div class="filter-option">
                            <input type="checkbox" id="color-blue">
                            <label for="color-blue">Blue</label>
                        </div>
                        <div class="filter-option">
                            <input type="checkbox" id="color-red">
                            <label for="color-red">Red</label>
                        </div>
                        <div class="filter-option">
                            <input type="checkbox" id="color-multicolor">
                            <label for="color-multicolor">Multicolor Print</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="products-header">
                <div class="products-count">Showing 1-12 of 48 products</div>
                <div class="sort-options">
                    <span>Sort by:</span>
                    <select class="sort-select">
                        <option>Newest First</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Most Popular</option>
                    </select>
                    <div class="view-options">
                        <button class="view-btn active"><i class="fas fa-th"></i></button>
                        <button class="view-btn"><i class="fas fa-list"></i></button>
                    </div>
                </div>
            </div>

<!-- Products Grid -->
<div class="products-grid">
    <?php for($i = 1; $i <= 12; $i++): 
        $product_id = $i;
        $product_name = "African Print Item " . $i;
        $product_price = 299.99 + ($i * 50);
        $product_compare_price = ($i % 3 == 0) ? 399.99 + ($i * 50) : null;
        $product_image = 'https://images.unsplash.com/photo-1594736797933-d0ea3ff8db41?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
        $product_badge = $i % 3 == 0 ? 'Sale' : ($i % 5 == 0 ? 'New' : '');
    ?>
    <div class="product-card">
        <?php if($product_badge): ?>
        <div class="product-badge"><?php echo $product_badge; ?></div>
        <?php endif; ?>
        
        <div class="product-image" style="background-image: url('<?php echo $product_image; ?>');">
            <div class="product-overlay">
                <a href="product.php?id=<?php echo $product_id; ?>" class="quick-view-btn">View Details</a>
            </div>
        </div>
        
        <div class="product-info">
            <div class="product-category"><?php echo $category_name; ?></div>
            <a href="product.php?id=<?php echo $product_id; ?>" class="product-title-link">
                <h3 class="product-title"><?php echo $product_name; ?></h3>
            </a>
            <div class="product-price">
                <span class="current-price">E<?php echo number_format($product_price, 2); ?></span>
                <?php if($product_compare_price): ?>
                <span class="original-price">E<?php echo number_format($product_compare_price, 2); ?></span>
                <?php endif; ?>
            </div>
            <div class="product-actions">
                <button class="action-btn add-to-cart" data-product-id="<?php echo $product_id; ?>">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
                <button class="action-btn wishlist" data-product-id="<?php echo $product_id; ?>">
                    <i class="far fa-heart"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endfor; ?>
</div>

            <!-- Pagination -->
            <div class="pagination">
                <a href="category.php?category=<?php echo $category_slug; ?>&page=1" class="page-btn <?php echo $page == 1 ? 'active' : ''; ?>">1</a>
                <a href="category.php?category=<?php echo $category_slug; ?>&page=2" class="page-btn <?php echo $page == 2 ? 'active' : ''; ?>">2</a>
                <a href="category.php?category=<?php echo $category_slug; ?>&page=3" class="page-btn <?php echo $page == 3 ? 'active' : ''; ?>">3</a>
                <a href="category.php?category=<?php echo $category_slug; ?>&page=4" class="page-btn <?php echo $page == 4 ? 'active' : ''; ?>">4</a>
            </div>
        </div>
    </section>

   <script>
    // Category page functionality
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

        // Add to cart functionality
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productCard = this.closest('.product-card');
                const productId = this.getAttribute('data-product-id');
                const productName = productCard.querySelector('.product-title').textContent;
                const productPrice = parseFloat(productCard.querySelector('.current-price').textContent.replace('E', ''));
                const productImage = productCard.querySelector('.product-image').style.backgroundImage
                    .replace('url("', '').replace('")', '');
                
                // Check if product already in cart
                const existingItem = cart.find(item => item.id === productId);
                
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        id: productId,
                        name: productName,
                        price: productPrice,
                        image: productImage,
                        quantity: 1,
                        size: 'M', // Default size
                        color: 'Default' // Default color
                    });
                }
                
                // Save to localStorage
                localStorage.setItem('afrostyle_cart', JSON.stringify(cart));
                
                // Update cart count
                updateCartCount();
                
                // Visual feedback
                this.innerHTML = '<i class="fas fa-check"></i> Added';
                this.style.background = '#4CAF50';
                
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-shopping-cart"></i> Add to Cart';
                    this.style.background = '';
                }, 2000);
                
                console.log('Cart updated:', cart);
            });
        });
        
        // Wishlist functionality
        const wishlistButtons = document.querySelectorAll('.wishlist');
        wishlistButtons.forEach(button => {
            button.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('far')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    this.style.color = '#e74c3c';
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    this.style.color = '';
                }
            });
        });

        // View options
        const viewButtons = document.querySelectorAll('.view-btn');
        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                viewButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Quick view
        const quickViewButtons = document.querySelectorAll('.quick-view-btn');
        quickViewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productCard = this.closest('.product-card');
                const productTitle = productCard.querySelector('.product-title').textContent;
                alert(`Quick view for: ${productTitle}`);
            });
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