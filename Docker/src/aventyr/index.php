<?php
require 'scener.php';

// 1. Vilken scen vill webbläsaren se? Saknas parametern börjar vi från start.
$scenId = $_GET['scen'] ?? 'start';

// 2. Finns inte scenen visar vi startscenen.
if (!isset($scener[$scenId])) {
    $scenId = 'start';
}
$scen = $scener[$scenId];

// 3. Rendera sidan.
include 'partials/header.php';
?>
<h2><?= htmlspecialchars($scen['titel']) ?></h2>
<p><?= htmlspecialchars($scen['text']) ?></p>
<ul>
    <?php foreach ($scen['val'] as $malId => $valText): ?>
        <li><a href='?scen=<?= $malId ?>'><?= htmlspecialchars($valText) ?></a></li>
    <?php endforeach; ?>
</ul>
<?php include 'partials/footer.php'; ?>
