# Imagen base de PHP con Apache
FROM php:8.2-apache

# Instala extensiones necesarias para MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copia los archivos de la aplicación al contenedor
COPY src/ /var/www/html/
