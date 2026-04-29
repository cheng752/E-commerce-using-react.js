<?php
// index.php

// Include the database connection and CRUD library
require "lib/connection.php"; 
require "lib/libraryCRUD.php";

// Initialize the CRUD library
$crud = new CRUDLibrary();

// Fetch all products along with brand and category names
$products = $crud->read(
    "products p 
     LEFT JOIN brands b ON p.brand_id = b.brand_id 
     LEFT JOIN categories c ON p.category_id = c.category_id",
    "",
    []
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List - PHP Ecommerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <h2 class="my-4">Our Products</h2>

    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-4">
                <div class="card">
                    <img src="uploads/products/<?= htmlspecialchars($product['product_image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['product_name']) ?>" />
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($product['product_name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
                        <p class="card-text"><strong>Price:</strong> $<?= number_format($product['price'], 2) ?></p>
                        <p class="card-text"><strong>Stock:</strong> <?= $product['stock'] ?> available</p>
                        <p class="card-text"><strong>Brand:</strong> <?= htmlspecialchars($product['brand_name']) ?></p>
                        <p class="card-text"><strong>Category:</strong> <?= htmlspecialchars($product['category_name']) ?></p>
                        <a href="product_detail.php?id=<?= $product['product_id'] ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
