<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
$pageTitle = 'How to navigate';
require __DIR__ . '/includes/header.php';
$topics = [
    ['search', 'Search', 'Enter a room number (such as 508 or G21), a department or an office name. Results show the building and floor.'],
    ['patch-check', 'Check the label', '"Floor confirmed" has been checked. "Floor not yet confirmed" was estimated from the room number. "Floor unknown" means please ask at reception.'],
    ['map', 'Use the campus map', 'Choose a building to see its floors. Drag to move the map, and use the buttons, mouse wheel or two fingers to zoom.'],
    ['signpost-split', 'Get directions', 'Open "Indoor & directions", choose a start and a destination, then select "Show route". Use the floor buttons to follow each part.'],
    ['universal-access', 'Step-free routes', 'Tick "Step-free route" to avoid stairs. Only connections confirmed as step-free are used.'],
    ['exclamation-triangle', 'No route?', 'Routes appear only after positions and connections have been verified. In an emergency, follow official signs and staff instructions.'],
];
?>
<div class="container section">
    <h1>How to navigate</h1>
    <div class="row g-3">
        <?php foreach ($topics as [$icon, $title, $text]): ?>
        <div class="col-md-6"><div class="card h-100"><div class="card-body">
            <i class="bi bi-<?= $icon ?> building-icon" aria-hidden="true"></i>
            <h2 class="h5"><?= e($title) ?></h2><p class="mb-0"><?= e($text) ?></p>
        </div></div></div>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
