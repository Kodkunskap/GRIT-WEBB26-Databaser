<?php
require __DIR__ . '/db.php';
$sidTitel = 'Start';

// Ett par exempel att klicka på, så att man kommer igång.
$exempelSaljare = [42, 4711, 31337];
$exempelSok = ['natt', 'blues', 'Fulköping'];

include __DIR__ . '/partials/header.php';
?>
<h1>Välkommen till Fulköpings Skivbörs</h1>
<p>Sveriges största marknadsplats för begagnad vinyl. Tyvärr också en av de långsammaste.</p>

<h2>Sidor att optimera</h2>
<ul>
    <li><a href="sok.php">Sök</a> – exempel:
        <?php foreach ($exempelSok as $ord): ?>
            <a href="sok.php?q=<?= urlencode($ord) ?>"><?= h($ord) ?></a>
        <?php endforeach; ?>
    </li>
    <li><a href="topplista.php">Topplista</a> – mest sålda skivor de senaste 7 dagarna</li>
    <li><a href="annonser.php">Annonser</a> – prova också
        <a href="annonser.php?skick=Mint">bara Mint</a> och
        <a href="annonser.php?sida=10000">sida 10 000</a></li>
    <li>Säljare:
        <?php foreach ($exempelSaljare as $id): ?>
            <a href="saljare.php?id=<?= $id ?>">#<?= $id ?></a>
        <?php endforeach; ?>
    </li>
</ul>
<?php include __DIR__ . '/partials/footer.php'; ?>
