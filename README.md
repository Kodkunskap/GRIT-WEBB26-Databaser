# GRIT-WEBB26-Databaser

Kursrepo för kursen **Databaser** i utbildningen WEBB26 på GRIT. Här finns
material, exempel och en färdig utvecklingsmiljö som används under kursen.

## Innehåll

| Mapp / fil | Beskrivning |
| --- | --- |
| `Docker/` | Docker-miljö med PHP, MySQL och phpMyAdmin |
| `Docker/docker-compose.yml` | Definierar tjänsterna i miljön |
| `Docker/mysql.dockerfile` | PHP 8.4 + Apache med `mysqli` och `pdo_mysql` installerat |

## Utvecklingsmiljö (Docker)

Miljön består av tre containrar:

| Tjänst | Image | Adress från din dator |
| --- | --- | --- |
| PHP + Apache | `php:8.4.27-apache` (egen build) | <http://localhost:8080> |
| MySQL | `mysql:8.4` | `localhost:33306` |
| phpMyAdmin | `phpmyadmin:5.2` | <http://localhost:8081> |

### Förutsättningar

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (eller Docker Engine + Docker Compose)
- Git

### Kom igång

```bash
git clone <repo-url>
cd GRIT-WEBB26-Databaser/Docker
docker compose up -d --build
```

Första gången tar det en stund eftersom PHP-imagen byggs och MySQL initieras.

Lägg dina PHP-filer i mappen `Docker/src/`. Den monteras som webbroot
(`/var/www/html`) i PHP-containern, så ändringar syns direkt på
<http://localhost:8080>. Skapa mappen om den inte finns.

### Inloggningsuppgifter

| | Värde |
| --- | --- |
| Databas | `mydatabase` |
| Användare | `user` |
| Lösenord | `userpassword` |
| Root-lösenord | `rootpassword` |

> Uppgifterna är endast avsedda för lokal utveckling. Använd aldrig dessa i produktion.

### Ansluta till databasen

**Från PHP (inne i Docker-nätverket)** – använd tjänstens namn `mysql` som värd:

```php
<?php
$pdo = new PDO(
    'mysql:host=mysql;dbname=mydatabase;charset=utf8mb4',
    'user',
    'userpassword',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
```

**Från din dator** (t.ex. MySQL Workbench, DBeaver, TablePlus eller VS Code):

- Värd: `127.0.0.1`
- Port: `3306`
- Användare/lösenord: se tabellen ovan

**Via terminalen:**

```bash
docker exec -it mysql-container mysql -u user -p mydatabase
```

**Via phpMyAdmin:** öppna <http://localhost:8081> och logga in med användare och lösenord ovan.

### Vanliga kommandon

Kör kommandona från mappen `Docker/`.

| Kommando | Vad det gör |
| --- | --- |
| `docker compose up -d` | Startar miljön i bakgrunden |
| `docker compose down` | Stoppar och tar bort containrarna (data sparas) |
| `docker compose down -v` | Stoppar och raderar även databasens data |
| `docker compose ps` | Visar status för containrarna |
| `docker compose logs -f mysql` | Följer loggarna för MySQL |
| `docker compose up -d --build` | Bygger om PHP-imagen och startar |

Databasens data lagras i Docker-volymen `db_data` och finns kvar mellan omstarter
tills du kör `docker compose down -v`.

## Felsökning

- **Porten är upptagen** – någon annan tjänst använder 8080, 8081 eller 33306.
  Stoppa den tjänsten eller ändra portmappningen i `docker-compose.yml`.
- **PHP kan inte ansluta till databasen** – kontrollera att du använder
  `host=mysql` (inte `localhost`) i PHP-koden. MySQL kan också behöva några
  sekunder på sig att starta första gången.
- **Vill börja om från noll** – kör `docker compose down -v` och sedan
  `docker compose up -d --build`.
