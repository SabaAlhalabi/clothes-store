<?php require_once 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <p class="text-uppercase small mb-2" style="color: var(--accent); letter-spacing:2px;">New Collection 2022</p>
                <h1 class="hero-title">Dress the Way<br>You Want to Feel</h1>
                <p class="hero-subtitle">Discover timeless pieces crafted for the modern woman. Quality fashion at your fingertips.</p>
                <a href="products.php" class="btn btn-gold">Shop Now &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title mx-auto" style="display:block; text-align:center;">Shop by Category</h2>
            <p class="text-muted mt-3">Find exactly what you're looking for</p>
        </div>
        <div class="row g-3">
            <?php
            $categories = [
                ['id'=>1, 'name'=>'Dresses',     'icon'=>'👗'],
                ['id'=>2, 'name'=>'Tops',         'icon'=>'👚'],
                ['id'=>3, 'name'=>'Pants',        'icon'=>'👖'],
                ['id'=>4, 'name'=>'Jackets',      'icon'=>'🧥'],
                ['id'=>5, 'name'=>'Accessories',  'icon'=>'💍'],
            ];
            foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="products.php?category=<?= $cat['id'] ?>" class="category-card">
                    <span class="category-icon"><?= $cat['icon'] ?></span>
                    <h6><?= $cat['name'] ?></h6>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5" style="background:#fff;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">Featured Products</h2>
                <p class="text-muted mt-2">Hand-picked pieces just for you</p>
            </div>
            <a href="products.php" class="text-decoration-none" style="color:var(--accent);">View All &rarr;</a>
        </div>

        <div class="row g-4">
            <?php
            $result = mysqli_query($conn, "
                SELECT p.*, c.name as category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                ORDER BY p.id DESC 
                LIMIT 4
            ");
            while ($product = mysqli_fetch_assoc($result)): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="product-card">
                    <div class="product-img-wrapper">
                        <img src="images/<?= htmlspecialchars($product['image']) ?>">
                        <div class="product-overlay">
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-light btn-sm w-100">View Details</a>
                        </div>
                    </div>
                    <div class="product-body">
                        <div class="product-category"><?= htmlspecialchars($product['category_name']) ?></div>
                        <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                        <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Banner Strip -->
<section class="py-5" style="background: linear-gradient(135deg, #1a1a1a, #3d2b1f); color:white; text-align:center;">
    <div class="container">
        <h3 class="section-title mx-auto" style="color:white; display:block;">Free Shipping on Orders Over $60</h3>
        <p class="mt-3 mb-4" style="opacity:0.8;">Use code <strong>STYLE2022</strong> at checkout</p>
        <a href="products.php" class="btn btn-gold">Start Shopping</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
