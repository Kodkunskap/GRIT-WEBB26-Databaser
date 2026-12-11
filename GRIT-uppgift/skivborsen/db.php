<?php
// Ansluter till databasen och innehåller hjälpfunktionen fraga().
// Varje sida inkluderar den här filen först, så tidtagningen börjar här.

$sidStart = microtime(true);   // När sidan började byggas (visas i sidfoten)
$antalFragor = 0;              // Hur många SQL-frågor sidan har kört (visas i sidfoten)

if (!file_exists(__DIR__ . '/config.php')) {
    die('Kopiera config.example.php till config.php och fyll i dina uppgifter.');
}
require __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);   // Kasta undantag vid fel
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
$conn->set_charset('utf8mb4');

/**
 * Kör en SQL-fråga som prepared statement och returnerar alla rader som en array.
 *
 * Exempel: fraga($conn, 'SELECT * FROM records WHERE record_id = ?', 'i', [42]);
 *
 * @param mysqli $conn   Anslutningen
 * @param string $sql    SQL-frågan med ? för varje parameter
 * @param string $typer  En bokstav per parameter: i = heltal, d = decimaltal, s = text
 * @param array  $params Värdena till parametrarna
 * @return array         Raderna som associativa arrayer (tom array för INSERT/UPDATE/DELETE)
 */
function fraga(mysqli $conn, string $sql, string $typer = '', array $params = []): array
{
    global $antalFragor;
    $antalFragor++;

    $stmt = $conn->prepare($sql);
    if ($typer !== '') {
        $stmt->bind_param($typer, ...$params);
    }
    $stmt->execute();
    $resultat = $stmt->get_result();
    $rader = $resultat ? $resultat->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rader;
}

/** Kortform för htmlspecialchars, så att vyerna blir lättare att läsa. */
function h($text): string
{
    return htmlspecialchars((string) $text);
}
