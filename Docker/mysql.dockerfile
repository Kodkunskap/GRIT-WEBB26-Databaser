# PHP 8.4 med Apache. Fast patchversion, minst 8.4.27 (lagar PHP2Shell, CVE-2026-109618/109619)
FROM php:8.4.27-apache

# mysqli + PDO för MySQL (docker-php-ext-install aktiverar dem automatiskt)
RUN docker-php-ext-install mysqli pdo pdo_mysql
