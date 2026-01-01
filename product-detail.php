<?php
// Start session and include database connection
session_start();
include 'conn.php';
include 'header.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header("Location: products.php");
    exit();
}

// Fetch product data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: products.php");
    exit();
}

// Decode JSON fields
$specifications = !empty($product['specifications']) ? json_decode($product['specifications'], true) : [];
$features = !empty($product['features']) ? json_decode($product['features'], true) : [];

// Prepare image array
$images = [];
for ($i = 1; $i <= 4; $i++) {
    $image_key = 'image_' . $i;
    if (!empty($product[$image_key])) {
        $images[] = $product[$image_key];
    }
}

// If no images, use placeholder
if (empty($images)) {
    $images[] = 'placeholder.jpg';
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['title']) ?> - ASF Sanitary Fitting</title>
    <meta name="description" content="<?= htmlspecialchars(substr($product['description'], 0, 150)) ?>...">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    </noscript>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="asseets/css/style.css">
    <style>
        /* CSS Variables - Brand Colors - Blue Theme */
        :root {
            --brand-deep: #1C2331;
            --brand-primary: #2D7FF9;
            --brand-secondary: #4A9EFF;
            --brand-light: #E6F2FF;
            --brand-white: #FFFFFF;
            --brand-dark: #0E1014;
            --gray-light: #f8f9fa;
            --gray-medium: #6c757d;
            --border-radius: 8px;
            --shadow: 0 2px 10px rgba(14, 16, 20, 0.1);
            --shadow-lg: 0 4px 20px rgba(14, 16, 20, 0.15);
            --transition: all 0.3s ease;
        }

        /* Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            line-height: 1.6;
            color: var(--brand-dark);
            background-color: var(--brand-white);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Page Header */
        .page-header {
            padding: 2rem 0;
            background: linear-gradient(135deg, var(--brand-deep) 0%, #2c3e50 100%);
            position: relative;
            overflow: hidden;
        }

        .page-header-content {
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--brand-white) !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .breadcrumbs {
            color: var(--brand-light);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .breadcrumbs a {
            color: var(--brand-light);
            text-decoration: none;
            transition: var(--transition);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }

        .breadcrumbs a:hover {
            color: var(--brand-white);
            background: rgba(255, 255, 255, 0.1);
        }

        /* Product Detail Section */
        .product-detail {
            padding: 3rem 0;
            background: var(--gray-light);
        }

        .product-detail-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 992px) {
            .product-detail-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* Product Gallery */
        .product-gallery {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .product-main-image {
            width: 100%;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            background: var(--brand-white);
            display: flex;
            align-items: center;
            justify-content: center;
            aspect-ratio: 1/1;
        }

        .product-main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-thumbnails {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.75rem;
        }

        .thumbnail {
            border-radius: var(--border-radius);
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid transparent;
            aspect-ratio: 1/1;
        }

        .thumbnail:hover,
        .thumbnail.active {
            border-color: var(--brand-primary);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Info */
        .product-info {
            background: var(--brand-white);
            border-radius: var(--border-radius);
            padding: 2.5rem !important;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            height: fit-content;
            position: sticky;
            top: 2rem;
        }

        .product-title {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--brand-deep);
            line-height: 1.3;
        }

        .product-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--brand-primary);
            margin-bottom: 1rem;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .stars {
            color: #ffc107;
            font-size: 1rem;
        }

        .rating-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--brand-deep);
        }

        .rating-count {
            font-size: 0.875rem;
            color: var(--gray-medium);
        }

        .product-description {
            color: var(--gray-medium);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .product-features {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .feature-tag {
            background: var(--brand-light);
            color: var(--brand-primary);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
            border: 1px solid rgba(45, 127, 249, 0.2);
        }

        /* Action Buttons */
        .product-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: var(--brand-primary);
            color: var(--brand-white);
            flex: 1;
        }

        .btn-primary:hover {
            background-color: #1a6fd8;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1rem;
        }

        /* Product Meta */
        .product-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #f0f0f0;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-medium);
            font-size: 0.875rem;
        }

        .meta-item i {
            color: var(--brand-primary);
        }

        /* Product Tabs */
        .product-tabs {
            margin-top: 3rem;
        }

        .tabs-header {
            display: flex;
            border-bottom: 1px solid #e9ecef;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 1rem 1.5rem;
            background: none;
            border: none;
            font-weight: 600;
            color: var(--gray-medium);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .tab-btn:hover {
            color: var(--brand-primary);
        }

        .tab-btn.active {
            color: var(--brand-primary);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--brand-primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .tab-content h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--brand-deep);
        }

        .tab-content p {
            color: var(--gray-medium);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .specs-table {
            width: 100%;
            border-collapse: collapse;
        }

        .specs-table tr {
            border-bottom: 1px solid #f0f0f0;
        }

        .specs-table td {
            padding: 1rem 0;
        }

        .specs-table td:first-child {
            font-weight: 600;
            color: var(--brand-deep);
            width: 30%;
        }

        .specs-table td:last-child {
            color: var(--gray-medium);
        }

        /* Features Banner */
        .features-banner {
            background: var(--brand-light);
            border-top: 1px solid rgba(45, 127, 249, 0.1);
            border-bottom: 1px solid rgba(45, 127, 249, 0.1);
            padding: 3rem 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            text-align: center;
            padding: 2rem 1rem;
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--brand-primary);
            margin-bottom: 1.5rem;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
            color: var(--brand-secondary);
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--brand-deep);
        }

        .feature-card p {
            color: var(--gray-medium);
            line-height: 1.6;
            margin: 0;
        }

        /* Stock Status */
        .stock-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.875rem;
        }

        .in-stock {
            background: #d1fae5;
            color: #065f46;
        }

        .out-of-stock {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .product-title {
                font-size: 1.5rem;
            }

            .product-actions {
                flex-direction: column;
            }

            .tabs-header {
                flex-direction: column;
            }

            .tab-btn {
                text-align: left;
                border-bottom: 1px solid #e9ecef;
            }

            .tab-btn.active::after {
                display: none;
            }

            .product-thumbnails {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 480px) {
            .product-info {
                padding: 1.5rem;
            }

            .product-thumbnails {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body class="product-detail-page">
    <!-- Page Header -->
    <section class="page-header bg-deep text-white">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title">Product Details</h1>
                <nav class="breadcrumbs">
                    <a href="index.php">Home</a> &raquo;
                    <a href="products.php">Products</a> &raquo;
                    <a href="products.php?category=<?= urlencode($product['category']) ?>"><?= htmlspecialchars($product['category']) ?></a> &raquo;
                    <span><?= htmlspecialchars($product['title']) ?></span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Product Detail Section -->
    <section class="product-detail">
        <div class="container">
            <div class="product-detail-container">
                <!-- Product Gallery -->
                <div class="product-gallery">
                    <div class="product-main-image">
                        <img src="../assets/product-img/<?= htmlspecialchars($images[0]) ?>"
                            alt="<?= htmlspecialchars($product['title']) ?>"
                            id="main-product-image">
                    </div>
                    <?php if (count($images) > 1): ?>
                        <div class="product-thumbnails">
                            <?php foreach ($images as $index => $image): ?>
                                <div class="thumbnail <?= $index === 0 ? 'active' : '' ?>"
                                    data-image="../assets/product-img/<?= htmlspecialchars($image) ?>">
                                    <img src="../assets/product-img/<?= htmlspecialchars($image) ?>"
                                        alt="<?= htmlspecialchars($product['title']) ?> - View <?= $index + 1 ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Product Info -->
                <div class="product-info">
                    <h1 class="product-title"><?= htmlspecialchars($product['title']) ?></h1>

                    

                    <div class="product-rating">
                        <div class="stars">
                            <?php
                            $rating = $product['rating'] ?? 0;
                            $fullStars = floor($rating);
                            $halfStar = ($rating - $fullStars) >= 0.5;
                            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

                            echo str_repeat('★', $fullStars);
                            echo $halfStar ? '½' : '';
                            echo str_repeat('☆', $emptyStars);
                            ?>
                        </div>
                        <span class="rating-value"><?= number_format($rating, 1) ?></span>
                        <span class="rating-count">(Customer Reviews)</span>
                    </div>

                    <?php if (!empty($product['description'])): ?>
                        <p class="product-description">
                            <?= htmlspecialchars($product['description']) ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($features)): ?>
                        <div class="product-features">
                            <?php foreach ($features as $feature): ?>
                                <span class="feature-tag"><?= htmlspecialchars(trim($feature)) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Stock Status -->
                    <div class="stock-status <?= $product['stock_quantity'] > 0 ? 'in-stock' : 'out-of-stock' ?>">
                        <i class="fas <?= $product['stock_quantity'] > 0 ? 'fa-check' : 'fa-times' ?>"></i>
                        <?= $product['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock' ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="product-actions">
                        <button class="btn btn-primary btn-lg" id="whatsapp-btn"
                            data-product="<?= htmlspecialchars($product['title']) ?>"
                            data-price="<?= $product['price'] ?? 0 ?>">
                            <i class="fab fa-whatsapp"></i> Contact via WhatsApp
                        </button>
                    </div>

                    <!-- Product Meta -->
                    <div class="product-meta">
                        <div class="meta-item">
                            <i class="fas fa-box"></i>
                            <span>SKU: <?= $product['model_no'] ?? 'N/A' ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-truck"></i>
                            <span><?= htmlspecialchars($product['shipping_info'] ?? 'Free Shipping') ?></span>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-shield-alt"></i>
                            <span><?= htmlspecialchars($product['warranty_period'] ?? 'Warranty Available') ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Tabs -->
            <div class="product-tabs">
                <div class="tabs-header">
                    <button class="tab-btn active" data-tab="description">Description</button>
                    <button class="tab-btn" data-tab="specifications">Specifications</button>
                    <button class="tab-btn" data-tab="features">Features</button>
                </div>

                <div class="tab-content active" id="description-tab">
                    <h3>Product Description</h3>
                    <?php if (!empty($product['description'])): ?>
                        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    <?php else: ?>
                        <p>No description available for this product.</p>
                    <?php endif; ?>
                </div>

                <!-- <div class="tab-content" id="specifications-tab">
                    <h3>Technical Specifications</h3>
                    <?php if (!empty($specifications)): ?>
                        <table class="specs-table">
                            <?php foreach ($specifications as $key => $value): ?>
                                <?php if (!empty($value)): ?>
                                <tr>
                                    <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $key))) ?></td>
                                    <td><?= htmlspecialchars($value) ?></td>
                                </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <?php if (!empty($product['model_no'])): ?>
                            <tr>
                                <td>Model Number</td>
                                <td><?= htmlspecialchars($product['model_no']) ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php if (!empty($product['category'])): ?>
                            <tr>
                                <td>Category</td>
                                <td><?= htmlspecialchars($product['category']) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    <?php else: ?>
                        <p>No specifications available for this product.</p>
                    <?php endif; ?>
                </div> -->

                <div class="tab-content" id="specifications-tab">
                    <h3>Technical Specifications</h3>
                    <?php
                    $hasSpecifications = !empty($product['material']) || !empty($product['cartridge_type']) ||
                        !empty($product['available_colors']) || !empty($product['model_no']) ||
                        !empty($product['category']) || !empty($product['warranty_period']);
                    ?>

                    <?php if ($hasSpecifications): ?>
                        <table class="specs-table">
                            <?php if (!empty($product['material'])): ?>
                                <tr>
                                    <td>Material</td>
                                    <td><?= htmlspecialchars($product['material']) ?></td>
                                </tr>
                            <?php endif; ?>

                            <?php if (!empty($product['cartridge_type'])): ?>
                                <tr>
                                    <td>Cartridge Type</td>
                                    <td><?= htmlspecialchars($product['cartridge_type']) ?></td>
                                </tr>
                            <?php endif; ?>

                            <?php if (!empty($product['available_colors'])): ?>
                                <tr>
                                    <td>Available Colors</td>
                                    <td><?= htmlspecialchars($product['available_colors']) ?></td>
                                </tr>
                            <?php endif; ?>

                            <?php if (!empty($product['model_no'])): ?>
                                <tr>
                                    <td>Model Number</td>
                                    <td><?= htmlspecialchars($product['model_no']) ?></td>
                                </tr>
                            <?php endif; ?>

                            <?php if (!empty($product['category'])): ?>
                                <tr>
                                    <td>Category</td>
                                    <td><?= htmlspecialchars($product['category']) ?></td>
                                </tr>
                            <?php endif; ?>

                            <?php if (!empty($product['warranty_period'])): ?>
                                <tr>
                                    <td>Warranty</td>
                                    <td><?= htmlspecialchars($product['warranty_period']) ?></td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    <?php else: ?>
                        <p>No specifications available for this product.</p>
                    <?php endif; ?>
                </div>

                <div class="tab-content" id="features-tab">
                    <h3>Product Features</h3>
                    <?php if (!empty($features)): ?>
                        <ul>
                            <?php foreach ($features as $feature): ?>
                                <li><?= htmlspecialchars(trim($feature)) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No features listed for this product.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php include 'footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image Gallery
            const thumbnails = document.querySelectorAll('.thumbnail');
            const mainImage = document.getElementById('main-product-image');

            thumbnails.forEach(thumbnail => {
                thumbnail.addEventListener('click', function() {
                    const newImageSrc = this.getAttribute('data-image');
                    mainImage.src = newImageSrc;

                    thumbnails.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Tab Functionality
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');

                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');

                    tabContents.forEach(content => {
                        content.classList.remove('active');
                        if (content.id === `${tabId}-tab`) {
                            content.classList.add('active');
                        }
                    });
                });
            });

            // WhatsApp Button
            const whatsappBtn = document.getElementById('whatsapp-btn');
            whatsappBtn.addEventListener('click', function() {
                const productName = this.getAttribute('data-product');
                const productPrice = this.getAttribute('data-price');
                const message = `Hello! I'm interested in the following product:\n\nProduct: ${productName}\nPrice: $${productPrice}\n\nCould you please provide more information?`;
                const encodedMessage = encodeURIComponent(message);
                const whatsappUrl = `https://wa.me/?text=${encodedMessage}`;

                window.open(whatsappUrl, '_blank');
            });
        });
    </script>
</body>

</html>