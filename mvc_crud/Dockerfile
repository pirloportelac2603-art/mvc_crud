FROM php:8.2-apache

# Instalar extensiones PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Habilitar mod_rewrite
RUN a2enmod rewrite

# Copiar configuración apache
COPY .docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Copiar proyecto
COPY . /var/www/html/

WORKDIR /var/www/html/

EXPOSE 80