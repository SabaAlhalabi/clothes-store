<?php require_once 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?msg=login_required');
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle remove item
if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id=$remove_id AND user_id=$user_id");
    header('Location: cart.php');
    exit;
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $cart_id => $qty) {
        $cart_id = (int)$cart_id;
        $qty     = (int)$qty;
        if ($qty < 1) $qty = 1;
        if ($qty > 20) $qty = 20;
        mysqli_query($conn, "UPDATE cart SET quantity=$qty WHERE id=$cart_id AND user_id=$user_id");
    }
    header('Location: cart.php?updated=1');
    exit;
}

// Handle checkout
if (isset($_POST['checkout'])) {
    // Calculate total
    $total_result = mysqli_query($conn, "
        SELECT SUM(p.price * c.quantity) as total 
        FROM cart c JOIN products p ON c.product_id = p.id 
        WHERE c.user_id=$user_id
    ");
    $total_row   = mysqli_fetch_assoc($total_result);
    $total_price = $total_row['total'];

    if ($total_price > 0) {
        // Create order
        mysqli_query($conn, "INSERT INTO orders (user_id, total_price) VALUES ($user_id, $total_price)");
        $order_id = mysqli_insert_id($conn);

        // Move cart items to order_items
        $cart_items = mysqli_query($conn, "
            SELECT c.product_id, c.quantity, p.price 
            FROM cart c JOIN products p ON c.product_id = p.id 
            WHERE c.user_id=$user_id
        ");
        while ($item = mysqli_fetch_assoc($cart_items)) {
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
                VALUES ($order_id, {$item['product_id']}, {$item['quantity']}, {$item['price']})");
        }

        // Clear cart
        mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");

        header("Location: orders.php?success=1");
        exit;
    }
}

// Fetch cart items
$cart_result = mysqli_query($conn, "
    SELECT c.id as cart_id, c.quantity, p.name, p.price, p.image, p.size, p.color
    FROM cart c 
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id=$user_id
");

$cart_items  = [];
$grand_total = 0;
while ($item = mysqli_fetch_assoc($cart_result)) {
    $item['subtotal'] = $item['price'] * $item['quantity'];
    $grand_total     += $item['subtotal'];
    $cart_items[]     = $item;
}
?>

<div class="container py-5">
    <h1 class="section-title mb-4">Shopping Cart</h1>

    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success">Item added to your cart!</div>
    <?php endif; ?>
    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-info">Cart updated.</div>
    <?php endif; ?>

    <?php if (empty($cart_items)): ?>
        <div class="text-center py-5">
            <p class="text-muted fs-5">Your cart is empty.</p>
            <a href="products.php" class="btn btn-gold mt-3">Continue Shopping</a>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <form method="POST" action="cart.php">
                <table class="table cart-table align-middle">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="images/<?= htmlspecialchars($item['image']) ?>" width="60" height="60" 
                                         style="object-fit:cover; border-radius:4px;" 
                                         alt="<?= htmlspecialchars($item['name']) ?>">
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars($item['name']) ?></div>
                                        <div class="text-muted small"><?= $item['size'] ?> · <?= $item['color'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>$<?= number_format($item['price'], 2) ?></td>
                            <td style="width:100px;">
                                <input type="number" name="quantity[<?= $item['cart_id'] ?>]" 
                                       class="form-control form-control-sm" 
                                       value="<?= $item['quantity'] ?>" min="1" max="20">
                            </td>
                            <td>$<?= number_format($item['subtotal'], 2) ?></td>
                            <td>
                                <a href="cart.php?remove=<?= $item['cart_id'] ?>" 
                                   class="btn btn-sm btn-outline-danger btn-remove-cart">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="submit" name="update_cart" class="btn btn-outline-dark btn-sm">
                    <i class="fa fa-refresh me-1"></i> Update Cart
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="cart-summary">
                <h5 class="section-title mb-3">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span>$<?= number_format($grand_total, 2) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span class="text-success"><?= $grand_total >= 60 ? 'Free' : '$5.00' ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <strong>Total</strong>
                    <strong>$<?= number_format($grand_total + ($grand_total >= 60 ? 0 : 5), 2) ?></strong>
                </div>
                <form method="POST" action="cart.php">
                    <button type="submit" name="checkout" class="btn btn-gold w-100">
                        <i class="fa fa-credit-card me-2"></i> Checkout
                    </button>
                </form>
                <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
