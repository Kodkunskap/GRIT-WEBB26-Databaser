<?php
// De 20 mest sålda skivorna de senaste 7 dagarna.
require __DIR__ . '/db.php';
$sidTitel = 'Topplista';

$antalDagar = 7;
$topplista = fraga($conn,
    'SELECT r.record_id, r.title, r.artist_name,
            COUNT(*) AS antal_salda,
            SUM(s.price) AS intakt
     FROM sales s
     JOIN listings l ON l.listing_id = s.listing_id
     JOIN records r ON r.record_id = l.record_id
     WHERE DATE(s.sold_at) >= CURDATE() - INTERVAL ? DAY
     GROUP BY r.record_id
     ORDER BY antal_salda DESC, r.record_id
     LIMIT 20',
    'i', [$antalDagar]);

include __DIR__ . '/partials/header.php';
?>
<h1>Topplistan – senaste <?= $antalDagar ?> dagarna</h1>
<table>
    <tr><th>#</th><th>Titel</th><th>Artist</th><th>Sålda</th><th>Intäkt</th></tr>
    <?php foreach ($topplista as $plats => $rad): ?>
        <tr>
            <td><?= $plats + 1 ?></td>
            <td><?= h($rad['title']) ?></td>
            <td><?= h($rad['artist_name']) ?></td>
            <td class="tal"><?= $rad['antal_salda'] ?></td>
            <td class="tal"><?= number_format($rad['intakt'], 0, ',', ' ') ?> kr</td>
        </tr>
    <?php endforeach; ?>
</table>
<?php include __DIR__ . '/partials/footer.php'; ?>
