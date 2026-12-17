<?php
require_once __DIR__ . '/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    if (checkLogin($username, (string)($_POST['password'] ?? ''))) {
        login();
        header('Location: index.php');
        exit;
    }
    $error = 'Wrong username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Management System</title>
    <link rel="icon" type="image/png" href="logo.php">
    <!-- Bootstrap 5 CSS (only stylesheet) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="col-12 col-sm-9 col-md-6 col-lg-4">
        <div class="card border-0 shadow">
            <div class="card-header bg-primary text-white text-center py-3">
                <h1 class="h5 mb-0">Student Management System</h1>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <img src="logo.php" alt="Qarshi University logo" width="120" height="119">
                    <h2 class="h5 fw-bold mt-3 mb-0">Qarshi University</h2>
                    <p class="text-muted small mb-0">Please log in to continue</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= htmlspecialchars($username) ?>" required autofocus autocomplete="username">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="showPassword">
                        <label class="form-check-label" for="showPassword">Show password</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
        <p class="text-center text-muted small mt-3 mb-0">&copy; <?= date('Y') ?> Qarshi University</p>
    </div>
</div>

<script>
document.getElementById('showPassword').addEventListener('change', function () {
    document.getElementById('password').type = this.checked ? 'text' : 'password';
});
</script>
</body>
</html>
