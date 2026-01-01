<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASF Sanitary Fitting</title>
    <meta name="description" content="Discover premium sanitaryware, bathroom fixtures, and kitchen sinks at SanitaryWare. Free delivery, 2-year warranty, expert support.">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    </noscript>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="icon" href="assets/icons/favicon.ico" type="image/x-icon">
    <style>
        /* Product Features Spacing Fix */
        .product-features {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            /* This adds space between feature tags */
            margin-bottom: 1rem;
        }

        .feature-tag {
            background: var(--brand-light);
            color: var(--brand-primary);
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid rgba(45, 127, 249, 0.2);
            white-space: nowrap;
            display: inline-block;
        }
    </style>
</head>

<body>
    <?php include 'header.php'; ?>

    <!-- Banner Hero -->
    <div class="banner-hero">
        <img src="/assets/images/home-banner.png" alt="Premium Sanitary Fittings - VISION" class="d-block w-100">
    </div>
    <!-- Featured Products Section -->
    <section class="products-section py-5">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Handpicked selection of our most popular sanitaryware</p>
            </div>

            <!-- Products Grid -->
            <div class="products-grid products-view-grid" id="featured-products">
                <?php
                // Database connection
                require_once 'conn.php';

                // Fetch 8 random products
                $query = "SELECT * FROM products ORDER BY RAND() LIMIT 8";
                $result = $conn->query($query);

                if ($result && $result->num_rows > 0) {
                    while ($product = $result->fetch_assoc()) {
                        // Determine badge type
                        $badge = '';
                        if ($product['is_featured'] == 1) {
                            $badge = '<span class="product-badge">Featured</span>';
                        }

                        // Format rating stars
                        $rating = $product['rating'];
                        $fullStars = floor($rating);
                        $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
                        $emptyStars = 5 - $fullStars - $halfStar;

                        $stars = str_repeat('★', $fullStars) .
                            ($halfStar ? '½' : '') .
                            str_repeat('☆', $emptyStars);

                        // Handle image - use image_1 from database and prepend the correct path
                        $imageFileName = !empty($product['image_1']) ? $product['image_1'] : '';
                        if (!empty($imageFileName)) {
                            // Prepend the correct image path
                            $mainImage = '/assets/product-img/' . $imageFileName;
                        } else {
                            // Fallback image if no image in database
                            $mainImage = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjhmOWZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPlByb2R1Y3QgSW1hZ2U8L3RleHQ+PC9zdmc+';
                        }

                        // Parse features if stored as JSON/serialized
                        $features = [];
                        if (!empty($product['features'])) {
                            // Try to decode as JSON first
                            $decodedFeatures = json_decode($product['features'], true);
                            if (json_last_error() === JSON_ERROR_NONE) {
                                $features = $decodedFeatures;
                            } else {
                                // If not JSON, try to split by comma
                                $features = array_map('trim', explode(',', $product['features']));
                            }
                        }

                        // Generate feature tags
                        $featureTags = '';
                        if (!empty($features)) {
                            foreach (array_slice($features, 0, 2) as $feature) {
                                $featureTags .= '<span class="feature-tag">' . htmlspecialchars($feature) . '</span>';
                            }
                        }
                ?>
                        <!-- Product Card -->
                        <div class="product-card"
                            data-category="<?php echo htmlspecialchars($product['category']); ?>"
                            data-brand="<?php echo htmlspecialchars($product['material'] ?? ''); ?>"
                            data-price="<?php echo htmlspecialchars($product['price']); ?>"
                            data-rating="<?php echo htmlspecialchars($product['rating']); ?>"
                            data-featured="<?php echo $product['is_featured'] ? 'true' : 'false'; ?>">

                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($mainImage); ?>"
                                    alt="<?php echo htmlspecialchars($product['title']); ?>"
                                    onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjhmOWZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPlByb2R1Y3QgSW1hZ2U8L3RleHQ+PC9zdmc+'">
                                <?php echo $badge; ?>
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
                                <div class="product-category"><?php echo htmlspecialchars(ucfirst($product['category'])); ?></div>
                                <h3 class="product-title">
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                        <?php echo htmlspecialchars($product['title']); ?>
                                    </a>
                                </h3>
                                <p class="product-description">
                                    <?php
                                    $description = !empty($product['description']) ? $product['description'] : 'Premium quality product with excellent features.';
                                    echo htmlspecialchars(substr($description, 0, 100) . (strlen($description) > 100 ? '...' : ''));
                                    ?>
                                </p>

                                <div class="product-rating">
                                    <div class="stars"><?php echo $stars; ?></div>
                                    <span class="rating-value"><?php echo htmlspecialchars($product['rating']); ?></span>
                                </div>

                                <?php if (!empty($featureTags)): ?>
                                    <div class="product-features">
                                        <?php echo $featureTags; ?>
                                    </div>
                                <?php endif; ?>

                                <br>
                                <div class="product-content-actions">
                                    <button class="btn btn-primary btn-sm view-product-btn"
                                        data-product-id="<?php echo $product['id']; ?>">
                                        <i class="fas fa-eye"></i> View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    // No products found or query error
                    echo '<div class="col-12 text-center py-5">';
                    echo '<h3>No products found</h3>';
                    echo '<p>Please check back later for new arrivals.</p>';
                    if ($conn->error) {
                        echo '<p class="small text-muted">Database Error: ' . htmlspecialchars($conn->error) . '</p>';
                    }
                    echo '</div>';
                }

                // Close connection
                $conn->close();
                ?>
            </div>

            <!-- View All Products Button -->
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-store"></i> View All Products
                </a>
            </div>
        </div>
    </section>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-carousel">
            <div class="carousel-slide" style="background-image: url('assets/images/hero-1.jpg')"></div>
            <div class="carousel-slide" style="background-image: url('assets/images/hero-2.jpg')"></div>
            <div class="carousel-slide" style="background-image: url('assets/images/hero-3.jpg')"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Elevate Your Space with Premium Sanitaryware</h1>
                <p class="hero-subtitle">Discover exquisite bathroom and kitchen fixtures crafted for durability, style, and exceptional performance.</p>
                <div class="hero-actions">
                    <a href="bathroom-set.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-bath"></i> Shop Bathroom
                    </a>
                    <a href="kitchen-set.php" class="btn btn-secondary btn-lg">
                        <i class="fas fa-utensils"></i> Shop Kitchen
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="feature-title">Free Delivery</h3>
                    <p>Free standard delivery on all orders over $299. Fast and reliable shipping nationwide.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">5-Year Warranty</h3>
                    <p>Comprehensive 5-year warranty on all products. Your satisfaction guaranteed.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">Expert Support</h3>
                    <p>Get expert advice from our sanitation specialists. We're here to help you choose.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3 class="feature-title">High Quality Products</h3>
                    <p>Comprehensive Quality Check on all products. Your satisfaction guaranteed.</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Home page product functionality
        document.addEventListener('DOMContentLoaded', function() {
            // View product button functionality
            const viewProductButtons = document.querySelectorAll('.view-product-btn');
            viewProductButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    window.location.href = 'product-detail.php?id=' + productId;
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

            // Hero carousel functionality
            const carouselSlides = document.querySelectorAll('.carousel-slide');
            let currentSlide = 0;

            function showSlide(index) {
                carouselSlides.forEach(slide => slide.classList.remove('active'));
                carouselSlides[index].classList.add('active');
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % carouselSlides.length;
                showSlide(currentSlide);
            }

            // Auto-rotate carousel every 5 seconds
            if (carouselSlides.length > 0) {
                showSlide(0);
                setInterval(nextSlide, 5000);
            }
        });
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>