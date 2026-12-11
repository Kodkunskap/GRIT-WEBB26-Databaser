<?php
// En säljares profil: uppgifter, försäljning och de senaste annonserna.
require __DIR__ . '/db.php';
$sidTitel = 'Säljare';

$saljarId = (int) ($_GET['id'] ?? 0);
$saljare = fraga($conn, 'SELECT * FROM sellers WHERE seller_id = ?', 'i', [$saljarId]);

if (count($saljare) === 0) {
    include __DIR__ . '/partials/header.php';
    echo '<h1>Säljaren finns inte</h1>';
    include __DIR__ . '/partials/footer.php';
    exit;
}
$saljare = $saljare[0];

// Hur mycket har säljaren sålt totalt?
$forsaljning = fraga($conn,
    'SELECT COUNT(*) AS antal, SUM(s.price) AS summa, MAX(s.sold_at) AS senast
     FROM sales s
     JOIN listings l ON l.listing_id = s.listing_id
     WHERE l.seller_id = ?',
    'i', [$saljarId])[0];

// Hur många annonser ligger ute just nu?
$aktiva = fraga($conn,
    'SELECT COUNT(*) AS antal FROM listings WHERE seller_id = ? AND is_sold = 0',
    'i', [$saljarId])[0]['antal'];

// De 20 senaste annonserna.
$annonser = fraga($conn,
    'SELECT l.listing_id, l.created_at, l.media_condition, l.price, l.is_sold, r.title, r.artist_name
     FROM listings l
     JOIN records r ON r.record_id = l.record_id
     WHERE l.seller_id = ?
     ORDER BY l.created_at DESC, l.listing_id DESC
     LIMIT 20',
    'i', [$saljarId]);

include __DIR__ . '/partials/header.php';
?>
<h1><?= h($saljare['username']) ?></h1>
<p><?= h($saljare['city']) ?> · medlem sedan <?= h(substr($saljare['created_at'], 0, 10)) ?></p>
<p>
    Har sålt <strong><?= $forsaljning['antal'] ?></strong> skivor
    för <strong><?= number_format($forsaljning['summa'] ?? 0, 0, ',', ' ') ?> kr</strong>.
    Senaste försäljning: <?= h($forsaljning['senast'] ?? '–') ?>.
    Just nu <?= $aktiva ?> annonser ute.
</p>

<h2>Senaste annonserna</h2>
<table>
    <tr><th>Datum</th><th>Titel</th><th>Artist</th><th>Skick</th><th>Pris</th></tr>
    <?php foreach ($annonser as $a): ?>
        <tr>
            <td><?= h(substr($a['created_at'], 0, 16)) ?></td>
            <td><?= h($a['title']) ?></td>
            <td><?= h($a['artist_name']) ?></td>
            <td><?= h($a['media_condition']) ?></td>
            <td class="tal"><?= $a['is_sold'] ? '<span class="sald">Såld</span>' : round($a['price']) . ' kr' ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include __DIR__ . '/partials/footer.php'; ?>
