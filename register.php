<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

if (AuthMiddleware::user()) {
    redirect('dashboard.php');
}
$error = $_SERVER['REQUEST_METHOD'] === 'POST' ? AuthController::register($_POST) : null;
$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
$fields = [
    ['full_name', 'Full name', 'text', 'name'], ['email', 'Email', 'email', 'username'],
    ['password', 'Password (at least 8 characters)', 'password', 'new-password'],
    ['password_confirm', 'Repeat password', 'password', 'new-password'],
];
?>
<div class="container section auth-box">
    <div class="card card-body">
        <h1 class="h3">Create an account</h1>
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php foreach ($fields as [$name, $label, $type, $auto]): ?>
            <label class="form-label" for="<?= $name ?>"><?= e($label) ?></label>
            <input id="<?= $name ?>" class="form-control mb-3" type="<?= $type ?>" name="<?= $name ?>" required
                   autocomplete="<?= $auto ?>"<?= $type === 'password' ? ' minlength="8" maxlength="72"' : ' value="' . e(input($_POST, $name)) . '"' ?>>
            <?php endforeach; ?>
            <label class="form-label" for="profile_image">Profile picture <span class="text-danger">*</span></label>
            <input id="profile_image" class="form-control mb-2" type="file" name="profile_image"
                   accept="image/*" required>
            <div class="form-text mb-3">JPEG, PNG, GIF, WebP, BMP, AVIF and other supported formats; optimized automatically (max 5 MB).</div>
            <button class="btn btn-navy w-100">Register</button>
        </form>
        <p class="mt-3 mb-0">Already registered? <a href="<?= e(url('login.php')) ?>">Sign in</a>.</p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
