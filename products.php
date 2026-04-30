<?php
// Simple PHP CRUD by Jonathan
require_once 'auth.php';

$stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products List</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="products.php">Product System</a>
        <div class="ms-auto text-white">
            Hello, <?= htmlspecialchars($_SESSION['name']); ?>
            <a href="logout.php" class="btn btn-sm btn-outline-light ms-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php showMessage(); ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Products List</h3>
        <a href="product_add.php" class="btn btn-primary">Add Product</a>
    </div>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th>Product Name</th>
                        <th width="15%">Price</th>
                        <th width="10%">Quantity</th>
                        <th>Description</th>
                        <th width="18%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $index => $product): ?>
                            <tr>
                                <td><?= $index + 1; ?></td>
                                <td><?= htmlspecialchars($product['product_name']); ?></td>
                                <td>₱<?= number_format($product['price'], 2); ?></td>
                                <td><?= htmlspecialchars($product['quantity']); ?></td>
                                <td><?= htmlspecialchars($product['description'] ?? ''); ?></td>
                                <td>
                                    <a href="product_edit.php?id=<?= $product['id']; ?>" class="btn btn-sm btn-warning">Edit</a>

                                    <form method="POST" action="product_process.php" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $product['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No products found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
