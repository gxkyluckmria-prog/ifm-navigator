<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$me = AuthMiddleware::require();
if (input($_POST, 'action') === 'profile_image') {
    AuthController::updateProfile($me);
} else {
    AuthController::changePassword($me, $_POST);
}
$history = SearchService::recent((int) $me['id']);
$pageTitle = 'My account';
require __DIR__ . '/includes/header.php';
?>
<div class="container section">
    <div class="d-flex align-items-center gap-3 mb-3">
        <?php if (!empty($me['profile_image'])): ?>
        <img class="profile-avatar profile-avatar-lg" src="<?= e(url($me['profile_image'])) ?>" alt="<?= e($me['full_name']) ?>">
        <?php else: ?>
        <div class="profile-avatar profile-avatar-lg profile-avatar-fallback" aria-label="<?= e($me['full_name']) ?>">
            <?= e(strtoupper(substr($me['full_name'], 0, 1))) ?>
        </div>
        <?php endif; ?>
        <div>
            <h1 class="mb-1">Welcome, <?= e($me['full_name']) ?></h1>
            <p class="mb-0"><?= e($me['email']) ?> &middot; <span class="badge text-bg-secondary"><?= e(ucfirst($me['role'])) ?></span></p>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-lg-7"><div class="card card-body">
            <h2 class="h5">Your recent searches</h2>
            <?php if (!$history): ?><p class="mb-0">No searches yet. <a href="<?= e(url('search.php')) ?>">Find a room</a>.</p><?php else: ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($history as $h): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <a href="<?= e(url('search.php?q=' . rawurlencode($h['search_query']))) ?>"><?= e($h['search_query']) ?></a>
                    <small class="text-body-secondary"><?= e($h['searched_at']) ?></small>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div></div>
        <div class="col-lg-5">
        <form class="card card-body mb-3" method="post" enctype="multipart/form-data">
            <h2 class="h5">Profile picture</h2>
            <?= csrf_field() ?><input type="hidden" name="action" value="profile_image">
            <label class="form-label" for="profile_image">Choose a profile picture</label>
            <input id="profile_image" class="form-control mb-3" type="file" name="profile_image"
                   accept="image/*" required>
            <div class="form-text mb-3">JPEG, PNG, GIF, WebP, BMP, AVIF and other supported formats; optimized automatically (max 5 MB).</div>
            <button class="btn btn-navy">Update profile picture</button>
        </form>
        <form class="card card-body" method="post">
            <h2 class="h5">Change password</h2>
            <?= csrf_field() ?><input type="hidden" name="action" value="password">
            <label class="form-label" for="current">Current password</label>
            <input id="current" class="form-control mb-2" type="password" name="current" required autocomplete="current-password">
            <label class="form-label" for="newpw">New password</label>
            <input id="newpw" class="form-control mb-3" type="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password">
            <button class="btn btn-navy">Update password</button>
        </form></div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
