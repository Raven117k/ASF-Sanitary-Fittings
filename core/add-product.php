<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'header.php';
include 'conn.php';

$categories = ['Bathroom', 'Kitchen'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_title    = trim($_POST['product_title'] ?? '');
    $model_no         = trim($_POST['model_no'] ?? '');
    $category         = trim($_POST['category'] ?? '');
    $description      = trim($_POST['description'] ?? '');
    $price            = floatval($_POST['price'] ?? 0);
    $rating           = floatval($_POST['rating'] ?? 0);
    $stock_quantity   = intval($_POST['stock_quantity'] ?? 0);

    $material         = trim($_POST['material'] ?? '');
    $cartridge_type   = trim($_POST['cartridge'] ?? '');
    $available_colors = trim($_POST['colors'] ?? '');
    $warranty_period  = trim($_POST['warranty'] ?? '');
    $shipping_info    = trim($_POST['shipping_info'] ?? 'Free Shipping');
    $is_featured      = isset($_POST['is_featured']) ? 1 : 0;

    // Features as JSON
    $features = json_encode([]);
    if (!empty(trim($_POST['features'] ?? ''))) {
        $feat = array_filter(array_map('trim', explode(',', $_POST['features'])));
        $features = json_encode(array_values($feat));
    }

    // FIXED: Proper single file upload check
    $uploadDir = "../assets/product-img/";
    function uploadImage($field, $dir) {
        if (!empty($_FILES[$field]['name'])) {
            $ext  = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
            $name = time() . '_' . uniqid() . '.' . strtolower($ext);
            $path = $dir . $name;
            if (move_uploaded_file($_FILES[$field]['tmp_name'], $path)) {
                return $name;
            }
        }
        return '';
    }

    $image_1 = uploadImage('image_1', $uploadDir);
    $image_2 = uploadImage('image_2', $uploadDir);
    $image_3 = uploadImage('image_3', $uploadDir);
    $image_4 = uploadImage('image_4', $uploadDir);
    $image_5 = uploadImage('image_5', $uploadDir); // ADDED: image_5

    // UPDATE: INSERT QUERY - Now 19 columns with image_5
    $sql = "INSERT INTO products 
        (title, model_no, category, description, price, rating, stock_quantity,
         material, cartridge_type, available_colors, features,
         image_1, image_2, image_3, image_4, image_5, warranty_period, shipping_info, is_featured)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        // UPDATE: Now 19 types → "ssssddiissssssssssi"
        $stmt->bind_param(
            "ssssddiissssssssssi",
            $product_title,
            $model_no,
            $category,
            $description,
            $price,
            $rating,
            $stock_quantity,
            $material,
            $cartridge_type,
            $available_colors,
            $features,
            $image_1,
            $image_2,
            $image_3,
            $image_4,
            $image_5, // ADDED: image_5
            $warranty_period,
            $shipping_info,
            $is_featured
        );

        if ($stmt->execute()) {
            $success = "Product added successfully!";
            // Optional: Clear form after success
            $_POST = [];
        } else {
            $error = "Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Prepare failed: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Product - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #da3732;
            --primary-10: rgba(218, 55, 50, 0.1);
            --gray-50: #f9fafb;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--gray-50);
            color: var(--gray-900);
            min-height: 100vh;
            line-height: 1.5;
        }

        .admin-header {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            padding: 1.5rem 2rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .admin-header h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .admin-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .form-sections {
            padding: 2rem;
        }

        .section-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group.full-width {
            grid-column: 1/-1;
        }

        label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
            display: block;
        }

        .required::after {
            content: "*";
            color: var(--primary);
            margin-left: 0.25rem;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            font-size: 0.875rem;
            background: white;
            transition: all 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-10);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .file-upload {
            border: 2px dashed var(--gray-300);
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
            min-height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .file-upload:hover {
            border-color: var(--primary);
            background: var(--primary-10);
        }

        .file-upload input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload-icon {
            margin-bottom: 0.5rem;
            color: var(--gray-600);
        }

        .file-upload-text {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .file-upload-hint {
            font-size: 0.75rem;
            color: var(--gray-600);
        }

        .file-name-display {
            margin-top: 0.75rem;
            padding: 0.75rem;
            background: var(--primary-10);
            border: 1px solid var(--primary);
            border-radius: 8px;
            color: var(--primary);
            font-weight: 500;
            text-align: center;
            display: none;
            width: 100%;
        }

        .file-name-display.show {
            display: block;
        }

        .form-actions {
            background: var(--gray-50);
            border-top: 1px solid var(--gray-200);
            padding: 1.5rem 2rem;
            text-align: right;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.2s;
        }

        .btn-primary:hover {
            background: #c53030;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 0;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .admin-content {
                padding: 1rem;
            }
            
            .form-sections {
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .admin-header {
                padding: 1rem 1.5rem;
            }
            
            .admin-header h1 {
                font-size: 1.25rem;
            }
            
            .form-actions {
                padding: 1rem 1.5rem;
                text-align: center;
            }
            
            .btn-primary {
                width: 100%;
                justify-content: center;
            }
            
            .file-upload {
                padding: 1rem;
                min-height: 120px;
            }
            
            .file-upload-icon {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .admin-content {
                padding: 0.5rem;
            }
            
            .form-sections {
                padding: 1rem;
            }
            
            .section-header {
                margin-bottom: 1.5rem;
            }
            
            .form-grid {
                gap: 1rem;
                margin-bottom: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="admin-header">
        <h1>Add New Product</h1>
        <p>Create a new product listing for your store</p>
    </div>

    <div class="admin-content">
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" enctype="multipart/form-data" class="form-sections">

                <!-- Basic Information -->
                <div class="section-header">
                    <h2 class="section-title">Basic Information</h2>
                </div>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label class="required">Product Title</label>
                        <input type="text" name="product_title" required placeholder="Enter product name"
                            value="<?= htmlspecialchars($_POST['product_title'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Model Number</label>
                        <input type="text" name="model_no" placeholder="CT-103"
                            value="<?= htmlspecialchars($_POST['model_no'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="required">Category</label>
                        <select name="category" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>" <?= ($_POST['category'] ?? '') === $cat ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock_quantity" min="0" placeholder="50"
                            value="<?= htmlspecialchars($_POST['stock_quantity'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="required">Price ($)</label>
                        <input type="number" name="price" step="0.01" required placeholder="129.99"
                            value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                    </div>
                </div>

                <!-- Specifications & Features -->
                <div class="section-header">
                    <h2 class="section-title">Specifications & Features</h2>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Rating</label>
                        <input type="number" name="rating" step="0.1" min="0" max="5" placeholder="4.6"
                            value="<?= htmlspecialchars($_POST['rating'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Material</label>
                        <input type="text" name="material" placeholder="Solid Brass with Chrome Plating"
                            value="<?= htmlspecialchars($_POST['material'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Cartridge Type</label>
                        <input type="text" name="cartridge" placeholder="Ceramic Disc (40mm)"
                            value="<?= htmlspecialchars($_POST['cartridge'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Warranty</label>
                        <input type="text" name="warranty" placeholder="5 Years"
                            value="<?= htmlspecialchars($_POST['warranty'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Available Colors</label>
                        <input type="text" name="colors" placeholder="Chrome, Gold, Matte Black"
                            value="<?= htmlspecialchars($_POST['colors'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Shipping Info</label>
                        <input type="text" name="shipping_info" placeholder="Free Shipping"
                            value="<?= htmlspecialchars($_POST['shipping_info'] ?? 'Free Shipping') ?>">
                    </div>
                    <div class="form-group">
                        <label>Features (comma separated)</label>
                        <input type="text" name="features" placeholder="Water Saving, Easy Install"
                            value="<?= htmlspecialchars($_POST['features'] ?? '') ?>">
                    </div>
                    <div class="form-group full-width">
                        <div class="checkbox-group">
                            <input type="checkbox" name="is_featured" id="is_featured" value="1" <?= isset($_POST['is_featured']) ? 'checked' : '' ?>>
                            <label for="is_featured" style="margin-bottom:0;">Featured Product</label>
                        </div>
                    </div>
                </div>

                <!-- Media & Description -->
                <div class="section-header">
                    <h2 class="section-title">Media & Description</h2>
                </div>
                <div class="form-grid">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <div class="form-group">
                            <label><?= $i == 1 ? 'Main Image (Image 1)' : "Additional Image (Image $i)" ?></label>
                            <div class="file-upload-container">
                                <div class="file-upload">
                                    <div class="file-upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                    <div class="file-upload-text">Click to upload image <?= $i ?></div>
                                    <div class="file-upload-hint">PNG, JPG, WEBP up to 10MB</div>
                                    <input type="file" name="image_<?= $i ?>" accept="image/*">
                                </div>
                                <div class="file-name-display">No file selected</div>
                            </div>
                        </div>
                    <?php endfor; ?>

                    <div class="form-group full-width">
                        <label>Product Description</label>
                        <textarea name="description" placeholder="Enter detailed product description..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-plus-circle"></i>
                        Add Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll('input[type="file"]').forEach(input => {
            const display = input.closest('.file-upload-container').querySelector('.file-name-display');
            input.addEventListener('change', () => {
                if (input.files[0]) {
                    display.textContent = 'Selected: ' + input.files[0].name;
                    display.classList.add('show');
                } else {
                    display.textContent = 'No file selected';
                    display.classList.remove('show');
                }
            });
        });
    </script>
</body>

</html>
<?php include 'footer.php'; ?>