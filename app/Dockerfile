FROM php:8.2-apache

# Instalar extensiones necesarias
RUN docker-php-ext-install pdo pdo_mysql

# Copiar el código fuente al contenedor
COPY . /var/www/html/

# Exponer el puerto 80
EXPOSE 80

