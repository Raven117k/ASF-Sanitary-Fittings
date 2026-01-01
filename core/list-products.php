<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
include 'conn.php';
include 'header.php';

// Fetch all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<?php if (isset($_GET['updated']))
    echo "<div class='success'>Product updated ✅</div>"; ?>
<?php if (isset($_GET['deleted']))
    echo "<div class='success'>Product deleted ✅</div>"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Products</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        .container {
            max-width: 96%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        /* Desktop Table */
        .desktop-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        .desktop-table th,
        .desktop-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #e0e0e0;
            text-align: left;
        }

        .desktop-table th {
            background-color: #6366f1;
            color: #fff;
            font-weight: 600;
        }

        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .btn-edit {
            background-color: #4f46e5;
        }

        .btn-edit:hover {
            background-color: #4338ca;
        }

        .btn-delete {
            background-color: #dc2626;
        }

        .btn-delete:hover {
            background-color: #b91c1c;
        }

        .success {
            text-align: center;
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            margin: 15px 0;
            border-radius: 8px;
            font-weight: bold;
            border-left: 4px solid #10b981;
        }

        /* Mobile Cards */
        .mobile-cards {
            display: none;
        }

        .product-card {
            background: #fff;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        .card-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e0e0e0;
        }

        .card-info {
            flex: 1;
        }

        .card-title {
            font-weight: 600;
            font-size: 16px;
            color: #333;
            margin-bottom: 4px;
        }

        .card-id {
            font-size: 14px;
            color: #666;
        }

        .card-details {
            display: grid;
            gap: 8px;
            margin-bottom: 12px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #f5f5f5;
        }

        .detail-label {
            color: #666;
            font-weight: 500;
        }

        .detail-value {
            color: #333;
            font-weight: 500;
        }

        .card-actions {
            display: flex;
            gap: 8px;
        }

        .card-actions .btn {
            flex: 1;
            padding: 10px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 16px;
            display: block;
        }

        .empty-text {
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            .container {
                max-width: 98%;
                padding: 15px;
                margin: 10px auto;
            }

            h2 {
                font-size: 20px;
                margin-bottom: 15px;
            }

            /* Hide desktop table on mobile */
            .desktop-table {
                display: none;
            }

            /* Show mobile cards on mobile */
            .mobile-cards {
                display: block;
            }
        }

        @media screen and (max-width: 480px) {
            .container {
                padding: 12px;
                margin: 8px auto;
            }

            h2 {
                font-size: 18px;
            }

            .product-card {
                padding: 12px;
            }

            .card-header {
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }

            .card-img {
                width: 80px;
                height: 80px;
            }

            .card-actions {
                flex-direction: column;
            }

            .success {
                padding: 10px;
                font-size: 14px;
                margin: 10px 0;
            }
        }

        @media screen and (max-width: 360px) {
            .container {
                padding: 10px;
            }

            .product-card {
                padding: 10px;
            }

            .card-details {
                gap: 6px;
            }

            .detail-row {
                flex-direction: column;
                gap: 2px;
                text-align: center;
            }

            .btn {
                padding: 10px 8px;
                font-size: 13px;
            }
        }

        /* Print Styles */
        @media print {
            .container {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
            
            .mobile-cards {
                display: none;
            }
            
            .desktop-table {
                display: table;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Product List</h2>

        <!-- Desktop Table View -->
        <table class="desktop-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Model</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td>
                                <?php if (!empty($row['image_1'])): ?>
                                    <img src="../assets/product-img/<?= htmlspecialchars($row['image_1']) ?>" alt="Product Image"
                                        class="product-img">
                                <?php else: ?>
                                    <span style="color: #666;">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td><?= htmlspecialchars($row['model_no']) ?></td>
                            <td>$<?= number_format($row['price'], 2) ?></td>
                            <td><?= $row['stock_quantity'] ?></td>
                            <td class="actions">
                                <a href="update-product.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="delete-product.php?id=<?= $row['id'] ?>" class="btn btn-delete"
                                    onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="empty-state">
                            <span class="empty-icon">📦</span>
                            <div class="empty-text">No products found</div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Mobile Cards View -->
        <div class="mobile-cards">
            <?php if ($result->num_rows > 0): ?>
                <?php 
                // Reset pointer for mobile view
                $result->data_seek(0);
                while ($row = $result->fetch_assoc()): 
                ?>
                    <div class="product-card">
                        <div class="card-header">
                            <?php if (!empty($row['image_1'])): ?>
                                <img src="../assets/product-img/<?= htmlspecialchars($row['image_1']) ?>" alt="Product Image"
                                    class="card-img">
                            <?php else: ?>
                                <div style="width: 60px; height: 60px; background: #f5f5f5; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #999; font-size: 12px;">
                                    No Image
                                </div>
                            <?php endif; ?>
                            <div class="card-info">
                                <div class="card-title"><?= htmlspecialchars($row['title']) ?></div>
                                <div class="card-id">ID: <?= $row['id'] ?></div>
                            </div>
                        </div>
                        <div class="card-details">
                            <div class="detail-row">
                                <span class="detail-label">Category:</span>
                                <span class="detail-value"><?= htmlspecialchars($row['category']) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Model:</span>
                                <span class="detail-value"><?= htmlspecialchars($row['model_no']) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Price:</span>
                                <span class="detail-value">$<?= number_format($row['price'], 2) ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Stock:</span>
                                <span class="detail-value"><?= $row['stock_quantity'] ?></span>
                            </div>
                        </div>
                        <div class="card-actions">
                            <a href="update-product.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="delete-product.php?id=<?= $row['id'] ?>" class="btn btn-delete"
                                onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <span class="empty-icon">📦</span>
                    <div class="empty-text">No products found</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

<?php include 'footer.php'; ?>