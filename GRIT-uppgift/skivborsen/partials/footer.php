</main>
<footer>
    <?php $sidTid = (microtime(true) - $sidStart) * 1000; ?>
    Sidan byggdes på <strong><?= number_format($sidTid, 0, ',', ' ') ?> ms</strong>
    med <strong><?= $antalFragor ?></strong> SQL-frågor.
</footer>
</body>
</html>
