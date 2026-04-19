<?php require_once 'includes/header.php'; ?>

<?php
// Get filter values from URL
$category_filter = isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : 0;
$color_filter    = isset($_GET['color'])    && $_GET['color']    !== '' ? mysqli_real_escape_string($conn, trim($_GET['color'])) : '';
$size_filter     = isset($_GET['size'])     && $_GET['size']     !== '' ? mysqli_real_escape_string($conn, trim($_GET['size']))  : '';
$min_price       = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : 0;
$max_price       = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : 0;
$search          = isset($_GET['search'])   && $_GET['search']   !== '' ? mysqli_real_escape_string($conn, trim($_GET['search'])): '';

// Build query
$where = "WHERE 1=1";
if ($category_filter > 0) $where .= " AND p.category_id = $category_filter";
if ($color_filter !== '')  $where .= " AND p.color = '$color_filter'";
if ($size_filter  !== '')  $where .= " AND p.size = '$size_filter'";
if ($min_price    >  0)    $where .= " AND p.price >= $min_price";
if ($max_price    >  0)    $where .= " AND p.price <= $max_price";
if ($search       !== '')  $where .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";

$query = "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id $where ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);

// Get all categories for filter
$categories_result = mysqli_query($conn, "SELECT * FROM categories");

// Get unique colors and sizes for filter
$colors_result = mysqli_query($conn, "SELECT DISTINCT color FROM products ORDER BY color");
$sizes_result  = mysqli_query($conn, "SELECT DISTINCT size FROM products ORDER BY size");

$product_count = mysqli_num_rows($result);
?>

<div class="container py-5">
    <!-- Page Title -->
    <div class="mb-4">
        <h1 class="section-title">Shop Collection</h1>
        <p class="text-muted mt-2"><?= $product_count ?> products found</p>
    </div>

    <!-- Search Bar -->
    <form method="GET" action="products.php" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" 
                   placeholder="Search for products..." 
                   value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-dark" type="submit">
                <i class="fa fa-search"></i> Search
            </button>
        </div>
    </form>

    <div class="row g-4">
        <!-- Filter Sidebar -->
        <div class="col-lg-3">
            <form method="GET" action="products.php">
                <?php if ($search): ?>
                    <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                <?php endif; ?>

                <div class="filter-card">
                    <div class="filter-title">Filter Products</div>

                    <!-- Category Filter -->
                    <div class="filter-label">Category</div>
                    <div class="mb-3">
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="category" value="0" 
                                   id="cat_all" <?= $category_filter == 0 ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="cat_all">All Categories</label>
                        </div>
                        <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="radio" name="category" 
                                   value="<?= $cat['id'] ?>" id="cat_<?= $cat['id'] ?>"
                                   <?= $category_filter == $cat['id'] ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="cat_<?= $cat['id'] ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </label>
                        </div>
                        <?php endwhile; ?>
                    </div>

                    <!-- Size Filter -->
                    <div class="filter-label">Size</div>
                    <select name="size" class="form-select form-select-sm mb-3">
                        <option value="">All Sizes</option>
                        <?php while ($s = mysqli_fetch_assoc($sizes_result)): ?>
                        <option value="<?= $s['size'] ?>" <?= $size_filter == $s['size'] ? 'selected' : '' ?>>
                            <?= $s['size'] ?>
                        </option>
                        <?php endwhile; ?>
                    </select>

                    <!-- Color Filter -->
                    <div class="filter-label">Color</div>
                    <select name="color" class="form-select form-select-sm mb-3">
                        <option value="">All Colors</option>
                        <?php while ($cl = mysqli_fetch_assoc($colors_result)): ?>
                        <option value="<?= $cl['color'] ?>" <?= $color_filter == $cl['color'] ? 'selected' : '' ?>>
                            <?= $cl['color'] ?>
                        </option>
                        <?php endwhile; ?>
                    </select>

                    <!-- Price Filter -->
                    <div class="filter-label">Price Range</div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <input type="number" name="min_price" class="form-control form-control-sm" 
                                   placeholder="Min $" value="<?= $min_price > 0 ? $min_price : '' ?>">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_price" class="form-control form-control-sm" 
                                   placeholder="Max $" value="<?= $max_price < 9999 ? $max_price : '' ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 btn-sm">Apply Filters</button>
                    <a href="products.php" class="btn btn-outline-secondary w-100 btn-sm mt-2">Clear All</a>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <?php if ($product_count == 0): ?>
                <div class="text-center py-5">
                    <p class="text-muted fs-5">No products found matching your filters.</p>
                    <a href="products.php" class="btn btn-gold mt-3">Clear Filters</a>
                </div>
            <?php else: ?>
            <div class="row g-4">
                <?php while ($product = mysqli_fetch_assoc($result)): ?>
                <div class="col-sm-6 col-xl-4">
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
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
                                <div>
                                    <span class="badge bg-light text-dark small"><?= $product['size'] ?></span>
                                    <span class="badge bg-light text-dark small"><?= $product['color'] ?></span>
                                </div>
                            </div>
                            <a href="<?= isset($_SESSION['user_id']) ? 'add_to_cart.php?id='.$product['id'] : 'login.php' ?>" 
                               class="btn btn-dark btn-sm w-100 mt-3">
                                <i class="fa fa-shopping-bag me-1"></i> Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
