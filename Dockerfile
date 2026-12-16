FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql \
    && a2dismod mpm_event mpm_worker || true \
    && a2enmod mpm_prefork rewrite

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 10000

CMD ["bash", "-c", "sed -i 's/Listen 80/Listen '${PORT:-10000}'/g' /etc/apache2/ports.conf && sed -i 's/:80/:'${PORT:-10000}'/g' /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
