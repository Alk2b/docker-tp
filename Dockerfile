# Image de base PHP 8.2 avec Apache
FROM php:8.2-apache

# Installation des extensions PHP nécessaires à WordPress
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Activation du module Apache rewrite (obligatoire pour les permaliens WordPress)
RUN a2enmod rewrite

# Téléchargement et extraction de WordPress 6.7
RUN curl -o /tmp/wordpress.tar.gz https://wordpress.org/wordpress-6.7.tar.gz \
    && tar -xzf /tmp/wordpress.tar.gz -C /var/www/html --strip-components=1 \
    && rm /tmp/wordpress.tar.gz

# Copie de la configuration WordPress
COPY wp-config.php /var/www/html/wp-config.php

# Permissions correctes pour Apache
RUN chown -R www-data:www-data /var/www/html

# Exposition du port 80
EXPOSE 80
