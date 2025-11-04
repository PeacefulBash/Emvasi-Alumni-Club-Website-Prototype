document.addEventListener('DOMContentLoaded', function() {
    // Initialize the page
    loadProducts();
    loadCategories();
    updateCartBadge();
    
    // Event listeners
    document.getElementById('searchButton').addEventListener('click', filterProducts);
    document.getElementById('searchInput').addEventListener('keyup', function(event) {
        if (event.key === 'Enter') {
            filterProducts();
        }
    });
    
    // Cart modal event
    const cartModal = document.getElementById('cartModal');
    if (cartModal) {
        cartModal.addEventListener('show.bs.modal', function() {
            loadCartModal();
        });
    }
});

// Load products from server
function loadProducts(category = 'all', searchTerm = '') {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', `get_products.php?category=${category}&search=${encodeURIComponent(searchTerm)}`, true);
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                displayProducts(response.products);
            } else {
                console.error('Error loading products:', response.message);
            }
        } else {
            console.error('Request failed. Status:', xhr.status);
        }
    };
    
    xhr.send();
}

// Display products in grid
function displayProducts(products) {
    const productsGrid = document.getElementById('productsGrid');
    
    if (!products || products.length === 0) {
        productsGrid.innerHTML = '<div class="col-12 text-center"><p>No products found.</p></div>';
        return;
    }
    
    let html = '';
    
    products.forEach(product => {
        html += `
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    <img src="${product.image_url || 'assets/images/placeholder.jpg'}" 
                         class="card-img-top product-image" 
                         alt="${product.name}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">${product.name}</h5>
                        <span class="category-badge badge mb-2">${product.category}</span>
                        <p class="card-text flex-grow-1">${product.description || ''}</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price">R${parseFloat(product.price).toFixed(2)}</span>
                            <button class="btn btn-primary btn-sm add-to-cart" 
                                    data-product-id="${product.id}">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    productsGrid.innerHTML = html;
    
    // Add event listeners to "Add to Cart" buttons
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            addToCart(productId, 1);
        });
    });
}

// Load product categories
function loadCategories() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_categories.php', true);
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                displayCategories(response.categories);
            } else {
                console.error('Error loading categories:', response.message);
            }
        } else {
            console.error('Request failed. Status:', xhr.status);
        }
    };
    
    xhr.send();
}

// Display categories as filter buttons
function displayCategories(categories) {
    const categoryFilters = document.getElementById('categoryFilters');
    
    categories.forEach(category => {
        const button = document.createElement('button');
        button.className = 'btn btn-outline-primary filter-btn';
        button.setAttribute('data-category', category);
        button.textContent = category;
        
        button.addEventListener('click', function() {
            // Update active state
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            
            // Filter products
            const searchTerm = document.getElementById('searchInput').value;
            loadProducts(category, searchTerm);
        });
        
        categoryFilters.appendChild(button);
    });
}

// Filter products based on search and category
function filterProducts() {
    const searchTerm = document.getElementById('searchInput').value;
    const activeCategory = document.querySelector('.filter-btn.active').getAttribute('data-category');
    loadProducts(activeCategory, searchTerm);
}

// Add product to cart
function addToCart(productId, quantity) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'add_to_cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                updateCartBadge(response.total_items);
                showToast('Product added to cart!', 'success');
            } else {
                showToast(response.message, 'error');
            }
        } else {
            showToast('Error adding product to cart', 'error');
        }
    };
    
    xhr.send(`product_id=${productId}&quantity=${quantity}`);
}

// Load cart modal content
function loadCartModal() {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_cart_items.php', true);
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                displayCartModal(response);
            } else {
                document.getElementById('cartModalBody').innerHTML = 
                    '<p>Error loading cart: ' + response.message + '</p>';
            }
        } else {
            document.getElementById('cartModalBody').innerHTML = 
                '<p>Error loading cart. Please try again.</p>';
        }
    };
    
    xhr.send();
}

// Display cart items in modal
function displayCartModal(cartData) {
    const cartModalBody = document.getElementById('cartModalBody');
    
    if (!cartData.items || cartData.items.length === 0) {
        cartModalBody.innerHTML = '<p>Your cart is empty.</p>';
        return;
    }
    
    let html = `
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    cartData.items.forEach(item => {
        html += `
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        <img src="${item.image_url || 'assets/images/placeholder.jpg'}" 
                             alt="${item.name}" 
                             style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                        ${item.name}
                    </div>
                </td>
                <td>R${parseFloat(item.price).toFixed(2)}</td>
                <td>
                    <div class="input-group input-group-sm" style="width: 120px;">
                        <button class="btn btn-outline-secondary update-quantity" 
                                type="button" 
                                data-product-id="${item.id}" 
                                data-action="decrease">-</button>
                        <input type="number" class="form-control text-center quantity-input" 
                               value="${item.quantity}" min="1" 
                               data-product-id="${item.id}">
                        <button class="btn btn-outline-secondary update-quantity" 
                                type="button" 
                                data-product-id="${item.id}" 
                                data-action="increase">+</button>
                    </div>
                </td>
                <td>R${parseFloat(item.item_total).toFixed(2)}</td>
                <td>
                    <button class="btn btn-danger btn-sm remove-from-cart" 
                            data-product-id="${item.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                        <td colspan="2"><strong>R${parseFloat(cartData.total).toFixed(2)}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
    
    cartModalBody.innerHTML = html;
    
    // Add event listeners for cart actions
    document.querySelectorAll('.update-quantity').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const action = this.getAttribute('data-action');
            const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
            let quantity = parseInt(input.value);
            
            if (action === 'increase') {
                quantity++;
            } else if (action === 'decrease' && quantity > 1) {
                quantity--;
            }
            
            input.value = quantity;
            updateCartQuantity(productId, quantity);
        });
    });
    
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.getAttribute('data-product-id');
            const quantity = parseInt(this.value);
            
            if (quantity < 1) {
                this.value = 1;
                updateCartQuantity(productId, 1);
            } else {
                updateCartQuantity(productId, quantity);
            }
        });
    });
    
    document.querySelectorAll('.remove-from-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            updateCartQuantity(productId, 0);
        });
    });
}

// Update cart quantity
function updateCartQuantity(productId, quantity) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'update_cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                updateCartBadge(response.total_items);
                loadCartModal(); // Refresh cart modal
                
                if (quantity === 0) {
                    showToast('Product removed from cart', 'success');
                } else {
                    showToast('Cart updated', 'success');
                }
            } else {
                showToast(response.message, 'error');
                loadCartModal(); // Refresh to show correct values
            }
        } else {
            showToast('Error updating cart', 'error');
        }
    };
    
    xhr.send(`product_id=${productId}&quantity=${quantity}`);
}

// Update cart badge with item count
function updateCartBadge(count) {
    let badge = document.querySelector('.cart-badge');
    
    if (!badge) {
        // Create badge if it doesn't exist
        const cartButton = document.querySelector('.btn-cart');
        if (cartButton) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            cartButton.appendChild(badge);
        }
    }
    
    if (badge) {
        if (count > 0) {
            badge.textContent = count;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }
    
    // Save to localStorage for persistence
    localStorage.setItem('cartItemCount', count);
}

// Show toast notification
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toastContainer';
        toastContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
        `;
        document.body.appendChild(toastContainer);
    }
    
    // Create toast
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Initialize and show toast
    const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
    bsToast.show();
    
    // Remove toast from DOM after it's hidden
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });
}

// Initialize cart badge from localStorage on page load
function initCartFromStorage() {
    const savedCount = localStorage.getItem('cartItemCount');
    if (savedCount) {
        updateCartBadge(parseInt(savedCount));
    }
}

// Call initialization
initCartFromStorage();