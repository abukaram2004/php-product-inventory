<?php
session_start();


$products = [
    [
        'id' => 1,
        'name' => 'Laptop',
        'description' => 'A powerful laptop with 16GB RAM',
        'price' => 1200.50,
        'category' => 'Electronics'
    ],
    [
        'id' => 2,
        'name' => 'Book',
        'description' => 'Introduction to PHP Programming',
        'price' => 25.99,
        'category' => 'Books'
    ]
];


$categories = ["Electronics", "Books", "Clothing", "Home", "Other"];


$errors = [];
$submittedData = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $submittedData['name'] = trim($_POST['name'] ?? '');
    $submittedData['description'] = trim($_POST['description'] ?? '');
    $submittedData['price'] = trim($_POST['price'] ?? '');
    $submittedData['category'] = $_POST['category'] ?? '';

    
    if ($submittedData['name'] === '') {
        $errors['name'] = "Product name is required.";
    }
    if ($submittedData['description'] === '') {
        $errors['description'] = "Description is required.";
    }
    if ($submittedData['price'] === '' || !is_numeric($submittedData['price']) || $submittedData['price'] <= 0) {
        $errors['price'] = "Price must be a positive number.";
    }
    if ($submittedData['category'] === '') {
        $errors['category'] = "Category is required.";
    }

    
    if (empty($errors)) {
        $newId = count($products) + 1;
        $products[] = [
            'id' => $newId,
            'name' => htmlspecialchars($submittedData['name']),
            'description' => htmlspecialchars($submittedData['description']),
            'price' => number_format((float)$submittedData['price'], 2, '.', ''),
            'category' => htmlspecialchars($submittedData['category'])
        ];

        $_SESSION['success'] = "Product added successfully!";
        $submittedData = []; 
    } else {
        $_SESSION['error'] = "Please fix the errors below.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Product Inventory</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4 text-center">Product Inventory</h2>

    <!-- Messages -->
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Product Table -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">Product List</div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price ($)</th>
                    <th>Category</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['id']) ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['description']) ?></td>
                        <td><?= htmlspecialchars(number_format($product['price'], 2)) ?></td>
                        <td><?= htmlspecialchars($product['category']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Product Form -->
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">Add New Product</div>
        <div class="card-body">
            <form method="post" action="">
                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name"
                           class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($submittedData['name'] ?? '') ?>">
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= $errors['name']; ?></div>
                    <?php endif; ?>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($submittedData['description'] ?? '') ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <div class="invalid-feedback"><?= $errors['description']; ?></div>
                    <?php endif; ?>
                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label class="form-label">Price ($)</label>
                    <input type="text" name="price"
                           class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($submittedData['price'] ?? '') ?>">
                    <?php if (isset($errors['price'])): ?>
                        <div class="invalid-feedback"><?= $errors['price']; ?></div>
                    <?php endif; ?>
                </div>

                <!-- Category -->
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select <?= isset($errors['category']) ? 'is-invalid' : '' ?>">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>"
                                <?= (!empty($submittedData['category']) && $submittedData['category'] === $cat) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category'])): ?>
                        <div class="invalid-feedback"><?= $errors['category']; ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-success">Add Product</button>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>