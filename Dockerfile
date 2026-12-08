# Render has no built-in PHP runtime, so we run Apache + PHP in a Docker container.
FROM php:8.3-apache

# PHP database drivers: PostgreSQL (Render) and MySQL (local XAMPP style hosts)
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Allow .htaccess files (used to block /includes, /sql and /scripts from the web)
RUN a2enmod rewrite headers \
    && sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Render tells the container which port to listen on through $PORT
CMD ["sh", "-c", "sed -i \"s/80/${PORT:-80}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && php /var/www/html/scripts/init_db.php; apache2-foreground"]
