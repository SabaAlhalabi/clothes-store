<?php require_once 'includes/header.php'; ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header('Location: products.php');
    exit;
}

$result = mysqli_query($conn, "
    SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.id = $id
");

if (mysqli_num_rows($result) === 0) {
    header('Location: products.php');
    exit;
}

$product = mysqli_fetch_assoc($result);

// Related products (same category, excluding current)
$related = mysqli_query($conn, "
    SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.category_id = {$product['category_id']} AND p.id != $id 
    LIMIT 4
");
?>

<div class="container py-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="font-size:0.85rem;">
            <li class="breadcrumb-item"><a href="index.php" style="color:var(--accent);">Home</a></li>
            <li class="breadcrumb-item"><a href="products.php" style="color:var(--accent);">Shop</a></li>
            <li class="breadcrumb-item">
                <a href="products.php?category=<?= $product['category_id'] ?>" style="color:var(--accent);">
                    <?= htmlspecialchars($product['category_name']) ?>
                </a>
            </li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <!-- Product Detail -->
    <div class="row g-5 align-items-start">

        <!-- Product Image -->
        <div class="col-md-5">
            <div style="background:#f5f3f0; border-radius:4px; overflow:hidden; aspect-ratio:3/4;">
                <img src="images/<?= htmlspecialchars($product['image']) ?>" 
                     style="width:100%; height:100%; object-fit:cover;">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-7">
            <span class="text-uppercase small" style="color:var(--accent); letter-spacing:2px;">
                <?= htmlspecialchars($product['category_name']) ?>
            </span>

            <h1 class="section-title mt-1 mb-3"><?= htmlspecialchars($product['name']) ?></h1>

            <div class="fs-3 fw-bold mb-3">$<?= number_format($product['price'], 2) ?></div>

            <p class="text-muted mb-4" style="line-height:1.8;">
                <?= htmlspecialchars($product['description']) ?>
            </p>

            <!-- Details -->
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="p-3" style="background:#f5f3f0; border-radius:4px;">
                        <div class="text-muted small text-uppercase" style="letter-spacing:1px;">Size</div>
                        <div class="fw-semibold mt-1"><?= htmlspecialchars($product['size']) ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3" style="background:#f5f3f0; border-radius:4px;">
                        <div class="text-muted small text-uppercase" style="letter-spacing:1px;">Color</div>
                        <div class="fw-semibold mt-1"><?= htmlspecialchars($product['color']) ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3" style="background:#f5f3f0; border-radius:4px;">
                        <div class="text-muted small text-uppercase" style="letter-spacing:1px;">Availability</div>
                        <div class="fw-semibold mt-1 <?= $product['stock'] > 0 ? 'text-success' : 'text-danger' ?>">
                            <?= $product['stock'] > 0 ? 'In Stock (' . $product['stock'] . ' left)' : 'Out of Stock' ?>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3" style="background:#f5f3f0; border-radius:4px;">
                        <div class="text-muted small text-uppercase" style="letter-spacing:1px;">Category</div>
                        <div class="fw-semibold mt-1"><?= htmlspecialchars($product['category_name']) ?></div>
                    </div>
                </div>
            </div>

            <!-- Add to Cart -->
            <?php if ($product['stock'] > 0): ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="add_to_cart.php?id=<?= $product['id'] ?>" class="btn btn-gold btn-lg w-100 mb-3">
                        <i class="fa fa-shopping-bag me-2"></i> Add to Cart
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-gold btn-lg w-100 mb-3">
                        <i class="fa fa-lock me-2"></i> Login to Add to Cart
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg w-100 mb-3" disabled>Out of Stock</button>
            <?php endif; ?>

            <a href="products.php" class="btn btn-outline-dark w-100">
                &larr; Continue Shopping
            </a>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (mysqli_num_rows($related) > 0): ?>
    <div class="mt-6 pt-5">
        <h3 class="section-title mb-4">You Might Also Like</h3>
        <div class="row g-4">
            <?php while ($rel = mysqli_fetch_assoc($related)): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="product-card">
                    <div class="product-img-wrapper">
                        <img src="images/<?= htmlspecialchars($rel['image']) ?>">
                        <div class="product-overlay">
                            <a href="product.php?id=<?= $rel['id'] ?>" class="btn btn-light btn-sm w-100">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <div class="product-category"><?= htmlspecialchars($rel['category_name']) ?></div>
                        <div class="product-name"><?= htmlspecialchars($rel['name']) ?></div>
                        <div class="product-price">$<?= number_format($rel['price'], 2) ?></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>
