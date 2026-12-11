<?php
// Alla annonser, nyast först, 50 per sida. Går att filtrera på skick.
require __DIR__ . '/db.php';
$sidTitel = 'Annonser';

const PER_SIDA = 50;
$skickAlternativ = ['Mint', 'Near Mint', 'Very Good Plus', 'Very Good', 'Good', 'Fair'];

$skick = $_GET['skick'] ?? '';
if (!in_array($skick, $skickAlternativ, true)) {
    $skick = '';   // Tomt betyder alla skick
}
$sida = max(1, (int) ($_GET['sida'] ?? 1));
$offset = ($sida - 1) * PER_SIDA;

// Bygg villkoret beroende på om användaren har valt ett skick.
$villkor = '';
$typer = '';
$params = [];
if ($skick !== '') {
    $villkor = 'WHERE l.media_condition = ?';
    $typer = 's';
    $params = [$skick];
}

$totalt = fraga($conn, "SELECT COUNT(*) AS antal FROM listings l $villkor", $typer, $params)[0]['antal'];
$antalSidor = (int) ceil($totalt / PER_SIDA);

$annonser = fraga($conn,
    "SELECT l.listing_id, l.created_at, l.media_condition, l.price, l.seller_id, l.seller_username,
            l.is_sold, r.title, r.artist_name
     FROM listings l
     JOIN records r ON r.record_id = l.record_id
     $villkor
     ORDER BY l.created_at DESC, l.listing_id DESC
     LIMIT ? OFFSET ?",
    $typer . 'ii', [...$params, PER_SIDA, $offset]);

/** Länk till en annan sida med samma filter. */
function sidLank(int $sida, string $skick): string
{
    return '?' . http_build_query(['skick' => $skick, 'sida' => $sida]);
}

include __DIR__ . '/partials/header.php';
?>
<h1>Annonser</h1>
<form method="get">
    <select name="skick">
        <option value="">Alla skick</option>
        <?php foreach ($skickAlternativ as $alt): ?>
            <option <?= $alt === $skick ? 'selected' : '' ?>><?= h($alt) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Visa</button>
</form>

<p><?= number_format($totalt, 0, ',', ' ') ?> annonser. Sida <?= $sida ?> av <?= number_format($antalSidor, 0, ',', ' ') ?>.</p>
<table>
    <tr><th>Datum</th><th>Titel</th><th>Artist</th><th>Skick</th><th>Säljare</th><th>Pris</th></tr>
    <?php foreach ($annonser as $a): ?>
        <tr>
            <td><?= h(substr($a['created_at'], 0, 16)) ?></td>
            <td><?= h($a['title']) ?></td>
            <td><?= h($a['artist_name']) ?></td>
            <td><?= h($a['media_condition']) ?></td>
            <td><a href="saljare.php?id=<?= $a['seller_id'] ?>"><?= h($a['seller_username']) ?></a></td>
            <td class="tal"><?= $a['is_sold'] ? '<span class="sald">Såld</span>' : round($a['price']) . ' kr' ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<div class="bladdra">
    <span><?php if ($sida > 1): ?><a href="<?= sidLank($sida - 1, $skick) ?>">← Nyare</a><?php endif; ?></span>
    <span><?php if ($sida < $antalSidor): ?><a href="<?= sidLank($sida + 1, $skick) ?>">Äldre →</a><?php endif; ?></span>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
