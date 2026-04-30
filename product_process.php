<?php
// Simple PHP CRUD by Jonathan
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setMessage('danger', 'Invalid request.');
    header('Location: products.php');
    exit;
}

$action = $_POST['action'] ?? '';

try {
    if ($action === 'add') {
        $product_name = trim($_POST['product_name'] ?? '');
        $price = $_POST['price'] ?? 0;
        $quantity = $_POST['quantity'] ?? 0;
        $description = trim($_POST['description'] ?? '');

        if ($product_name === '') {
            setMessage('danger', 'Product name is required.');
            header('Location: products.php');
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO products (product_name, price, quantity, description) VALUES (?, ?, ?, ?)');
        $stmt->execute([$product_name, $price, $quantity, $description]);

        setMessage('success', 'Product added successfully.');
        header('Location: products.php');
        exit;
    }

    if ($action === 'update') {
        $id = $_POST['id'] ?? null;
        $product_name = trim($_POST['product_name'] ?? '');
        $price = $_POST['price'] ?? 0;
        $quantity = $_POST['quantity'] ?? 0;
        $description = trim($_POST['description'] ?? '');

        $stmt = $pdo->prepare('UPDATE products SET product_name = ?, price = ?, quantity = ?, description = ? WHERE id = ?');
        $stmt->execute([$product_name, $price, $quantity, $description, $id]);

        setMessage('success', 'Product updated successfully.');
        header('Location: products.php');
        exit;
    }

    if ($action === 'delete') {
        $id = $_POST['id'] ?? null;

        $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);

        setMessage('success', 'Product deleted successfully.');
        header('Location: products.php');
        exit;
    }

    setMessage('danger', 'Unknown action.');
    header('Location: products.php');
    exit;
} catch (PDOException $e) {
    setMessage('danger', 'Database error: ' . $e->getMessage());
    header('Location: products.php');
    exit;
}
