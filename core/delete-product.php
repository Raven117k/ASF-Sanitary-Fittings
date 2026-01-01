<?php
include 'conn.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request.");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: list-products.php?deleted=1");
    exit;
} else {
    echo "Error deleting product: " . $stmt->error;
}
$stmt->close();
?>
