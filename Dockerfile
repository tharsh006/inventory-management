FROM php:8.2-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql
COPY . /var/www/html/
RUN mkdir -p /var/www/html/assets/uploads && chmod -R 777 /var/www/html/assets/uploads
EXPOSE 80
