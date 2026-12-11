<?php
// Kopiera den här filen till config.php och fyll i dina uppgifter.
// config.php ska INTE checkas in i git (den finns i .gitignore).

const DB_HOST = 'mysql';         // Namnet på databastjänsten i docker-compose.yml
const DB_PORT = 3306;            // Porten inne i Docker-nätverket (inte 33306)
const DB_USER = 'root';
const DB_PASSWORD = 'rootpassword';
const DB_NAME = 'skivborsen';
