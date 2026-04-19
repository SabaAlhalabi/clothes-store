<?php require_once 'includes/header.php'; ?>

<?php
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim(mysqli_real_escape_string($conn, $_POST['full_name']));
    $email     = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm_password'];

    // Validation
    if (empty($full_name) || empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email exists
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'This email is already registered. <a href="login.php">Login here</a>.';
        } else {
            // Insert user
            $hashed = md5($password);
            $insert = mysqli_query($conn, "INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$hashed')");
            if ($insert) {
                $success = 'Account created successfully! You can now <a href="login.php">login</a>.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>

<div class="container">
    <div class="auth-card">
        <h2 class="auth-title">Create Account</h2>
        <p class="text-muted small mb-4">Join StyleShop and start shopping</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="mb-3">
                <label class="form-label small fw-bold">Full Name</label>
                <input type="text" name="full_name" class="form-control" 
                       placeholder="Your full name" 
                       value="<?= isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '' ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" 
                       placeholder="your@email.com"
                       value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" 
                       placeholder="Minimum 6 characters" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" 
                       placeholder="Repeat your password" required>
            </div>
            <button type="submit" class="btn btn-primary-custom">Create Account</button>
        </form>

        <p class="text-center mt-4 small text-muted">
            Already have an account? <a href="login.php" style="color:var(--accent);">Login here</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
