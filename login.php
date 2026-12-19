<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

if (AuthMiddleware::user()) {
    redirect('dashboard.php');
}
$error = $_SERVER['REQUEST_METHOD'] === 'POST' ? AuthController::login($_POST) : null;
$pageTitle = 'Sign in';
require __DIR__ . '/includes/header.php';
?>
<div class="container section auth-box">
    <div class="card card-body">
        <h1 class="h3">Sign in</h1>
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-control mb-3" type="email" name="email" required autocomplete="username"
                   value="<?= e(input($_POST, 'email')) ?>">
            <label class="form-label" for="password">Password</label>
            <input id="password" class="form-control mb-3" type="password" name="password" required autocomplete="current-password">
            <button class="btn btn-navy w-100">Sign in</button>
        </form>
        <p class="mt-3 mb-0">No account? <a href="<?= e(url('register.php')) ?>">Register</a>.
            You can search and use the maps without one.</p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
