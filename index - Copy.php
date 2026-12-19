<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$buildings = Building::all();
$popular = Room::popular();
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
        <p class="hero-kicker">Institute of Finance Management &middot; Dar es Salaam</p>
        <h1>Find your way around IFM</h1>
        <p class="lead">Search for a room, office, department or library and see which building and floor it is in.</p>
        <form class="search-box" action="<?= e(url('search.php')) ?>" method="get" role="search">
            <label class="visually-hidden" for="homeSearch">Room number, department or office</label>
            <div class="input-group input-group-lg">
                <input id="homeSearch" class="form-control" type="search" name="q" maxlength="100" required
                       placeholder="Try 508, library or admission" autocomplete="off" data-suggest>
                <button class="btn btn-gold"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
            </div>
        </form>
    </div>
</section>

<section class="container section">
    <h2>Popular destinations</h2>
    <div class="row g-3">
        <?php foreach ($popular as $r): ?>
        <div class="col-sm-6 col-lg-4">
            <a class="card card-link h-100" href="<?= e(url('search.php?room=' . $r['id'])) ?>">
                <div class="card-body">
                    <span class="room-chip"><?= e($r['room_number']) ?></span>
                    <h3><?= e($r['name']) ?></h3>
                    <p class="text-body-secondary mb-0"><?= e($r['building_name'] . ', ' . $r['floor_name']) ?></p>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
        <?php if (!$popular): ?><p>No rooms have been added yet.</p><?php endif; ?>
    </div>
</section>

<section class="container section">
    <h2>Building directory</h2>
    <div class="row g-3">
        <?php foreach ($buildings as $b): ?>
        <div class="col-sm-6 col-lg-3">
            <a class="card card-link h-100" href="<?= e(url('map.php?building=' . $b['id'])) ?>">
                <?php if ($b['image_path']): ?>
                <img class="card-img-top building-photo" src="<?= e(url($b['image_path'])) ?>" alt="">
                <?php endif; ?>
                <div class="card-body">
                    <i class="bi bi-building building-icon" aria-hidden="true"></i>
                    <h3><?= e($b['name']) ?></h3>
                    <p class="text-body-secondary mb-0"><?= (int) $b['floor_count'] ?> floors &middot;
                        <?= (int) $b['room_count'] ? (int) $b['room_count'] . ' listed rooms' : 'no room records yet' ?></p>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container section">
    <h2>How it works</h2>
    <ol class="steps row g-3">
        <li class="col-md-4"><strong>Search</strong> for a room number, department or office name.</li>
        <li class="col-md-4"><strong>Check</strong> the building and floor. A label shows whether the floor is confirmed.</li>
        <li class="col-md-4"><strong>Open the map</strong> to see the room position and a route, where these have been verified.</li>
    </ol>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
