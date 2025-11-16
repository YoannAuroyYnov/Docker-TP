FROM php:8.0-apache
# Installation des extensions PHP nécessaires
RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN pecl install redis && docker-php-ext-enable redis
# Configuration d'Apache
RUN a2enmod rewrite
# Copie des fichiers de l'application
COPY www/ /var/www/html/
# Permissions
RUN chown -R www-data:www-data /var/www/html