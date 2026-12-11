<?php
// Sök på skivtitel eller artist.
require __DIR__ . '/db.php';
$sidTitel = 'Sök';

$sokord = trim($_GET['q'] ?? '');
$traffar = [];

if ($sokord !== '') {
    // Hämta de 50 första skivorna där titeln eller artistens namn innehåller sökordet.
    $monster = '%' . $sokord . '%';
    $skivor = fraga($conn,
        'SELECT record_id, artist_id, title, release_year, genre
         FROM records
         WHERE title LIKE ? OR artist_name LIKE ?
         ORDER BY title, record_id
         LIMIT 50',
        'ss', [$monster, $monster]);

    // För varje skiva: hämta artistens namn och hur många exemplar som finns till salu.
    foreach ($skivor as $skiva) {
        $artist = fraga($conn,
            'SELECT name FROM artists WHERE artist_id = ?',
            'i', [$skiva['artist_id']]);

        $tillSalu = fraga($conn,
            'SELECT COUNT(*) AS antal, MIN(price) AS lagsta_pris
             FROM listings
             WHERE record_id = ? AND is_sold = 0',
            'i', [$skiva['record_id']]);

        $skiva['artist'] = $artist[0]['name'];
        $skiva['antal'] = $tillSalu[0]['antal'];
        $skiva['lagsta_pris'] = $tillSalu[0]['lagsta_pris'];
        $traffar[] = $skiva;
    }
}

include __DIR__ . '/partials/header.php';
?>
<h1>Sök skivor</h1>
<form method="get">
    <input type="search" name="q" value="<?= h($sokord) ?>" placeholder="Titel eller artist">
    <button>Sök</button>
</form>

<?php if ($sokord !== ''): ?>
    <p><?= count($traffar) ?> träffar (visar högst 50).</p>
    <table>
        <tr><th>Titel</th><th>Artist</th><th>År</th><th>Genre</th><th>Till salu</th><th>Från</th></tr>
        <?php foreach ($traffar as $t): ?>
            <tr>
                <td><?= h($t['title']) ?></td>
                <td><?= h($t['artist']) ?></td>
                <td><?= h($t['release_year']) ?></td>
                <td><?= h($t['genre']) ?></td>
                <td class="tal"><?= $t['antal'] ?> st</td>
                <td class="tal"><?= $t['lagsta_pris'] !== null ? round($t['lagsta_pris']) . ' kr' : '–' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
<?php include __DIR__ . '/partials/footer.php'; ?>
