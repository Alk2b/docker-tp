# Image de base PHP 8.2 avec Apache
FROM php:8.2-apache

# Installation de l'extension PDO MySQL pour la connexion à la BDD
RUN docker-php-ext-install pdo pdo_mysql

# Activation du module Apache rewrite (utile pour un futur .htaccess)
RUN a2enmod rewrite

# Copie du frontend et du backend dans le répertoire web d'Apache
COPY frontend/ /var/www/html/
COPY backend/  /var/www/html/backend/

# Exposition du port 80
EXPOSE 80
