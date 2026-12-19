<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$query = SearchService::clean(input($_GET, 'q'));
$roomId = int_input($_GET, 'room');
$results = [];
if ($roomId > 0) {
    $room = Room::details($roomId);
    $results = $room ? [$room] : [];
} elseif ($query !== '') {
    $results = SearchService::search($query);
    $user = AuthMiddleware::user();
    SearchService::record($query, count($results), $user ? (int) $user['id'] : null);
}
$searched = $roomId > 0 || $query !== '';

$pageTitle = 'Find a room';
$scripts = ['search'];
require __DIR__ . '/includes/header.php';
?>
<div class="container section">
    <h1>Find a room</h1>
    <form id="searchForm" class="search-box mb-3" method="get" role="search">
        <label class="visually-hidden" for="q">Room, office, building, or timetable symbol</label>
        <div class="input-group input-group-lg">
            <input id="q" class="form-control" type="search" name="q" maxlength="100" value="<?= e($query) ?>"
                   placeholder="Room, office, building, or timetable symbol" autocomplete="off">
            <button class="btn btn-gold"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
        </div>
    </form>
    <p id="searchStatus" class="text-body-secondary" role="status" aria-live="polite">
        <?php if ($searched): ?><?= count($results) ?> result<?= count($results) === 1 ? '' : 's' ?><?php
        else: ?>Type to search rooms and buildings.<?php endif; ?></p>
    <div id="results" class="row g-3">
        <?php foreach ($results as $r): ?>
        <div class="col-md-6">
            <article class="card h-100"><div class="card-body">
                <?php if (($r['result_type'] ?? '') !== 'building'): ?><span class="room-chip"><?= e($r['room_number']) ?></span><?php endif; ?>
                <h2 class="h5"><?= e($r['name']) ?></h2>
                <?php if (!empty($r['department'])): ?><p class="mb-1"><?= e($r['department']) ?></p><?php endif; ?>
                <p class="mb-2"><i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <?= e(($r['building_name'] ?? $r['name']) . (($r['result_type'] ?? '') === 'building' ? ' (campus map)' : ', ' . $r['floor_name'])) ?></p>
                <?php if (($r['result_type'] ?? '') === 'building' && $r['description']): ?><p><?= e($r['description']) ?></p><?php endif; ?>
                <?php if (($r['result_type'] ?? '') !== 'building'): ?>
                <p><?= floor_badge($r['floor_status']) ?>
                    <?php if ($r['data_status'] !== 'verified'): ?><span class="badge text-bg-danger">Details unverified</span><?php endif; ?></p>
                <?php if (!empty($r['description'])): ?><p><?= e($r['description']) ?></p><?php endif; ?>
                <?php endif; ?>
                <a class="btn btn-navy btn-sm" href="<?= e(($r['result_type'] ?? '') === 'building'
                    ? url('map.php?building=' . (int) $r['id'])
                    : url('map.php?view=indoor&room=' . (int) $r['id'])) ?>">
                    <i class="bi bi-signpost-split" aria-hidden="true"></i> <?= ($r['result_type'] ?? '') === 'building' ? 'Show building on map' : 'Show location and directions' ?></a>
            </div></article>
        </div>
        <?php endforeach; ?>
        <?php if ($searched && !$results): ?>
        <div class="col-12"><div class="alert alert-info">
            No matching place found. Check the spelling, try a shorter word, or ask at a reception desk.
            Not all campus rooms are listed yet.</div></div>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
