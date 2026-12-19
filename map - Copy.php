<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$indoor = input($_GET, 'view') === 'indoor';
$buildings = Building::all();
$floors = Floor::all();
$room = int_input($_GET, 'room') ? Room::details(int_input($_GET, 'room')) : null;
$buildingId = $room ? (int) $room['building_id'] : int_input($_GET, 'building');
$building = $buildingId ? Building::find($buildingId) : null;
$buildingName = $building ? (string) $building['name'] : '';
$floorId = $room ? (int) $room['floor_id'] : int_input($_GET, 'floor');
if ($indoor && $floorId === 0 && $buildingId === 0) {
    foreach ($floors as $f) {
        if (!$f['is_unspecified']) {
            $floorId = (int) $f['id'];
            break;
        }
    }
}

$pageTitle = $indoor ? 'Indoor navigation' : 'Campus map';
$scripts = ['map', 'navigation'];
require __DIR__ . '/includes/header.php';

function viewer(string $id, string $label): void
{
    ?>
    <div class="map-wrap">
        <div class="map-tools" role="group" aria-label="Map controls">
            <button type="button" class="btn btn-light" data-zoom="in" aria-label="Zoom in"><i class="bi bi-plus-lg"></i></button>
            <button type="button" class="btn btn-light" data-zoom="out" aria-label="Zoom out"><i class="bi bi-dash-lg"></i></button>
            <button type="button" class="btn btn-light" data-zoom="reset" aria-label="Reset view"><i class="bi bi-arrows-fullscreen"></i></button>
        </div>
        <svg id="<?= e($id) ?>" class="map-svg" tabindex="0" role="group"
             aria-label="<?= e($label) ?>. Use arrow keys to pan, plus and minus to zoom."></svg>
        <div class="map-message" role="status">Loading map&hellip;</div>
    </div>
    <?php
}
?>
<div class="container section">
    <h1><?= e($pageTitle) ?></h1>
    <ul class="nav nav-pills mb-3">
        <li class="nav-item"><a class="nav-link<?= $indoor ? '' : ' active' ?>" href="<?= e(url('map.php')) ?>">Campus</a></li>
        <li class="nav-item"><a class="nav-link<?= $indoor ? ' active' : '' ?>" href="<?= e(url('map.php?view=indoor')) ?>">Indoor &amp; directions</a></li>
    </ul>

<?php if (!$indoor): ?>
    <div class="row g-3" id="campus" data-building="<?= $buildingId ?>">
        <?php if ($room): ?>
        <div class="col-12"><div class="alert alert-primary" role="status">
            <h2 class="h5">Directions to <?= e($room['room_number'] . ' - ' . $room['name']) ?></h2>
            <ol class="mb-2">
                <li>Use the campus map below to locate <strong><?= e($room['building_name']) ?></strong>.</li>
                <?php if ($room['floor_status'] === 'unspecified'): ?>
                <li>The floor has not been confirmed. Ask at the building reception for the room.</li>
                <?php else: ?>
                <li>Enter the building and go to <strong><?= e($room['floor_name']) ?></strong>.</li>
                <li>Look for <strong><?= e($room['room_number']) ?> - <?= e($room['name']) ?></strong>.</li>
                <?php endif; ?>
            </ol>
            <?= floor_badge($room['floor_status']) ?>
            <p class="small mt-2 mb-2">Turn-by-turn walking routes need verified entrances, paths and indoor floor plans. This location is shown from the room directory; do not rely on an unverified route.</p>
            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('map.php?view=indoor&room=' . (int) $room['id'])) ?>">Open verified route finder</a>
        </div></div>
        <?php elseif ($building): ?>
        <div class="col-12"><div class="alert alert-primary" role="status">
            <h2 class="h5">Directions to <?= e($building['name']) ?></h2>
            <p class="mb-1">Use the labeled campus map below to locate this building, or open turn-by-turn directions to its entrance.</p>
            <a class="btn btn-sm btn-navy" href="<?= e(url('map.php?view=indoor&building=' . (int) $building['id'])) ?>">
                <i class="bi bi-signpost-split" aria-hidden="true"></i> Show route to building
            </a>
        </div></div>
        <?php endif; ?>
        <div class="col-lg-8"><?php viewer('campusMap', 'Campus site plan'); ?></div>
        <div class="col-lg-4">
            <div class="list-group mb-3" aria-label="Buildings">
                <?php foreach ($buildings as $b): $on = $buildingId === (int) $b['id']; ?>
                <button type="button" class="list-group-item list-group-item-action<?= $on ? ' active' : '' ?>"
                        data-building="<?= (int) $b['id'] ?>" aria-pressed="<?= $on ? 'true' : 'false' ?>">
                    <i class="bi bi-building" aria-hidden="true"></i> <?= e($b['name']) ?></button>
                <?php endforeach; ?>
            </div>
            <?php foreach ($buildings as $b): ?>
            <div class="card building-panel<?= $buildingId === (int) $b['id'] ? '' : ' d-none' ?>" data-panel="<?= (int) $b['id'] ?>">
                <div class="card-body">
                    <h2 class="h5"><?= e($b['name']) ?></h2>
                    <?php if ($b['description']): ?><p><?= e($b['description']) ?></p><?php endif; ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($floors as $f): if ((int) $f['building_id'] !== (int) $b['id']) continue; ?>
                        <li class="d-flex justify-content-between border-top py-2">
                            <a href="<?= e(url('map.php?view=indoor&floor=' . $f['id'])) ?>"><?= e($f['name']) ?></a>
                            <span class="text-body-secondary"><?= (int) $f['room_count'] ?> rooms</span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3" id="indoor" data-floor="<?= $floorId ?>" data-room="<?= $room ? (int) $room['id'] : 0 ?>"
         data-building="<?= $buildingId ?>" data-building-name="<?= e($buildingName) ?>">
        <div class="col-lg-4 order-lg-2">
            <?php if ($room): ?>
            <div class="alert alert-light border">
                <strong><?= e($room['room_number'] . ' - ' . $room['name']) ?></strong><br>
                <?= e($room['building_name'] . ', ' . $room['floor_name']) ?><br><?= floor_badge($room['floor_status']) ?>
            </div>
            <?php endif; ?>
            <form id="routeForm" class="card card-body mb-3">
                <h2 class="h5">Get directions</h2>
                <label class="form-label" for="from">Start</label>
                <select id="from" class="form-select mb-2" required disabled></select>
                <label class="form-label" for="to">Destination</label>
                <select id="to" class="form-select mb-2" required disabled></select>
                <div class="form-check mb-3">
                    <input id="stepFree" class="form-check-input" type="checkbox">
                    <label class="form-check-label" for="stepFree">Step-free route (no stairs)</label>
                </div>
                <button class="btn btn-navy" disabled><i class="bi bi-signpost-split" aria-hidden="true"></i> Show route</button>
                <p id="routeMessage" class="small mt-2 mb-0" role="status" aria-live="polite">Loading places&hellip;</p>
            </form>
            <div id="routeResult" class="card card-body d-none">
                <h2 class="h5">Directions <small id="routeLength" class="text-body-secondary"></small></h2>
                <div id="routeFloors" class="d-flex flex-wrap gap-2 mb-2"></div>
                <ol id="routeSteps" class="mb-0"></ol>
            </div>
        </div>
        <div class="col-lg-8 order-lg-1">
            <label class="form-label" for="floorSelect">Floor</label>
            <select id="floorSelect" class="form-select mb-2">
                <?php foreach ($floors as $f): if ($f['is_unspecified'] && (int) $f['id'] !== $floorId) continue; ?>
                <option value="<?= (int) $f['id'] ?>"<?= (int) $f['id'] === $floorId ? ' selected' : '' ?>>
                    <?= e($f['building_name'] . ' - ' . $f['name']) ?></option>
                <?php endforeach; ?>
                <option value="0">Outdoors (site plan)</option>
            </select>
            <?php viewer('floorMap', 'Floor plan'); ?>
            <h2 class="h5 mt-3">Rooms on this floor</h2>
            <ul id="floorRooms" class="list-group"></ul>
        </div>
    </div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
