<?php require_once 'includes/header.php'; ?>

<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = md5($_POST['password']);

    if (empty($email) || empty($_POST['password'])) {
        $error = 'Please enter your email and password.';
    } else {
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>

<div class="container">
    <div class="auth-card">
        <h2 class="auth-title">Welcome Back</h2>
        <p class="text-muted small mb-4">Login to your StyleShop account</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'login_required'): ?>
            <div class="alert alert-warning">Please login to add items to your cart.</div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label small fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" 
                       placeholder="your@email.com"
                       value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" 
                       placeholder="Your password" required>
            </div>
            <button type="submit" class="btn btn-primary-custom">Login</button>
        </form>

        <p class="text-center mt-4 small text-muted">
            Don't have an account? <a href="register.php" style="color:var(--accent);">Sign up here</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
