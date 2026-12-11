<?php
// Fyller databasen skivborsen med testdata. Kör schema.sql först.
//
// Det tar några minuter. Kör helst från terminalen så att webbläsaren inte ger upp:
//   docker exec php-container php /var/www/html/skivborsen/generera.php
//
// Datan räknas fram med CRC32 i stället för slumptal, så alla som kör skriptet
// får samma skivor, säljare och annonser (bara datumen beror på när du kör det).

set_time_limit(0);
require __DIR__ . '/db.php';

const ANTAL_ARTISTER  = 20000;
const ANTAL_SKIVOR    = 200000;
const ANTAL_SALJARE   = 50000;
const ANTAL_ANNONSER  = 2000000;
const ANDEL_SALDA     = 6;        // 6 av 10 annonser är sålda
const ANTAL_AR_BAKAT  = 5;        // Annonserna sträcker sig fem år bakåt i tiden

$ärWebb = PHP_SAPI !== 'cli';
if ($ärWebb) {
    header('Content-Type: text/plain; charset=utf-8');
}

/** Skriver ut en rad direkt, så att man ser att något händer. */
function logga(string $text): void
{
    echo date('H:i:s') . '  ' . $text . PHP_EOL;
    if (ob_get_level() > 0) {
        ob_flush();
    }
    flush();
}

/** Gör om en PHP-array till ELT(index, 'a', 'b', ...) så att SQL kan välja ett ord. */
function elt(mysqli $conn, string $index, array $ord): string
{
    $citerade = array_map(fn($o) => "'" . $conn->real_escape_string($o) . "'", $ord);
    return 'ELT(1 + ' . $index . ' % ' . count($ord) . ', ' . implode(', ', $citerade) . ')';
}

/** Ett deterministiskt "slumptal" för talet n. Saltet gör att olika kolumner får olika värden. */
function hash32(string $salt, string $n = 't.n'): string
{
    return "CRC32(CONCAT('$salt', $n))";
}

$förnamn = ['The', 'Lilla', 'Stora', 'Svarta', 'Blå', 'Electric', 'Midnight', 'Röda', 'Kalla', 'Silver',
    'Stilla', 'Wild', 'Golden', 'Vilda', 'Gamla', 'Nya', 'Heta', 'Lonely', 'Neon', 'Fulköpings'];
$efternamn = ['Hundarna', 'Vargarna', 'Kometerna', 'Ghosts', 'Riders', 'Systrarna', 'Bröderna', 'Orkestern',
    'Kids', 'Strangers', 'Pilots', 'Tvillingarna', 'Kvartetten', 'Experience', 'Cowboys', 'Rävarna',
    'Måsarna', 'Dreamers', 'Machines', 'Gänget'];
$länder = ['Sverige', 'Norge', 'Danmark', 'Finland', 'Storbritannien', 'USA', 'Tyskland', 'Frankrike',
    'Island', 'Kanada'];
$titelOrd1 = ['Natt', 'Sommar', 'Höst', 'Regn', 'Midnatt', 'Kärlek', 'Hjärta', 'Stad', 'Hav', 'Skog',
    'Elektrisk', 'Blå', 'Kall', 'Varm', 'Sista', 'Första', 'Tyst', 'Vild', 'Gyllene', 'Svart',
    'Night', 'Summer', 'Electric', 'Blue', 'Golden', 'Silent', 'Broken', 'Endless', 'Lost', 'Wild'];
$titelOrd2 = ['dröm', 'resa', 'sång', 'vals', 'blues', 'himmel', 'storm', 'ljus', 'skugga', 'eld',
    'Dreams', 'Highway', 'Heart', 'Radio', 'Sessions', 'Fever', 'Lights', 'Rain', 'Shadows', 'Fire',
    'i Fulköping', 'på stan', 'vid havet', 'i natt', 'Live', 'Volume II', 'Revisited', 'Forever', 'Tonight', 'Again'];
$genrer = ['Rock', 'Pop', 'Jazz', 'Blues', 'Soul', 'Punk', 'Metal', 'Folk', 'Elektroniskt', 'Dansband',
    'Hiphop', 'Klassiskt'];
$städer = ['Fulköping', 'Stockholm', 'Göteborg', 'Malmö', 'Uppsala', 'Umeå', 'Luleå', 'Lund', 'Örebro',
    'Linköping', 'Jönköping', 'Visby'];
$skick = ['Mint', 'Near Mint', 'Very Good Plus', 'Very Good', 'Good', 'Fair'];
$beskrivningar = ['Fint exemplar, spelad ett fåtal gånger.', 'Lite slitet omslag men skivan är fin.',
    'Originalpress med innerfodral.', 'Svagt knaster i början av sida A.', 'Som ny, förvarad i plastficka.',
    'Från en samling i ett dödsbo.', 'Omslaget har en liten reva upptill.', 'Nypress, oöppnad.'];

logga('Tömmer tabellerna');
foreach (['sales', 'listings', 'sellers', 'records', 'artists'] as $tabell) {
    $conn->query("TRUNCATE TABLE $tabell");
}

// Hjälptabell med talen 1 till 1 000 000 som vi kan välja rader ur.
logga('Skapar hjälptabell med tal');
$conn->query('DROP TABLE IF EXISTS siffror');
$conn->query('CREATE TABLE siffror (d INT PRIMARY KEY)');
$conn->query('INSERT INTO siffror VALUES (0),(1),(2),(3),(4),(5),(6),(7),(8),(9)');
$conn->query('DROP TABLE IF EXISTS tal');
$conn->query('CREATE TABLE tal (n INT PRIMARY KEY)');
$conn->query('INSERT INTO tal (n)
    SELECT 1 + a.d + 10*b.d + 100*c.d + 1000*d.d + 10000*e.d + 100000*f.d
    FROM siffror a, siffror b, siffror c, siffror d, siffror e, siffror f');

logga('Skapar ' . ANTAL_ARTISTER . ' artister');
$conn->query('INSERT INTO artists (artist_id, name, country)
    SELECT t.n,
           CONCAT(' . elt($conn, hash32('a1'), $förnamn) . ", ' ', " . elt($conn, hash32('a2'), $efternamn) . '),
           ' . elt($conn, hash32('a3'), $länder) . '
    FROM tal t WHERE t.n <= ' . ANTAL_ARTISTER);

logga('Skapar ' . ANTAL_SKIVOR . ' skivor');
$conn->query('INSERT INTO records (record_id, artist_id, artist_name, title, release_year, genre)
    SELECT t.n, a.artist_id, a.name,
           CONCAT(' . elt($conn, hash32('r1'), $titelOrd1) . ", ' ', " . elt($conn, hash32('r2'), $titelOrd2) . '),
           CAST(1955 + ' . hash32('r3') . ' % 71 AS CHAR),
           ' . elt($conn, hash32('r4'), $genrer) . '
    FROM tal t
    JOIN artists a ON a.artist_id = 1 + ' . hash32('r5') . ' % ' . ANTAL_ARTISTER . '
    WHERE t.n <= ' . ANTAL_SKIVOR);

logga('Skapar ' . ANTAL_SALJARE . ' säljare');
$conn->query("INSERT INTO sellers (seller_id, username, email, city, created_at)
    SELECT t.n,
           CONCAT(LOWER(" . elt($conn, hash32('s1'), $titelOrd1) . "), '_', t.n),
           CONCAT('saljare', t.n, '@example.com'),
           " . elt($conn, hash32('s2'), $städer) . ",
           NOW() - INTERVAL (" . hash32('s3') . ' % (' . ANTAL_AR_BAKAT . ' * 365 * 24 * 60)) MINUTE
    FROM tal t WHERE t.n <= ' . ANTAL_SALJARE);

// Annonserna skapas en miljon i taget. POW(..., 3) gör att skivor med lågt id
// får många fler annonser än andra, precis som att vissa skivor är mer populära.
for ($start = 0; $start < ANTAL_ANNONSER; $start += 1000000) {
    $id = "(t.n + $start)";
    logga('Skapar annonser ' . ($start + 1) . '–' . min($start + 1000000, ANTAL_ANNONSER));
    $conn->query('INSERT INTO listings (listing_id, record_id, seller_id, seller_username, media_condition,
                                       price, description, created_at, is_sold)
        SELECT ' . $id . ',
               1 + FLOOR(POW(' . hash32('l1', $id) . ' / 4294967296, 3) * ' . ANTAL_SKIVOR . '),
               s.seller_id, s.username,
               ' . elt($conn, hash32('l2', $id), $skick) . ',
               49 + ' . hash32('l3', $id) . ' % 950,
               ' . elt($conn, hash32('l4', $id), $beskrivningar) . ',
               NOW() - INTERVAL (' . hash32('l5', $id) . ' % (' . ANTAL_AR_BAKAT . ' * 365 * 24 * 60)) MINUTE,
               ' . hash32('l6', $id) . ' % 10 < ' . ANDEL_SALDA . '
        FROM tal t
        JOIN sellers s ON s.seller_id = 1 + ' . hash32('l7', $id) . ' % ' . ANTAL_SALJARE . '
        WHERE ' . $id . ' <= ' . ANTAL_ANNONSER);
}

logga('Skapar försäljningar för de sålda annonserna');
$conn->query("INSERT INTO sales (listing_id, buyer_email, price, sold_at)
    SELECT l.listing_id,
           CONCAT('kund', " . hash32('k1', 'l.listing_id') . " % 200000, '@example.com'),
           l.price,
           l.created_at + INTERVAL (" . hash32('k2', 'l.listing_id') . "
               % LEAST(60 * 24 * 60, TIMESTAMPDIFF(MINUTE, l.created_at, NOW()) + 1)) MINUTE
    FROM listings l
    WHERE l.is_sold = 1
    ORDER BY l.listing_id");

$conn->query('DROP TABLE tal');
$conn->query('DROP TABLE siffror');

foreach (['artists', 'records', 'sellers', 'listings', 'sales'] as $tabell) {
    $antal = $conn->query("SELECT COUNT(*) AS antal FROM $tabell")->fetch_assoc()['antal'];
    logga(str_pad($tabell, 10) . number_format($antal, 0, ',', ' ') . ' rader');
}
logga('Klart! Öppna index.php i webbläsaren.');
