<?php
// merchandise.php - Main Clothing Store Page
require_once 'includes/header.php';
require_once 'dbConfig.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EliteWear - Premium Clothing Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== CLOTHING STORE STYLES ===== */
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

        .clothing-store {
            font-family: "Poppins", sans-serif;
            color: var(--text-light);
            background-color: var(--dark-blue);
            min-height: 100vh;
        }

        /* ===== HEADER STYLES ===== */
        .store-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 15px 0;
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-light);
            letter-spacing: 1px;
        }

        .logo-text span {
            color: var(--gold);
        }

        .search-bar {
            flex: 1;
            max-width: 500px;
            margin: 0 30px;
            position: relative;
        }

        .search-bar input {
            width: 100%;
            padding: 12px 20px;
            border-radius: 30px;
            border: 2px solid var(--border-color);
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--accent-blue);
            background: rgba(255, 255, 255, 0.15);
        }

        .search-bar button {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--accent-blue);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-bar button:hover {
            background: var(--light-blue);
        }

        .header-icons {
            display: flex;
            gap: 20px;
        }

        .icon-button {
            position: relative;
            background: none;
            border: none;
            color: var(--text-light);
            font-size: 1.4rem;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .icon-button:hover {
            color: var(--gold);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--gold);
            color: var(--dark-blue);
            font-size: 0.8rem;
            font-weight: bold;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== NAVIGATION ===== */
        .store-nav {
            background: rgba(15, 31, 56, 0.95);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            justify-content: center;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            display: block;
            padding: 18px 25px;
            color: var(--text-light);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--gold);
        }

        .nav-link.active {
            color: var(--gold);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gold);
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: var(--primary-blue);
            min-width: 220px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border-radius: 0 0 8px 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 100;
        }

        .nav-item:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: block;
            padding: 12px 20px;
            color: var(--text-light);
            text-decoration: none;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: var(--accent-blue);
            color: var(--text-light);
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(rgba(15, 31, 56, 0.8), rgba(15, 31, 56, 0.8)), url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            text-align: center;
            position: relative;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
            color: var(--text-light);
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            color: var(--text-gray);
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .btn {
            padding: 14px 32px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: var(--gold);
            color: var(--dark-blue);
            border: 2px solid var(--gold);
        }

        .btn-primary:hover {
            background: transparent;
            color: var(--gold);
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-light);
            border: 2px solid var(--text-light);
        }

        .btn-secondary:hover {
            background: var(--text-light);
            color: var(--dark-blue);
        }

        /* ===== FEATURED PRODUCTS ===== */
        .featured-products {
            padding: 80px 0;
            background: var(--dark-blue);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 50px;
            color: var(--text-light);
            position: relative;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: var(--gold);
            margin: 15px auto;
            border-radius: 2px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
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

        /* ===== CATEGORIES SECTION ===== */
        .categories {
            padding: 80px 0;
            background: var(--primary-blue);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .category-card {
            background: var(--dark-blue);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            position: relative;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .category-image {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .category-content {
            padding: 20px;
            text-align: center;
        }

        .category-title {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--text-light);
        }

        .category-link {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }

        .category-link:hover {
            gap: 10px;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1024px) {
            .header-container {
                flex-wrap: wrap;
            }
            
            .search-bar {
                order: 3;
                max-width: 100%;
                margin: 15px 0 0;
            }
            
            .hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .nav-menu {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-link {
                padding: 12px 15px;
            }
            
            .hero {
                padding: 60px 0;
            }
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                text-align: center;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .logo-text {
                font-size: 1.5rem;
            }
            
            .header-icons {
                gap: 15px;
            }
            
            .icon-button {
                font-size: 1.2rem;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .categories-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="clothing-store">
    <!-- Store Header -->
    <header class="store-header">
        <div class="header-container">
            <div class="logo">
                <div class="logo-text">Elite<span>Wear</span></div>
            </div>
            
            <div class="search-bar">
                <input type="text" placeholder="Search for products...">
                <button><i class="fas fa-search"></i></button>
            </div>
            
            <div class="header-icons">
                <button class="icon-button">
                    <i class="fas fa-user"></i>
                </button>
                <button class="icon-button">
                    <i class="fas fa-heart"></i>
                </button>
                <button class="icon-button">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">3</span>
                </button>
            </div>
        </div>
        
        <nav class="store-nav">
            <div class="nav-container">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="merchandise.php" class="nav-link active">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="category.php?category=mens" class="nav-link">Men</a>
                        <div class="dropdown-menu">
                            <a href="category.php?category=mens-shirts" class="dropdown-item">Shirts</a>
                            <a href="category.php?category=mens-trousers" class="dropdown-item">Trousers</a>
                            <a href="category.php?category=mens-jackets" class="dropdown-item">Jackets</a>
                            <a href="category.php?category=mens-accessories" class="dropdown-item">Accessories</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="category.php?category=womens" class="nav-link">Women</a>
                        <div class="dropdown-menu">
                            <a href="category.php?category=womens-dresses" class="dropdown-item">Dresses</a>
                            <a href="category.php?category=womens-tops" class="dropdown-item">Tops</a>
                            <a href="category.php?category=womens-skirts" class="dropdown-item">Skirts</a>
                            <a href="category.php?category=womens-accessories" class="dropdown-item">Accessories</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="category.php?category=kids" class="nav-link">Kids</a>
                        <div class="dropdown-menu">
                            <a href="category.php?category=boys" class="dropdown-item">Boys</a>
                            <a href="category.php?category=girls" class="dropdown-item">Girls</a>
                            <a href="category.php?category=baby" class="dropdown-item">Baby</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a href="category.php?category=sale" class="nav-link">Sale</a>
                    </li>
                    <li class="nav-item">
                        <a href="category.php?category=new" class="nav-link">New Arrivals</a>
                    </li>
                    <li class="nav-item">
                        <a href="brands.php" class="nav-link">Brands</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>Elevate Your Style with Premium Fashion</h1>
                <p>Discover our exclusive collection of high-quality clothing that combines elegance, comfort, and sophistication for every occasion.</p>
                <div class="hero-buttons">
                    <a href="category.php?category=all" class="btn btn-primary">Shop Now</a>
                    <a href="category.php?category=new" class="btn btn-secondary">New Collection</a>
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="featured-products">
            <h2 class="section-title">Featured Products</h2>
            <div class="products-grid">
                <!-- Product 1 -->
                <div class="product-card">
                    <div class="product-badge">New</div>
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1594938298603-c8148c4dae35?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');">
                        <div class="product-overlay">
                            <button class="quick-view-btn">Quick View</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Men's Shirts</div>
                        <h3 class="product-title">Premium Cotton Dress Shirt</h3>
                        <div class="product-price">
                            <span class="current-price">E499.99</span>
                            <span class="original-price">E599.99</span>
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

                <!-- Product 2 -->
                <div class="product-card">
                    <div class="product-badge">Sale</div>
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1581044777550-4cfa60707c03?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');">
                        <div class="product-overlay">
                            <button class="quick-view-btn">Quick View</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Women's Dresses</div>
                        <h3 class="product-title">Elegant Evening Gown</h3>
                        <div class="product-price">
                            <span class="current-price">E799.99</span>
                            <span class="original-price">E999.99</span>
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

                <!-- Product 3 -->
                <div class="product-card">
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1542272604-787c3835535d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');">
                        <div class="product-overlay">
                            <button class="quick-view-btn">Quick View</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Men's Jeans</div>
                        <h3 class="product-title">Slim Fit Denim Jeans</h3>
                        <div class="product-price">
                            <span class="current-price">E349.99</span>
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

                <!-- Product 4 -->
                <div class="product-card">
                    <div class="product-badge">Bestseller</div>
                    <div class="product-image" style="background-image: url('https://images.unsplash.com/photo-1496747611176-843222e1e57c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');">
                        <div class="product-overlay">
                            <button class="quick-view-btn">Quick View</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Women's Tops</div>
                        <h3 class="product-title">Silk Blend Blouse</h3>
                        <div class="product-price">
                            <span class="current-price">E279.99</span>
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
            </div>
        </section>

        <!-- Categories Section -->
        <section class="categories">
            <h2 class="section-title">Shop By Category</h2>
            <div class="categories-grid">
                <!-- Category 1 -->
                <div class="category-card">
                    <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="category-content">
                        <h3 class="category-title">Men's Collection</h3>
                        <a href="category.php?category=mens" class="category-link">Shop Now <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Category 2 -->
                <div class="category-card">
                    <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="category-content">
                        <h3 class="category-title">Women's Collection</h3>
                        <a href="category.php?category=womens" class="category-link">Shop Now <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Category 3 -->
                <div class="category-card">
                    <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="category-content">
                        <h3 class="category-title">Kids' Collection</h3>
                        <a href="category.php?category=kids" class="category-link">Shop Now <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Category 4 -->
                <div class="category-card">
                    <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1556306535-0f09a537f0a3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80');"></div>
                    <div class="category-content">
                        <h3 class="category-title">Accessories</h3>
                        <a href="category.php?category=accessories" class="category-link">Shop Now <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Store functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add to cart buttons
            const addToCartButtons = document.querySelectorAll('.add-to-cart');
            const cartCount = document.querySelector('.cart-count');
            let count = 3;
            
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    count++;
                    cartCount.textContent = count;
                    
                    // Animation feedback
                    this.innerHTML = '<i class="fas fa-check"></i> Added';
                    this.style.background = '#4CAF50';
                    
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-shopping-cart"></i> Add to Cart';
                        this.style.background = '';
                    }, 2000);
                });
            });
            
            // Wishlist buttons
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

            // Search functionality
            const searchInput = document.querySelector('.search-bar input');
            const searchButton = document.querySelector('.search-bar button');
            
            searchButton.addEventListener('click', function() {
                const searchTerm = searchInput.value.trim();
                if (searchTerm) {
                    window.location.href = `search.php?q=${encodeURIComponent(searchTerm)}`;
                }
            });
            
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    const searchTerm = this.value.trim();
                    if (searchTerm) {
                        window.location.href = `search.php?q=${encodeURIComponent(searchTerm)}`;
                    }
                }
            });

            // Quick view buttons
            const quickViewButtons = document.querySelectorAll('.quick-view-btn');
            
            quickViewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productCard = this.closest('.product-card');
                    const productTitle = productCard.querySelector('.product-title').textContent;
                    alert(`Quick view for: ${productTitle}\n\nThis would open a modal with product details in a real implementation.`);
                });
            });
        });
    </script>
</body>
</html>

<?php
require_once 'includes/footer.php';
?>