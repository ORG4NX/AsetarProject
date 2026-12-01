# Site PHP de l'ASETAR08 servi par Apache.
# La base est configurée par les variables DB_HOST, DB_NAME, DB_USER, DB_PASSWORD.
FROM php:8.5-apache

RUN docker-php-ext-install pdo_mysql

# Comme chez l'hébergeur : tampon de sortie, sinon session_start() dans Header.php
# échoue (« headers already sent »). Erreurs dans les logs, jamais à l'écran.
RUN printf "output_buffering=4096\ndisplay_errors=Off\nlog_errors=On\nexpose_php=Off\n" > "$PHP_INI_DIR/conf.d/asetar.ini"

COPY . /var/www/html/

# Les images envoyées depuis l'admin sont écrites dans images/ (monter un volume dessus).
RUN chown -R www-data:www-data /var/www/html/images

EXPOSE 80
