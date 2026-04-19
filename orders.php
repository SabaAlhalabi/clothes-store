<?php require_once 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

$orders_result = mysqli_query($conn, "
    SELECT * FROM orders WHERE user_id=$user_id ORDER BY created_at DESC
");
?>

<div class="container py-5">
    <h1 class="section-title mb-4">My Orders</h1>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="fa fa-check-circle me-2"></i> 
            Order placed successfully! Thank you for shopping with us.
        </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($orders_result) === 0): ?>
        <div class="text-center py-5">
            <p class="text-muted fs-5">You haven't placed any orders yet.</p>
            <a href="products.php" class="btn btn-gold mt-3">Start Shopping</a>
        </div>
    <?php else: ?>
        <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <div>
                    <span class="fw-bold">Order #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span>
                    <span class="text-muted small ms-3"><?= date('M d, Y', strtotime($order['created_at'])) ?></span>
                </div>
                <div>
                    <span class="badge bg-<?= $order['status'] === 'pending' ? 'warning' : 'success' ?> text-capitalize">
                        <?= $order['status'] ?>
                    </span>
                    <span class="fw-bold ms-3">$<?= number_format($order['total_price'], 2) ?></span>
                </div>
            </div>
            <div class="card-body">
                <?php
                $items_result = mysqli_query($conn, "
                    SELECT oi.*, p.name, p.image 
                    FROM order_items oi 
                    JOIN products p ON oi.product_id = p.id 
                    WHERE oi.order_id = {$order['id']}
                ");
                ?>
                <div class="row g-3">
                    <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <img src="images/<?= htmlspecialchars($item['image']) ?>" width="55" height="55" 
                                 style="object-fit:cover; border-radius:4px;" alt="">
                            <div>
                                <div class="small fw-semibold"><?= htmlspecialchars($item['name']) ?></div>
                                <div class="text-muted small">Qty: <?= $item['quantity'] ?> · $<?= number_format($item['price'], 2) ?> each</div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
