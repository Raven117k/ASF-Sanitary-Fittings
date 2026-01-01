<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products - ASF Sanitary Fitting</title>
    <style>
        /* Add your existing CSS styles here */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .product-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .product-image {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #da3732;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .product-content {
            padding: 1.5rem;
        }
        
        .product-category {
            color: #da3732;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }
        
        .product-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        
        .product-title a {
            color: inherit;
            text-decoration: none;
        }
        
        .product-title a:hover {
            color: #da3732;
        }
        
        .product-description {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .product-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .stars {
            color: #fbbf24;
        }
        
        .rating-value {
            font-weight: 600;
            color: #374151;
        }
        
        .rating-count {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: #da3732;
            margin-bottom: 1rem;
        }
        
        .product-features {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .feature-tag {
            background: #f3f4f6;
            color: #374151;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .product-content-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }
        
        .btn-primary {
            background: #da3732;
            color: white;
            flex: 1;
        }
        
        .btn-primary:hover {
            background: #c53030;
        }
        
        .btn-outline {
            background: transparent;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        
        .btn-outline:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
        
        .btn-sm {
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>
<body class="products-page">
    

    <?php 
    include 'header.php';
    include 'conn.php';
    
    // Fetch only bathroom category products from database
    $sql = "SELECT * FROM products WHERE LOWER(category) = 'bathroom' ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $products = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    ?>

    <!-- Page Header -->
    <section class="page-header bg-deep text-white" style="color: white !important;">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title" style="color: white !important;">Bathroom Sets</h1>
                <nav class="breadcrumbs">
                    <a href="index.php">Home</a> &raquo; <span>Products</span>
                </nav>
            </div>
        </div>
    </section>
    <!-- Products Intro -->
    <section class="products-intro py-5">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title">Premium Bathroom Collection</h2>
                <p class="section-subtitle">Discover our carefully curated selection of high-quality bathroom fixtures</p>
            </div>
        </div>
    </section>
    <!-- Products Main Section -->
    <section class="products-main py-5">
        <div class="container">
            <!-- Products Grid -->
            <div class="products-grid products-view-grid" id="products-grid">
                <?php if (empty($products)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">📦</div>
                        <h3>No Products Found</h3>
                        <p>We're working on adding new products to our collection.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                        // Decode features JSON
                        $features = !empty($product['features']) ? json_decode($product['features'], true) : [];
                        
                        // Get first image or use placeholder
                        $main_image = '';
                        for ($i = 1; $i <= 4; $i++) {
                            $image_key = 'image_' . $i;
                            if (!empty($product[$image_key])) {
                                $main_image = $product[$image_key];
                                break;
                            }
                        }
                        
                        if (empty($main_image)) {
                            $main_image = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjhmOWZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPlByb2R1Y3QgSW1hZ2U8L3RleHQ+PC9zdmc+';
                        } else {
                            $main_image = '../assets/product-img/' . $main_image;
                        }
                        
                        // Determine badge
                        $badge = '';
                        if ($product['is_featured'] == 1) {
                            $badge = 'Featured';
                        } elseif ($product['stock_quantity'] > 0 && $product['stock_quantity'] < 10) {
                            $badge = 'Low Stock';
                        } elseif ($product['created_at'] > date('Y-m-d H:i:s', strtotime('-7 days'))) {
                            $badge = 'New';
                        }
                        
                        // Format rating display
                        $rating = $product['rating'] ?? 0;
                        $fullStars = floor($rating);
                        $halfStar = ($rating - $fullStars) >= 0.5;
                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                        
                        $stars = str_repeat('★', $fullStars);
                        $stars .= $halfStar ? '½' : '';
                        $stars .= str_repeat('☆', $emptyStars);
                        ?>
                        
                        <div class="product-card" 
                             data-category="<?= htmlspecialchars(strtolower($product['category'])) ?>" 
                             data-price="<?= $product['price'] ?>" 
                             data-rating="<?= $rating ?>" 
                             data-featured="<?= $product['is_featured'] ?>">
                            <div class="product-image">
                                <img src="<?= $main_image ?>" alt="<?= htmlspecialchars($product['title']) ?>" 
                                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjhmOWZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPlByb2R1Y3QgSW1hZ2U8L3RleHQ+PC9zdmc+'">
                                <?php if ($badge): ?>
                                    <span class="product-badge"><?= $badge ?></span>
                                <?php endif; ?>
                                <div class="product-image-actions">
                                    <button class="action-btn wishlist-btn" title="Add to Wishlist">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="action-btn quick-view-btn" title="Quick View">
                                        <i class="far fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-content">
                                <div class="product-category"><?= htmlspecialchars($product['category']) ?></div>
                                <h3 class="product-title">
                                    <a href="product-detail.php?id=<?= $product['id'] ?>">
                                        <?= htmlspecialchars($product['title']) ?>
                                    </a>
                                </h3>
                                <p class="product-description">
                                    <?= !empty($product['description']) 
                                        ? htmlspecialchars(substr($product['description'], 0, 100) . (strlen($product['description']) > 100 ? '...' : ''))
                                        : 'No description available.' ?>
                                </p>
                                <div class="product-rating">
                                    <div class="stars"><?= $stars ?></div>
                                    <span class="rating-value"><?= number_format($rating, 1) ?></span>
                                    <span class="rating-count">(Reviews)</span>
                                </div>
                                <!-- <div class="product-price">
                                    $<?= number_format($product['price'], 2) ?>
                                </div> -->
                                <?php if (!empty($features)): ?>
                                    <div class="product-features">
                                        <?php foreach (array_slice($features, 0, 3) as $feature): ?>
                                            <span class="feature-tag"><?= htmlspecialchars(trim($feature)) ?></span>
                                        <?php endforeach; ?>
                                        <?php if (count($features) > 3): ?>
                                            <span class="feature-tag">+<?= count($features) - 3 ?> more</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="product-content-actions">
                                    <button class="btn btn-primary btn-sm whatsapp-btn" 
                                            data-product="<?= htmlspecialchars($product['title']) ?>"
                                            data-price="<?= $product['price'] ?>">
                                        <i class="fab fa-whatsapp"></i> Inquire
                                    </button>
                                    <a href="product-detail.php?id=<?= $product['id'] ?>" class="btn btn-outline btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features Banner -->
    <section class="features-banner bg-light-blue py-5">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="feature-title">Free Shipping</h3>
                    <p>Free standard delivery on all orders over $299</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Warranty Protected</h3>
                    <p>Comprehensive warranty on all products</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h3 class="feature-title">Easy Returns</h3>
                    <p>30-day return policy for your peace of mind</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">Expert Support</h3>
                    <p>Get help from our sanitation specialists</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php' ?>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // WhatsApp button functionality
            const whatsappButtons = document.querySelectorAll('.whatsapp-btn');
            whatsappButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productName = this.getAttribute('data-product');
                    const productPrice = this.getAttribute('data-price');
                    const message = `Hello! I'm interested in the following product:\n\nProduct: ${productName}\nPrice: $${productPrice}\n\nCould you please provide more information?`;
                    const encodedMessage = encodeURIComponent(message);
                    const whatsappUrl = `https://wa.me/?text=${encodedMessage}`;
                    
                    window.open(whatsappUrl, '_blank');
                });
            });

            // Wishlist functionality
            const wishlistButtons = document.querySelectorAll('.wishlist-btn');
            wishlistButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (icon.classList.contains('far')) {
                        icon.classList.replace('far', 'fas');
                        icon.style.color = '#dc3545';
                        showToast('Product added to wishlist!');
                    } else {
                        icon.classList.replace('fas', 'far');
                        icon.style.color = '';
                        showToast('Product removed from wishlist!');
                    }
                });
            });

            // Quick view functionality
            const quickViewButtons = document.querySelectorAll('.quick-view-btn');
            quickViewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productCard = this.closest('.product-card');
                    const productTitle = productCard.querySelector('.product-title').textContent;
                    alert('Quick view for: ' + productTitle + '\nThis would open a modal with product details.');
                });
            });

            function showToast(message) {
                // Create toast notification
                const toast = document.createElement('div');
                toast.className = 'product-toast';
                toast.innerHTML = `
                    <div class="toast-content">
                        <i class="fas fa-check-circle"></i>
                        <span>${message}</span>
                    </div>
                `;
                
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.classList.add('show');
                }, 100);
                
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => {
                        document.body.removeChild(toast);
                    }, 300);
                }, 3000);
            }

            // Simple filtering by category (you can expand this)
            const filterProducts = (category) => {
                const products = document.querySelectorAll('.product-card');
                products.forEach(product => {
                    if (category === 'all' || product.dataset.category === category) {
                        product.style.display = 'block';
                    } else {
                        product.style.display = 'none';
                    }
                });
            };

            // Add category filter buttons if needed
            // Example: Add this HTML somewhere in your page
            /*
            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">All Products</button>
                <button class="filter-tab" data-filter="bathroom">Bathroom</button>
                <button class="filter-tab" data-filter="kitchen">Kitchen</button>
            </div>
            */
        });
    </script>
</body>
</html>